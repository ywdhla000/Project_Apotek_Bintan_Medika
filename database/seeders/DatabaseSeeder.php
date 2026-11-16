<?php

namespace Database\Seeders;

use App\Models\Obat;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['identifier' => 'admin@bintanmedika.com'], ['name' => 'Apt. S Melka', 'password' => 'Admin@2313#', 'role' => 'admin']);
        User::updateOrCreate(['identifier' => 'demo@bintanmedika.com'], ['name' => 'Atsilah Halimatus', 'password' => 'pembeli123@A', 'role' => 'pembeli']);

        $sup = collect([
            ['PT Kimia Farma', '021-5551234', 'Batam Centre'],
            ['PT Kalbe Farma', '021-5559876', 'Tanjungpinang'],
            ['PT Mitra Alkes', '0770-445566', 'Bintan'],
        ])->map(fn ($s) => Supplier::firstOrCreate(['nama' => $s[0]], ['kontak' => $s[1], 'alamat' => $s[2]]));

        $gambar = json_decode(file_get_contents(__DIR__ . '/obat_gambar.json'), true);
        $info = json_decode(file_get_contents(__DIR__ . '/obat_info.json'), true);
        $rows = [
            [1, 'Paracetamol 500 mg', 0, 12000, 84, '2027-08-01', 1], [2, 'Amoxicillin 500 mg', 1, 38000, 40, '2027-01-15', 2],
            [3, 'Vitamin C 1000 mg', 2, 55000, 63, '2026-12-20', 2], [4, 'Termometer Digital', 3, 48000, 22, '2030-01-01', 3],
            [5, 'Antasida Doen', 0, 9500, 120, '2027-06-01', 1], [6, 'Omeprazole 20 mg', 1, 42000, 30, '2027-03-10', 1],
            [7, 'Multivitamin Anak', 4, 67000, 35, '2027-04-01', 2], [8, 'Alat Tensi Digital', 3, 285000, 9, '2030-01-01', 3],
            [9, 'Minyak Kayu Putih', 5, 18000, 90, '2028-01-01', 1], [10, 'Zinc 20 mg', 2, 31000, 51, '2027-09-01', 2],
            [11, 'Susu Formula Tahap 2', 4, 142000, 17, '2027-02-01', 2], [12, 'Hand Sanitizer 100 ml', 5, 15000, 75, '2028-05-01', 3],
        ];
        foreach ($rows as [$id, $nama, $k, $harga, $stok, $exp, $s]) {
            Obat::updateOrCreate(['nama' => $nama], [
                'gambar' => $gambar[$nama] ?? null, 'kategori' => Obat::KATEGORI[$k], 'harga' => $harga, 'stok' => $stok, 'exp' => $exp,
                'supplier_id' => $sup[$s - 1]->id, 'resep' => $k === 1,
                'kegunaan' => $info[$id]['kegunaan'] ?? null, 'dosis' => $info[$id]['dosis'] ?? null, 'peringatan' => $info[$id]['peringatan'] ?? null,
            ]);
        }
    }
}