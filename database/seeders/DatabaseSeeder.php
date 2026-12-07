<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public static function defaultCategories(): array
    {
        return [
            ['name' => 'Infrastruktur & Jalan Desa', 'description' => 'Jalan berlubang, jembatan rusak, drainase/selokan, dan lampu penerangan jalan.'],
            ['name' => 'Pelayanan Administrasi Desa', 'description' => 'Surat pengantar, pengurusan KTP/KK, dan pelayanan kantor balai desa.'],
            ['name' => 'Kebersihan & Lingkungan', 'description' => 'Penumpukan sampah, kebersihan lingkungan RT/RW, dan pencemaran.'],
            ['name' => 'Keamanan & Ketertiban', 'description' => 'Poskamling, gangguan ketertiban umum, dan keamanan lingkungan desa.'],
            ['name' => 'Bantuan Sosial & Kesehatan', 'description' => 'Penyaluran bansos/BLT, layanan posyandu, dan fasilitas kesehatan warga.'],
            ['name' => 'Pertanian & Irigasi', 'description' => 'Saluran irigasi persawahan, hama tanaman, dan sarana pertanian warga.'],
        ];
    }

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@sipemas.test'],
            [
                'name' => 'Admin Pemerintah Desa',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'identity_number' => '3201010000010001',
                'phone' => '081200000001',
            ]
        );

        $petugas = User::updateOrCreate(
            ['email' => 'petugas@sipemas.test'],
            [
                'name' => 'Budi Santoso (Perangkat Desa)',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
                'identity_number' => '3201010000020002',
                'phone' => '081200000002',
            ]
        );

        $pelapor1 = User::updateOrCreate(
            ['email' => 'pelapor@sipemas.test'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password123'),
                'role' => 'pelapor',
                'identity_number' => '3201015508900003',
                'phone' => '081200000003',
            ]
        );

        $pelapor2 = User::updateOrCreate(
            ['email' => 'ahmad@sipemas.test'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('password123'),
                'role' => 'pelapor',
                'identity_number' => '3201011204880004',
                'phone' => '081200000004',
            ]
        );

        $categories = [];
        foreach (self::defaultCategories() as $item) {
            $categories[] = Category::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
        }

        if (Complaint::count() === 0) {
            $c1 = Complaint::create([
                'ticket_code' => 'ADU-' . now()->format('Ymd') . '-0001',
                'user_id' => $pelapor1->id,
                'category_id' => $categories[0]->id,
                'title' => 'Lampu Penerangan Jalan RT 02 Mati',
                'description' => 'Dua tiang lampu penerangan jalan di pertigaan Dusun Sukamaju RT 02 RW 01 sudah mati sejak tiga malam lalu sehingga jalanan gelap.',
                'location' => 'Dusun Sukamaju RT 02 / RW 01',
                'status' => 'selesai',
                'resolved_at' => now()->subHours(3),
            ]);

            ComplaintResponse::create([
                'complaint_id' => $c1->id,
                'user_id' => $petugas->id,
                'message' => 'Laporan diterima, petugas teknis desa sedang menuju lokasi untuk pengecekan.',
                'status_after' => 'diproses',
            ]);

            ComplaintResponse::create([
                'complaint_id' => $c1->id,
                'user_id' => $petugas->id,
                'message' => 'Bohlam dan saklar otomatis sudah diganti baru. Lampu jalan kembali menyala normal.',
                'status_after' => 'selesai',
            ]);

            $c2 = Complaint::create([
                'ticket_code' => 'ADU-' . now()->format('Ymd') . '-0002',
                'user_id' => $pelapor1->id,
                'category_id' => $categories[2]->id,
                'title' => 'Saluran Drainase Tersumbat Sampah',
                'description' => 'Selokan di depan balai warga RW 03 tersumbat sampah dan lumpur sehingga air meluap ke jalan saat hujan deras.',
                'location' => 'Jl. Melati RW 03',
                'status' => 'diproses',
            ]);

            ComplaintResponse::create([
                'complaint_id' => $c2->id,
                'user_id' => $admin->id,
                'message' => 'Tim kebersihan desa dan pengurus RW 03 sudah dijadwalkan untuk pembersihan besok pagi.',
                'status_after' => 'diproses',
            ]);

            Complaint::create([
                'ticket_code' => 'ADU-' . now()->format('Ymd') . '-0003',
                'user_id' => $pelapor2->id,
                'category_id' => $categories[0]->id,
                'title' => 'Jalan Berlubang di Dusun Krajan',
                'description' => 'Terdapat lubang cukup dalam di jalan utama Dusun Krajan yang membahayakan pengendara motor.',
                'location' => 'Dusun Krajan RT 04 / RW 02',
                'status' => 'menunggu',
            ]);
        }
    }
}
