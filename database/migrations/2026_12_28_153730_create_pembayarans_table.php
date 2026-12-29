
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->unique()
                ->constrained('pemesanans')
                ->cascadeOnDelete();

            $table->enum('metode_pembayaran', [
                'transfer_bank',
                'bayar_di_tempat'
            ]);

            $table->unsignedBigInteger('jumlah_bayar');

            $table->string('bukti_pembayaran')->nullable();

            $table->enum('status_pembayaran', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'lunas',
                'ditolak'
            ])->default('belum_dibayar');

            $table->timestamp('tanggal_pembayaran')->nullable();

            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('tanggal_verifikasi')->nullable();

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
