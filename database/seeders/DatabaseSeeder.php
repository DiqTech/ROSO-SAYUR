<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produk;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Add Owner User
        User::factory()->create([
            'name' => 'Owner ROSO SAYUR',
            'email' => 'owner@rososayur.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Add Admin User
        User::factory()->create([
            'name' => 'Admin ROSO SAYUR',
            'email' => 'admin@rososayur.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Add Dummy Produk
        $produks = [
            // Sayuran
            ['nama' => 'Bayam Hijau Organik', 'kategori' => 'Sayuran', 'satuan' => 'Ikat', 'stok' => 450, 'stok_minimum' => 50],
            ['nama' => 'Wortel Berastagi', 'kategori' => 'Sayuran', 'satuan' => 'Kg', 'stok' => 8, 'stok_minimum' => 20],
            ['nama' => 'Kangkung Hidroponik', 'kategori' => 'Sayuran', 'satuan' => 'Ikat', 'stok' => 120, 'stok_minimum' => 30],
            ['nama' => 'Tomat Cherry Merah', 'kategori' => 'Sayuran', 'satuan' => 'Kg', 'stok' => 45, 'stok_minimum' => 15],
            ['nama' => 'Selada Keriting', 'kategori' => 'Sayuran', 'satuan' => 'Kg', 'stok' => 12, 'stok_minimum' => 30],

            // Sembako
            ['nama' => 'Beras Premium Mentik', 'kategori' => 'Sembako', 'satuan' => 'Kg', 'stok' => 1500, 'stok_minimum' => 200],
            ['nama' => 'Gula Pasir Kuning', 'kategori' => 'Sembako', 'satuan' => 'Kg', 'stok' => 300, 'stok_minimum' => 50],
            ['nama' => 'Minyak Goreng Botol', 'kategori' => 'Sembako', 'satuan' => 'Liter', 'stok' => 120, 'stok_minimum' => 40],
            ['nama' => 'Telur Ayam Ras', 'kategori' => 'Sembako', 'satuan' => 'Kg', 'stok' => 80, 'stok_minimum' => 25],
            ['nama' => 'Tepung Terigu Segitiga', 'kategori' => 'Sembako', 'satuan' => 'Kg', 'stok' => 200, 'stok_minimum' => 50],

            // Buah
            ['nama' => 'Apel Fuji Super', 'kategori' => 'Buah', 'satuan' => 'Kg', 'stok' => 140, 'stok_minimum' => 30],
            ['nama' => 'Pisang Cavendish', 'kategori' => 'Buah', 'satuan' => 'Sisir', 'stok' => 60, 'stok_minimum' => 15],
            ['nama' => 'Jeruk Medan Manis', 'kategori' => 'Buah', 'satuan' => 'Kg', 'stok' => 85, 'stok_minimum' => 20],
            ['nama' => 'Melon Hijau Madu', 'kategori' => 'Buah', 'satuan' => 'Kg', 'stok' => 30, 'stok_minimum' => 10],
            ['nama' => 'Semangka Merah Tanpa Biji', 'kategori' => 'Buah', 'satuan' => 'Buah', 'stok' => 55, 'stok_minimum' => 20],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}
