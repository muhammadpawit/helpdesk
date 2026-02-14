<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
                Schema::create('helpdesk_pelaporan', function (Blueprint $table) {
            $table->id();
            
            // Identitas Tiket
            $table->string('kode_tiket')->unique(); // Contoh: TICKET-202310-001
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade'); // Siapa yang lapor
            
            // Detail Masalah
            $table->string('judul'); // Ringkasan masalah
            $table->text('deskripsi'); // Detail lengkap
            $table->string('kategori')->nullable(); // Hardware, Software, Jaringan, dll. (Bisa ubah jadi foreignId jika ada tabel master kategori)
            $table->string('lokasi')->nullable(); // Cth: Ruang Server, Lantai 2, Meja 10
            
            // Klasifikasi
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi', 'critical'])->default('sedang');
            $table->enum('status', [
                'menunggu',     // Baru dibuat, belum diapa-apain
                'diproses',     // Sudah diambil teknisi
                'ditahan',      // Menunggu sparepart/vendor
                'selesai',      // Sudah diperbaiki
                'ditolak'       // Laporan tidak valid
            ])->default('menunggu');

            // Bukti / File
            $table->string('lampiran')->nullable(); // Path foto/screenshot error
            
            // Penanganan (Oleh IT Support/Teknisi)
            $table->foreignId('teknisi_id')->nullable()->constrained('staff')->nullOnDelete(); // Siapa yang ngerjain
            $table->timestamp('tgl_mulai_kerja')->nullable(); // Kapan mulai dikerjakan
            $table->timestamp('tgl_selesai')->nullable(); // Kapan selesai
            $table->text('catatan_teknisi')->nullable(); // Laporan penyelesaian dari teknisi (Root cause)

            $table->timestamps();
            $table->softDeletes(); // Agar data history tidak hilang permanen
            
            // Indexing untuk mempercepat pencarian/filter dashboard
            $table->index('status');
            $table->index('staff_id');
            $table->index('teknisi_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('helpdesk_pelaporan');
    }
};