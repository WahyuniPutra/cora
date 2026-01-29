<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanTransactionalData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:clean-transactional {--force : Force the operation to run without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membersihkan data transaksional (proyek, wawancara, chat) tetapi mempertahankan data master (user, antipola).';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force') && !$this->confirm('Apakah Anda yakin ingin menghapus semua data transaksi? Data user dan antipola akan TETAP ADA.', true)) {
            $this->info('Operasi dibatalkan.');
            return;
        }

        $this->info('Memulai pembersihan data...');

        // Daftar tabel yang akan dikosongkan (Urutan tidak terlalu penting karena FK check dimatikan, tapi baiknya dari child ke parent)
        $tables = [
            'question_validations',
            'falsevalid',
            'messages',
            'interview_sessions',
            'stakeholder_summaries',
            'rag_personas',
            'personas',
            'rag_knowledge',
            'support_messages',
            'support_conversations',
            'ticket_users', // Jika ada
            'stakeholders',
            'tickets',
            'projects',
            // Tambahkan tabel lain jika perlu
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $this->line("Truncating table: {$table}");
                DB::table($table)->truncate();
            } else {
                $this->warn("Table not found (skipped): {$table}");
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->info('Pembersihan data selesai!');
        $this->info('Tabel berikut TETAP AMAN: users, antipola.');
    }
}
