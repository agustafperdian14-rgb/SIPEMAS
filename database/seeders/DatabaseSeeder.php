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
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@sipemas.test'],
            [
                'name' => 'Administrator Utama',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'identity_number' => 'ADM001',
                'phone' => '081200000001',
            ]
        );

        $petugas = User::updateOrCreate(
            ['email' => 'petugas@sipemas.test'],
            [
                'name' => 'Budi Santoso (Petugas)',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
                'identity_number' => 'PTG001',
                'phone' => '081200000002',
            ]
        );

        $pelapor1 = User::updateOrCreate(
            ['email' => 'pelapor@sipemas.test'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password123'),
                'role' => 'pelapor',
                'identity_number' => '211011400101',
                'phone' => '081200000003',
            ]
        );

        $pelapor2 = User::updateOrCreate(
            ['email' => 'ahmad@sipemas.test'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('password123'),
                'role' => 'pelapor',
                'identity_number' => '211011400202',
                'phone' => '081200000004',
            ]
        );

        $categoriesData = [
            ['name' => 'Fasilitas Kampus', 'description' => 'Kerusakan ruang kelas, AC, proyektor, kursi, atau sarana belajar.'],
            ['name' => 'Layanan IT & Jaringan', 'description' => 'Kendala WiFi, portal akademik, atau laboratorium komputer.'],
            ['name' => 'Kebersihan & Lingkungan', 'description' => 'Sampah, toilet, taman, dan kebersihan area umum.'],
            ['name' => 'Keamanan & Ketertiban', 'description' => 'Parkir, kehilangan barang, atau keamanan lingkungan.'],
            ['name' => 'Administrasi & Pelayanan', 'description' => 'Keluhan terkait layanan loket, surat-menyurat, atau tata usaha.'],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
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
                'title' => 'AC Ruang Kelas V.402 Tidak Dingin',
                'description' => 'AC di ruang kelas V.402 lantai 4 sudah dua hari hanya mengeluarkan angin dan ruangan terasa panas saat jam kuliah siang.',
                'location' => 'Gedung Viktor Lantai 4 - R.402',
                'status' => 'selesai',
                'resolved_at' => now()->subHours(3),
            ]);

            ComplaintResponse::create([
                'complaint_id' => $c1->id,
                'user_id' => $petugas->id,
                'message' => 'Laporan diterima, teknisi sedang menuju lokasi untuk pengecekan freon.',
                'status_after' => 'diproses',
            ]);

            ComplaintResponse::create([
                'complaint_id' => $c1->id,
                'user_id' => $petugas->id,
                'message' => 'Filter AC sudah dibersihkan dan freon telah diisi ulang. AC kembali normal.',
                'status_after' => 'selesai',
            ]);

            $c2 = Complaint::create([
                'ticket_code' => 'ADU-' . now()->format('Ymd') . '-0002',
                'user_id' => $pelapor1->id,
                'category_id' => $categories[1]->id,
                'title' => 'WiFi Area Perpustakaan Sering Putus',
                'description' => 'Koneksi WiFi kampus di area baca lantai 2 sering disconnect setiap 5 menit sejak kemarin sore.',
                'location' => 'Perpustakaan Pusat Lt. 2',
                'status' => 'diproses',
            ]);

            ComplaintResponse::create([
                'complaint_id' => $c2->id,
                'user_id' => $admin->id,
                'message' => 'Tim IT sudah kami tugaskan untuk mengecek access point di lantai 2.',
                'status_after' => 'diproses',
            ]);

            Complaint::create([
                'ticket_code' => 'ADU-' . now()->format('Ymd') . '-0003',
                'user_id' => $pelapor2->id,
                'category_id' => $categories[2]->id,
                'title' => 'Lampu Toilet Pria Lantai 3 Mati',
                'description' => 'Lampu di toilet pria dekat tangga darurat lantai 3 mati total sehingga gelap saat sore hari.',
                'location' => 'Gedung Utama Lt. 3',
                'status' => 'menunggu',
            ]);
        }
    }
}
