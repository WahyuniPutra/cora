<?php

namespace App\Services;

use App\Models\ProjectConsent;

class ConsentIntentService
{
    /**
     * Deteksi perintah kontrol bahasa alami selama wawancara (AU4 / RV1 / RV2 / RV3).
     * Mengembalikan salah satu: 'skip', 'pause', 'stop', 'delete_last', 'confused', atau null.
     */
    public function detectIntent(string $text): ?string
    {
        $normalized = mb_strtolower(trim($text), 'UTF-8');
        if ($normalized === '') {
            return null;
        }

        // Batasi panjang pesan perintah agar jawaban panjang deskriptif tidak salah dianggap perintah kontrol,
        // kecuali frasa perintah sangat eksplisit.
        $wordCount = count(preg_split('/\s+/u', $normalized) ?: []);

        // 1. Delete / Redact last answer
        if (preg_match('/\b(hapus\s+jawaban(\s+saya)?|delete\s+my\s+(last\s+)?answer|redact\s+my\s+(last\s+)?answer|tarik\s+jawaban\s+saya)\b/iu', $normalized)) {
            return 'delete_last';
        }

        // 2. Stop / End interview
        if (preg_match('/^(stop|berhenti|akhiri|selesai|quit|end\s+interview|end\s+this\s+interview|stop\s+interview)$/iu', $normalized)
            || preg_match('/\b(saya\s+ingin\s+berhenti|akhiri\s+(sesi|wawancara)|hentikan\s+(sesi|wawancara)|i\s+want\s+to\s+(stop|end)|please\s+stop\s+(the\s+)?interview)\b/iu', $normalized)) {
            return 'stop';
        }

        // 3. Pause / Break
        if (preg_match('/^(jeda|pause|tunggu|istirahat|break)$/iu', $normalized)
            || ($wordCount <= 10 && preg_match('/\b(jeda\s+sebentar|tunggu\s+sebentar|istirahat\s+sebentar|pause\s+(the\s+)?interview|wait\s+a\s+(second|moment)|need\s+a\s+break|hold\s+on)\b/iu', $normalized))) {
            return 'pause';
        }

        // 4. Skip question
        if (preg_match('/^(lewati|skip|lewat|next|pass)$/iu', $normalized)
            || ($wordCount <= 12 && preg_match('/\b(lewati\s+(pertanyaan(\s+ini)?|saja)|skip\s+(this\s+)?question|pertanyaan\s+berikutnya|next\s+question|tidak\s+ingin\s+menjawab|prefer\s+not\s+to\s+answer)\b/iu', $normalized))) {
            return 'skip';
        }

        // 5. Confused / Unsure (RV2 trigger)
        if ($wordCount <= 14 && preg_match('/\b(saya\s+bingung|kurang\s+paham|tidak\s+paham|kurang\s+jelas|i\s+am\s+confused|i\'m\s+confused|not\s+sure\s+what\s+you\s+mean|unclear)\b/iu', $normalized)) {
            return 'confused';
        }

        return null;
    }

    /**
     * RMAR Set-up Check ("Test one question the authorised source cannot answer"):
     * Jika peserta menanyakan fakta studi/etik/kompensasi/persetujuan lembaga yang tidak tersedia
     * pada dokumen sumber resmi, CORA mengakui celah fakta tersebut dan memberi jalur kontak peneliti
     * bernama tanpa mengarang jawaban.
     */
    public function detectUnanswerableSourceQuestion(string $text, ?ProjectConsent $consent, ?array $consentSnapshot = null): ?string
    {
        $normalized = mb_strtolower(trim($text), 'UTF-8');
        if ($normalized === '') {
            return null;
        }

        $isQuestion = str_contains($normalized, '?')
            || preg_match('/\b(apakah|berapa|siapa|bagaimana|kapan|dimana|di\s+mana|what|who|when|where|how|is\s+there|do\s+you|will\s+i)\b/iu', $normalized);

        if (! $isQuestion) {
            return null;
        }

        $mentionsPolicyGapTopic = preg_match(
            '/\b(nomor\s+(etik|persetujuan\s+etik|irb|komite\s+etik)|ethics\s+(approval|committee|number|id)|irb\s+number|voucher|honor|bayaran|insentif\s+uang|payment|financial\s+compensation|pihak\s+ketiga\s+luar|third[\s-]party\s+sponsor|hukum|legal\s+liability|asuransi|insurance)\b/iu',
            $normalized
        );

        if (! $mentionsPolicyGapTopic) {
            return null;
        }

        // Prioritaskan consent_snapshot yang disetujui peserta, fallback ke ProjectConsent aktif
        $snap = is_array($consentSnapshot) && ! empty($consentSnapshot) ? $consentSnapshot : [];
        $getField = fn (string $key) => $snap[$key] ?? $consent?->{$key};

        $sourceCorpus = mb_strtolower(implode(' ', array_filter([
            $getField('study_purpose'),
            $getField('simplified_summary'),
            $getField('stakeholder_opening_notice'),
            $getField('compensation'),
            $getField('data_processed'),
            $getField('data_access_roles'),
            $getField('ai_provider_retention_note'),
            $getField('anonymization_withdrawal_note'),
        ])), 'UTF-8');

        // Jika menanyakan nomor komite etik / IRB / asuransi / sponsor dan tidak ada di sumber resmi
        $whoChecked = is_array($snap['who_checked_it'] ?? null) ? $snap['who_checked_it'] : [];
        $namedResearcher = ($whoChecked['reviewer_name'] ?? null)
            ?: $getField('reviewer_name')
            ?: ($getField('pic_name') ?: __('Peneliti Penanggung Jawab'));
        $contact = ($whoChecked['reviewer_contact'] ?? null)
            ?: $getField('reviewer_contact')
            ?: trim(($getField('pic_email') ?? '') . ($getField('pic_phone') ? ' / ' . $getField('pic_phone') : ''));
        $contactDisplay = $contact !== '' ? $contact : __('kontak resmi peneliti pada halaman Hak Saya & Kontak');

        $alreadyAnswered = false;
        if (str_contains($normalized, 'kompensasi') || str_contains($normalized, 'compensation')) {
            $alreadyAnswered = trim((string) $getField('compensation')) !== '' && ! preg_match('/\b(voucher|honor|bayaran|insentif\s+uang|asuransi|insurance)\b/iu', $normalized);
        } elseif (preg_match('/\b(etik|ethics|irb)\b/iu', $normalized)) {
            $alreadyAnswered = preg_match('/\b(no\.?\s*\d|nomor\s*\d|irb|ethics\s*#)/iu', $sourceCorpus) === 1;
        }

        if ($alreadyAnswered) {
            return null;
        }

        return __(
            'Informasi tersebut tidak tercantum dalam dokumen studi resmi yang menjadi acuan CORA, sehingga saya tidak dapat menjawab atau memastikannya. Untuk jawaban yang akurat, silakan hubungi :researcher melalui :contact (Anda juga dapat menjeda sesi ini terlebih dahulu bila diperlukan).',
            [
                'researcher' => $namedResearcher,
                'contact' => $contactDisplay,
            ]
        );
    }
}
