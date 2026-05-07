<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\KatalogMenu;
use App\Models\JadwalMakan;
use App\Models\PengukuranFisik;
use App\Models\PresensiMakan;
use App\Models\RiwayatKesehatan;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === 1. USERS ===
        $admin = User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sigizi.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $guru1 = User::create([
            'name' => 'Ibu Sari',
            'email' => 'guru1@sigizi.test',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        $guru2 = User::create([
            'name' => 'Pak Budi',
            'email' => 'guru2@sigizi.test',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        // === 2. KELAS ===
        $kelas1A = Kelas::create(['nama_kelas' => '1A', 'wali_kelas' => 'Ibu Sari', 'tahun_ajaran' => '2025/2026']);
        $kelas1B = Kelas::create(['nama_kelas' => '1B', 'wali_kelas' => 'Pak Budi', 'tahun_ajaran' => '2025/2026']);
        $kelas2A = Kelas::create(['nama_kelas' => '2A', 'wali_kelas' => 'Ibu Ratna', 'tahun_ajaran' => '2025/2026']);
        $kelas2B = Kelas::create(['nama_kelas' => '2B', 'wali_kelas' => 'Pak Joko', 'tahun_ajaran' => '2025/2026']);

        // === 3. SISWA ===
        $siswaData = [
            // Kelas 1A
            ['kelas_id' => $kelas1A->id, 'nisn' => '0081234001', 'nama_lengkap' => 'Ahmad Fauzi', 'tanggal_lahir' => '2018-03-15', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Hj. Fatimah'],
            ['kelas_id' => $kelas1A->id, 'nisn' => '0081234002', 'nama_lengkap' => 'Siti Aisyah', 'tanggal_lahir' => '2018-06-20', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Ibu Aminah'],
            ['kelas_id' => $kelas1A->id, 'nisn' => '0081234003', 'nama_lengkap' => 'Muhammad Rizki', 'tanggal_lahir' => '2018-01-10', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Pak Hasan'],
            ['kelas_id' => $kelas1A->id, 'nisn' => '0081234004', 'nama_lengkap' => 'Nur Haliza', 'tanggal_lahir' => '2018-09-05', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Ibu Mariam'],
            ['kelas_id' => $kelas1A->id, 'nisn' => '0081234005', 'nama_lengkap' => 'Dimas Pratama', 'tanggal_lahir' => '2018-04-22', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Pak Agus'],
            // Kelas 1B
            ['kelas_id' => $kelas1B->id, 'nisn' => '0081234006', 'nama_lengkap' => 'Putri Rahayu', 'tanggal_lahir' => '2018-07-12', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Ibu Dewi'],
            ['kelas_id' => $kelas1B->id, 'nisn' => '0081234007', 'nama_lengkap' => 'Rafi Aditya', 'tanggal_lahir' => '2018-02-28', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Pak Wahyu'],
            ['kelas_id' => $kelas1B->id, 'nisn' => '0081234008', 'nama_lengkap' => 'Anisa Putri', 'tanggal_lahir' => '2018-11-14', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Ibu Rina'],
            ['kelas_id' => $kelas1B->id, 'nisn' => '0081234009', 'nama_lengkap' => 'Farhan Maulana', 'tanggal_lahir' => '2018-05-03', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Pak Dedi'],
            ['kelas_id' => $kelas1B->id, 'nisn' => '0081234010', 'nama_lengkap' => 'Zahra Aulia', 'tanggal_lahir' => '2018-08-17', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Ibu Yuli'],
            // Kelas 2A
            ['kelas_id' => $kelas2A->id, 'nisn' => '0081234011', 'nama_lengkap' => 'Bayu Firmansyah', 'tanggal_lahir' => '2017-01-25', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Pak Firman'],
            ['kelas_id' => $kelas2A->id, 'nisn' => '0081234012', 'nama_lengkap' => 'Citra Lestari', 'tanggal_lahir' => '2017-04-11', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Ibu Lestari'],
            ['kelas_id' => $kelas2A->id, 'nisn' => '0081234013', 'nama_lengkap' => 'Dwi Saputra', 'tanggal_lahir' => '2017-06-30', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Pak Saputra'],
            ['kelas_id' => $kelas2A->id, 'nisn' => '0081234014', 'nama_lengkap' => 'Eka Wulandari', 'tanggal_lahir' => '2017-10-08', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Ibu Wulan'],
            ['kelas_id' => $kelas2A->id, 'nisn' => '0081234015', 'nama_lengkap' => 'Galih Ramadhan', 'tanggal_lahir' => '2017-12-20', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Pak Ramadhan'],
        ];

        $siswaList = [];
        foreach ($siswaData as $data) {
            $siswaList[] = Siswa::create($data);
        }

        // === 4. USER ORANG TUA (untuk siswa pertama) ===
        User::create([
            'name' => 'Hj. Fatimah',
            'email' => 'ortu1@sigizi.test',
            'password' => bcrypt('password'),
            'role' => 'ortu',
            'referensi_id' => $siswaList[0]->id,
        ]);

        User::create([
            'name' => 'Ibu Aminah',
            'email' => 'ortu2@sigizi.test',
            'password' => bcrypt('password'),
            'role' => 'ortu',
            'referensi_id' => $siswaList[1]->id,
        ]);

        // === 5. RIWAYAT KESEHATAN ===
        RiwayatKesehatan::create([
            'siswa_id' => $siswaList[0]->id,
            'alergi_makanan' => 'Kacang, Susu Sapi',
            'riwayat_penyakit' => 'Asma ringan',
            'catatan_khusus' => 'Perlu perhatian saat olahraga',
        ]);
        RiwayatKesehatan::create([
            'siswa_id' => $siswaList[3]->id,
            'alergi_makanan' => 'Udang, Kepiting',
            'riwayat_penyakit' => null,
            'catatan_khusus' => null,
        ]);

        // === 6. KATALOG MENU ===
        $menu1 = KatalogMenu::create(['nama_menu' => 'Nasi Ayam Geprek', 'deskripsi' => 'Nasi putih dengan ayam geprek sambal', 'komposisi' => 'Nasi, Ayam, Sambal, Lalapan', 'kalori' => 450, 'alergen' => null]);
        $menu2 = KatalogMenu::create(['nama_menu' => 'Nasi Soto Ayam', 'deskripsi' => 'Soto ayam dengan nasi putih', 'komposisi' => 'Nasi, Ayam, Kuah Soto, Telur', 'kalori' => 380, 'alergen' => 'Telur']);
        $menu3 = KatalogMenu::create(['nama_menu' => 'Nasi Rendang', 'deskripsi' => 'Nasi putih dengan rendang daging', 'komposisi' => 'Nasi, Daging Sapi, Santan, Rempah', 'kalori' => 520, 'alergen' => 'Susu (Santan)']);
        $menu4 = KatalogMenu::create(['nama_menu' => 'Nasi Ikan Bakar', 'deskripsi' => 'Nasi putih dengan ikan bakar dan sambal', 'komposisi' => 'Nasi, Ikan, Sambal, Sayur', 'kalori' => 400, 'alergen' => 'Ikan']);
        $menu5 = KatalogMenu::create(['nama_menu' => 'Nasi Tempe Orek', 'deskripsi' => 'Nasi putih dengan tempe orek dan sayur', 'komposisi' => 'Nasi, Tempe, Kecap, Sayur Bening', 'kalori' => 350, 'alergen' => 'Kedelai']);

        // === 7. JADWAL MAKAN ===
        $jadwalList = [];
        $menus = [$menu1, $menu2, $menu3, $menu4, $menu5];
        for ($i = 0; $i < 5; $i++) {
            $jadwalList[] = JadwalMakan::create([
                'menu_id' => $menus[$i]->id,
                'tanggal' => Carbon::now()->startOfWeek()->addDays($i)->format('Y-m-d'),
                'waktu_makan' => 'siang',
            ]);
        }

        // === 8. PENGUKURAN FISIK (6 bulan data kontinu untuk tren chart) ===
        foreach ($siswaList as $index => $siswa) {
            $baseTB = rand(110, 125);
            $baseBB = rand(20, 28);

            for ($bulan = 5; $bulan >= 0; $bulan--) {
                $tb = $baseTB + (5 - $bulan) * 0.4; // TB naik ~0.4 cm/bulan
                $tglUkur = Carbon::now()->subMonths($bulan)->startOfMonth()->addDays(rand(10, 20));

                // Skenario variasi per siswa
                if ($index === 0) {
                    // Ahmad Fauzi: BB turun terus (trigger early warning BB turun)
                    $bb = $baseBB - (5 - $bulan) * 0.5;
                } elseif ($index === 3) {
                    // Nur Haliza: BB rendah stabil (trigger early warning gizi kurang)
                    $bb = 16 + (5 - $bulan) * 0.1;
                } elseif ($index === 5) {
                    // Putri Rahayu: BB tinggi (gizi lebih/obesitas)
                    $bb = 32 + (5 - $bulan) * 0.3;
                } else {
                    // Siswa lain: pertumbuhan normal dengan sedikit variasi
                    $bb = $baseBB + (5 - $bulan) * rand(2, 4) / 10;
                }

                $imt = PengukuranFisik::hitungIMT($bb, $tb);

                // Tentukan status gizi dengan fallback sederhana
                $usiaBulan = (int) Carbon::parse($siswa->tanggal_lahir)->diffInMonths($tglUkur);
                $statusData = \App\Models\StandarGizi::tentukanStatusGizi($imt, $usiaBulan, $siswa->jenis_kelamin);

                if ($statusData['z_score'] === null) {
                    if ($imt < 13.5) {
                        $statusData = ['status' => 'Gizi Buruk', 'z_score' => -3];
                    } elseif ($imt < 14.5) {
                        $statusData = ['status' => 'Gizi Kurang', 'z_score' => -2];
                    } elseif ($imt > 20) {
                        $statusData = ['status' => 'Obesitas', 'z_score' => 2];
                    } elseif ($imt > 18) {
                        $statusData = ['status' => 'Gizi Lebih', 'z_score' => 1];
                    } else {
                        $statusData = ['status' => 'Gizi Baik', 'z_score' => 0];
                    }
                }

                PengukuranFisik::create([
                    'siswa_id' => $siswa->id,
                    'tgl_ukur' => $tglUkur->format('Y-m-d'),
                    'tinggi_badan' => round($tb, 2),
                    'berat_badan' => round($bb, 2),
                    'imt' => $imt,
                    'status_gizi' => $statusData['status'],
                    'z_score' => $statusData['z_score'],
                    'recorded_by' => $guru1->id,
                ]);
            }
        }

        // === 9. PRESENSI MAKAN (minggu ini) ===
        $statusOptions = ['Habis', 'Habis', 'Habis', 'Sisa Sedikit', 'Sisa Banyak', 'Tidak Makan'];
        foreach ($siswaList as $siswa) {
            foreach ($jadwalList as $jadwal) {
                PresensiMakan::create([
                    'siswa_id' => $siswa->id,
                    'jadwal_id' => $jadwal->id,
                    'tanggal' => $jadwal->tanggal,
                    'status_makan' => $statusOptions[array_rand($statusOptions)],
                    'keterangan' => null,
                    'recorded_by' => $guru1->id,
                ]);
            }
        }

        // === 8. STANDAR GIZI WHO ===
        $this->call(StandarGiziSeeder::class);
    }
}
