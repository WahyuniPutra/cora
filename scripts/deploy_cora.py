#!/usr/bin/env python3
"""
Deploy CORA ke cora.upr.ac.id + Sinkronisasi Otomatis Dua Arah llm_usage_logs (Lokal <-> Produksi).

Penggunaan:
    $env:CORA_SSH_PASSWORD = "<password>"
    python scripts/deploy_cora.py --files app/Http/Controllers/Admin/LlmMonitoringController.php ...
    python scripts/deploy_cora.py --since-commit HEAD~1
    python scripts/deploy_cora.py --sync-only
"""
import argparse
import getpass
import json
import os
import posixpath
import subprocess
import sys
import tempfile
import urllib.request

import paramiko

SSH_HOST = os.environ.get("CORA_SSH_HOST", "46.202.138.60")
SSH_PORT = int(os.environ.get("CORA_SSH_PORT", "65002"))
SSH_USER = os.environ.get("CORA_SSH_USER", "u559741442")
REMOTE_BASE = os.environ.get("CORA_REMOTE_BASE", "domains/cora.upr.ac.id/public_html")
LOCAL_BASE = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))

# File/direktori lokal yang tidak perlu diunggah ke server produksi
DEPLOY_EXCLUDED_PREFIXES = (
    "tests/",
    "scripts/",
    ".git/",
    "storage/",
    "node_modules/",
    "vendor/",
)


def run_local(cmd, check=True):
    proc = subprocess.run(cmd, cwd=LOCAL_BASE, capture_output=True, text=True, encoding="utf-8", errors="replace")
    if check and proc.returncode != 0:
        raise RuntimeError(f"Local command failed ({proc.returncode}): {' '.join(cmd)}\n{proc.stderr}\n{proc.stdout}")
    return proc.stdout


def run_remote(client, cmd, check=True, timeout=120):
    stdin, stdout, stderr = client.exec_command(cmd, timeout=timeout)
    exit_code = stdout.channel.recv_exit_status()
    out = stdout.read().decode("utf-8", errors="replace")
    err = stderr.read().decode("utf-8", errors="replace")
    if check and exit_code != 0:
        raise RuntimeError(f"Remote command failed ({exit_code}): {cmd}\nSTDERR: {err}\nSTDOUT: {out}")
    return out, err, exit_code


def ensure_remote_dir(sftp, remote_dir):
    parts = remote_dir.strip("/").split("/")
    curr = ""
    for part in parts:
        curr = f"{curr}/{part}" if curr else part
        try:
            sftp.stat(curr)
        except FileNotFoundError:
            sftp.mkdir(curr)


def get_changed_files_since(commit_ref):
    out = run_local(["git", "diff", "--name-only", "--diff-filter=ACMR", commit_ref, "HEAD"])
    files = []
    for line in out.splitlines():
        rel = line.strip().replace("\\", "/")
        if not rel:
            continue
        if any(rel.startswith(p) for p in DEPLOY_EXCLUDED_PREFIXES):
            continue
        if os.path.isfile(os.path.join(LOCAL_BASE, rel)):
            files.append(rel)
    return files


def sync_llm_usage_bidirectional(client):
    print("\n=== Sinkronisasi Dua Arah llm_usage_logs (Lokal <-> cora.upr.ac.id) ===")
    # 1. Export dari Produksi -> Import ke Lokal
    remote_json, _, _ = run_remote(client, f"cd {REMOTE_BASE} && php artisan llm:usage-sync --export")
    with tempfile.NamedTemporaryFile("w", suffix=".json", delete=False, encoding="utf-8") as tmp_prod:
        tmp_prod.write(remote_json)
        tmp_prod_path = tmp_prod.name

    try:
        local_import_out = run_local(["php", "artisan", "llm:usage-sync", f"--import={tmp_prod_path}", "--sync-settings"])
        local_stats = json.loads(local_import_out)
        print(
            f"[Prod -> Lokal] +{local_stats['inserted']} log baru "
            f"(skip duplikat: {local_stats['skipped_duplicates']}) | "
            f"Total Lokal: {local_stats['total_rows']} req, {local_stats['total_tokens']:,} token, "
            f"US${local_stats['total_cost_usd']:.6f}"
        )
    finally:
        if os.path.exists(tmp_prod_path):
            os.remove(tmp_prod_path)

    # 2. Export dari Lokal (sudah gabungan) -> Upload temp JSON -> Import ke Produksi -> Hapus temp JSON
    local_json = run_local(["php", "artisan", "llm:usage-sync", "--export"])
    with tempfile.NamedTemporaryFile("w", suffix=".json", delete=False, encoding="utf-8") as tmp_local:
        tmp_local.write(local_json)
        tmp_local_path = tmp_local.name

    remote_tmp_path = f"{REMOTE_BASE}/storage/app/llm_usage_sync_tmp.json"
    try:
        sftp = client.open_sftp()
        sftp.put(tmp_local_path, remote_tmp_path)
        sftp.close()

        prod_import_out, _, _ = run_remote(
            client,
            f"cd {REMOTE_BASE} && php artisan llm:usage-sync --import=storage/app/llm_usage_sync_tmp.json --sync-settings && rm -f storage/app/llm_usage_sync_tmp.json",
        )
        prod_stats = json.loads(prod_import_out)
        print(
            f"[Lokal -> Prod] +{prod_stats['inserted']} log baru "
            f"(skip duplikat: {prod_stats['skipped_duplicates']}) | "
            f"Total Prod:  {prod_stats['total_rows']} req, {prod_stats['total_tokens']:,} token, "
            f"US${prod_stats['total_cost_usd']:.6f}"
        )

        if local_stats["total_rows"] == prod_stats["total_rows"]:
            print("STATUS SINKRON: 100% IDENTIK antara Lokal & cora.upr.ac.id!")
        else:
            print("CATATAN: Jumlah baris berbeda kecil (kemungkinan ada request live yang baru masuk saat sinkronisasi).")
    finally:
        if os.path.exists(tmp_local_path):
            os.remove(tmp_local_path)


def main():
    parser = argparse.ArgumentParser(description="Deploy ke cora.upr.ac.id + auto-sync llm_usage_logs.")
    parser.add_argument("--files", nargs="*", default=[], help="Daftar path file relatif yang diunggah.")
    parser.add_argument("--since-commit", default="", help="Ambil file berubah dari git diff <commit>..HEAD.")
    parser.add_argument("--sync-only", action="store_true", help="Hanya sinkronisasi llm_usage_logs tanpa upload file.")
    parser.add_argument("--skip-http-check", action="store_true", help="Lewati cek HTTP 200 pasca deploy.")
    args = parser.parse_args()

    password = os.environ.get("CORA_SSH_PASSWORD")
    if not password:
        password = getpass.getpass(f"SSH password for {SSH_USER}@{SSH_HOST}: ")

    files_to_upload = []
    if not args.sync_only:
        seen = set()
        candidates = list(args.files)
        if args.since_commit:
            candidates.extend(get_changed_files_since(args.since_commit))
        for rel in candidates:
            rel_norm = rel.strip().replace("\\", "/")
            if rel_norm and rel_norm not in seen:
                seen.add(rel_norm)
                files_to_upload.append(rel_norm)

    client = paramiko.SSHClient()
    client.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    client.connect(SSH_HOST, port=SSH_PORT, username=SSH_USER, password=password, timeout=25)

    try:
        if files_to_upload:
            print(f"=== Mengunggah {len(files_to_upload)} file ke {REMOTE_BASE} ===")
            sftp = client.open_sftp()
            php_files = []
            for rel in files_to_upload:
                local_path = os.path.join(LOCAL_BASE, rel.replace("/", os.sep))
                if not os.path.isfile(local_path):
                    raise FileNotFoundError(f"File tidak ditemukan: {local_path}")
                remote_path = f"{REMOTE_BASE}/{rel}"
                ensure_remote_dir(sftp, posixpath.dirname(remote_path))
                sftp.put(local_path, remote_path)
                print(f"  UPLOADED: {rel} ({os.path.getsize(local_path)} bytes)")
                if rel.endswith(".php"):
                    php_files.append(rel)
            sftp.close()

            lint_cmds = [f"php -l {f}" for f in php_files]
            remote_cmds = [f"cd {REMOTE_BASE}"] + lint_cmds + ["php artisan optimize:clear", "php artisan view:clear"]
            out, err, _ = run_remote(client, " && ".join(remote_cmds))
            print(out.strip())
            if err.strip():
                print("STDERR:", err.strip())

        # Selalu jalankan sinkronisasi dua arah llm_usage_logs setiap kali push/deploy!
        sync_llm_usage_bidirectional(client)
    finally:
        client.close()

    if not args.skip_http_check:
        print("\n=== Verifikasi Live HTTP ===")
        for url in [
            "https://cora.upr.ac.id",
            "https://cora.upr.ac.id/admin/login",
            "https://cora.upr.ac.id/stakeholder/login",
        ]:
            req = urllib.request.Request(url, headers={"User-Agent": "CORA-Deploy-Check/1.0"})
            with urllib.request.urlopen(req, timeout=15) as resp:
                print(f"  HTTP {resp.status} {url}")


if __name__ == "__main__":
    main()
