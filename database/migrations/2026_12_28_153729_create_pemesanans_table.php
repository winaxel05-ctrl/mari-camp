
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('kode_pemesanan')->unique();
            $table->string('nama_pelanggan');
            $table->string('no_hp', 20);
            $table->text('alamat');

            $table->date('tanggal_pengambilan');
            $table->date('tanggal_pengembalian');
            $table->unsignedInteger('durasi');

            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('total_harga');

            $table->text('catatan')->nullable();

            $table->enum('status', [
                'menunggu_konfirmasi',
                'dikonfirmasi',
                'sedang_disewa',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_konfirmasi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
