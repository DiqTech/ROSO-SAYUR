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
            ['nama' => 'Bayam Hijau Organik', 'kategori' => 'Sayuran Daun', 'satuan' => 'Ikat', 'stok' => 450, 'stok_minimum' => 50],
            ['nama' => 'Wortel Berastagi', 'kategori' => 'Sayuran Buah', 'satuan' => 'kg', 'stok' => 8, 'stok_minimum' => 20],
            ['nama' => 'Tomat Cherry Merah', 'kategori' => 'Sayuran Buah', 'satuan' => 'kg', 'stok' => 120, 'stok_minimum' => 30],
            ['nama' => 'Cabai Merah Keriting', 'kategori' => 'Bumbu', 'satuan' => 'kg', 'stok' => 45, 'stok_minimum' => 15],
            ['nama' => 'Selada Keriting', 'kategori' => 'Sayuran Daun', 'satuan' => 'kg', 'stok' => 12, 'stok_minimum' => 30],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}
