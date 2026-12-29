<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [

            // KATEGORI TENDA
            ['Tenda 3 Person', 'Tenda', 50000, 4.9, 28, 8, 'Tenda Kap 3.jpg'],
            ['Tenda 2 Person', 'Tenda', 35000, 4.8, 23, 10, 'Tenda 2.jpg'],
            ['Tenda 4 Person', 'Tenda', 65000, 4.9, 32, 6, 'Tenda 4.jpg'],
            ['Tenda 6 Person', 'Tenda', 85000, 4.8, 18, 5, 'Tenda 6.jpg'],

            // KATEGORI CARRIER
            ['Carrier 60 Liter', 'Carrier', 45000, 4.8, 19, 12, 'Carrier 60.jpg'],
            ['Carrier 38 Liter', 'Carrier', 25000, 4.8, 19, 12, 'carrier 38.jpg'],
            ['Carrier 70 Liter', 'Carrier', 55000, 4.8, 19, 12, 'carrier 70.jpg'],
            ['Carrier 45 Liter', 'Carrier', 35000, 4.8, 19, 12, 'carrier 45.jpg'],

            // KATEGORI SLEEPING BAG
            ['Sleeping Bag Polar', 'Sleeping Bag', 15000, 4.7, 15, 15, 'Sleeping Bag.jpg'],
            ['Sleeping Bag Bulu Angsa', 'Sleeping Bag', 35000, 4.7, 10, 15, 'bulu angsa.jpg'],
            ['Sleeping Bag Mummy', 'Sleeping Bag', 55000, 4.7, 55, 15, 'mummy.jpg'],
            ['Sleeping Bag Sintetis', 'Sleeping Bag', 45000, 4.7, 74, 15, 'sintetic.jpg'],

            // KATEGORI ALAT MASAK
            ['Cooking Set Outdoor', 'Alat Masak', 20000, 4.9, 21, 10, 'cooking set.jpg'],
            ['Kompor Tungku', 'Alat Masak', 25000, 4.9, 31, 10, 'kompor tungku.jpg'],
            ['Kompor Ultralight', 'Alat Masak', 30000, 4.9, 41, 10, 'kompor ul.jpg'],
            ['Kompor Bunga', 'Alat Masak', 20000, 4.9, 11, 10, 'kompor bunga.png'],
            ['Gas Portable', 'Alat Masak', 10000, 4.9, 21, 10, 'Gas.jpg'],
            ['Gas Canister', 'Alat Masak', 15000, 4.9, 11, 10, 'canister.jpg'],

            // KATEGORI AKSESORIS
            ['Matras Camping', 'Aksesoris', 10000, 4.8, 17, 20, 'Matras.png'],
            ['Headlamp LED', 'Aksesoris', 10000, 4.6, 12, 14, 'Headlamp.jpg'],
            ['Kursi Lipat Outdoor', 'Aksesoris', 15000, 4.9, 24, 9, 'Kursi Lipat.jpg'],
            ['Trekking Pole', 'Aksesoris', 12000, 4.7, 16, 11, 'Trekking Pole.jpg'],
            ['Lampu Tenda', 'Aksesoris', 8000, 4.7, 12, 14, 'lampu.png'],
            ['Sarung Tangan', 'Aksesoris', 10000, 4.8, 12, 14, 'Sarung Tangan.jpg'],

            // KATEGORI JAKET
            ['Jaket Waterproof Pria', 'Jaket', 20000, 4.7, 19, 12, 'Jaket.jpg'],
            ['Jaket Waterproof Wanita', 'Jaket', 20000, 4.8, 22, 10, 'jaket wanita.jpg'],
            ['Jaket Puffer', 'Jaket', 30000, 4.9, 52, 15, 'Jaket gelembung.png'],

            // KATEGORI SEPATU
            ['Sepatu Hiking Pria', 'Sepatu', 25000, 4.7, 12, 14, 'Sepatu Pria.jpg'],
            ['Sepatu Hiking Wanita', 'Sepatu', 25000, 4.7, 12, 14, 'Sepatu Wanita.jpg'],

        ];

        foreach ($produks as $produk) {

            Produk::firstOrCreate(
                [
                    'nama' => $produk[0],
                ],
                [
                    'kategori' => $produk[1],
                    'harga' => $produk[2],
                    'rating' => $produk[3],
                    'ulasan' => $produk[4],
                    'stok' => $produk[5],
                    'gambar' => $produk[6],
                ]
            );

        }
    }
}
