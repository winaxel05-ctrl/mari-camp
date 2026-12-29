
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanans')
                ->cascadeOnDelete();

            $table->foreignId('produk_id')
                ->constrained('produks')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rating');

            $table->text('komentar');

            $table->text('balasan_admin')->nullable();

            $table->timestamps();

            // MENCEGAH ULASAN GANDA
            $table->unique(['pemesanan_id', 'produk_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasans');
    }
};
