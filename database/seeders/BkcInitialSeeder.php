<?php

namespace Database\Seeders;

use App\Models\Belt;
use App\Models\Dojo;
use App\Models\User;
use Illuminate\Database\Seeder;

class BkcInitialSeeder extends Seeder
{
    public function run(): void
    {
        $belts = [
            ['nama_sabuk' => 'Sabuk Putih', 'urutan' => 1, 'biaya_ukt' => 350000],
            ['nama_sabuk' => 'Sabuk Kuning', 'urutan' => 2, 'biaya_ukt' => 350000],
            ['nama_sabuk' => 'Sabuk Oranye', 'urutan' => 3, 'biaya_ukt' => 350000],
            ['nama_sabuk' => 'Sabuk Hijau', 'urutan' => 4, 'biaya_ukt' => 350000],
            ['nama_sabuk' => 'Sabuk Biru', 'urutan' => 5, 'biaya_ukt' => 350000],
            ['nama_sabuk' => 'Sabuk Coklat', 'urutan' => 6, 'biaya_ukt' => 350000],
        ];
        foreach ($belts as $b) {
            Belt::firstOrCreate(['urutan' => $b['urutan']], $b);
        }

        User::firstOrCreate(['email' => 'admin@bkc'], [
            'name' => 'Admin Wilayah 2',
            'password' => 'password123',
            'role' => 'admin',
            'dan_level' => 'DAN 2',
            'is_active' => true,
        ]);

        User::firstOrCreate(['email' => 'bendahara@bkc'], [
            'name' => 'Bendahara Wilayah 2',
            'password' => 'password123',
            'role' => 'bendahara',
            'dan_level' => 'DAN 1',
            'is_active' => true,
        ]);

        User::firstOrCreate(['email' => 'kestafel@bkc'], [
            'name' => 'Kestafel Wilayah 2',
            'password' => 'password123',
            'role' => 'kestafel',
            'dan_level' => 'DAN 3',
            'is_active' => true,
        ]);

        $pelatih = User::firstOrCreate(['email' => 'pelatih@bkc'], [
            'name' => 'Pelatih Utama Contoh',
            'password' => 'password123',
            'role' => 'pelatih',
            'dan_level' => 'DAN 1',
            'is_active' => true,
        ]);

        Dojo::firstOrCreate(['nama_dojo' => 'Dojo Sukamaju'], [
            'user_id' => $pelatih->id,
            'alamat' => 'SDN Sukamaju, Cianjur',
            'hari_latihan' => 'Selasa & Kamis',
            'jam_latihan' => '16:00 - 17:30',
        ]);

        Dojo::firstOrCreate(['nama_dojo' => 'Dojo Cilaku'], [
            'user_id' => $pelatih->id,
            'alamat' => 'GOR Desa Cilaku',
            'hari_latihan' => 'Senin & Rabu',
            'jam_latihan' => '16:00 - 17:30',
        ]);
    }
}