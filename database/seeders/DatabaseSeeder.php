<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
            ],
        );

        $barangs = [
            ['kode_barang' => 'BRG-001', 'nama_barang' => 'Keyboard Mechanical', 'kategori' => 'Aksesoris Komputer', 'harga' => 450000, 'stok' => 15],
            ['kode_barang' => 'BRG-002', 'nama_barang' => 'Mouse Wireless', 'kategori' => 'Aksesoris Komputer', 'harga' => 175000, 'stok' => 30],
            ['kode_barang' => 'BRG-003', 'nama_barang' => 'Monitor 24 Inch', 'kategori' => 'Perangkat Komputer', 'harga' => 1850000, 'stok' => 8],
            ['kode_barang' => 'BRG-004', 'nama_barang' => 'Flashdisk 64GB', 'kategori' => 'Storage', 'harga' => 95000, 'stok' => 50],
        ];

        foreach ($barangs as $barang) {
            Barang::updateOrCreate(['kode_barang' => $barang['kode_barang']], $barang);
        }
    }
}
