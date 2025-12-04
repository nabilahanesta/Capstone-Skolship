<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon; // <--- PENTING: Tambahkan ini supaya fitur tanggal deadline jalan

class DashboardController extends Controller
{
    public function indexSiswa()
    {
        // 1. DATA JADWAL (YANG SUDAH ADA)
        $jadwal = [
            ['hari' => 'Senin', 'mapel' => 'Matematika', 'jam' => '07:00 - 08:30'],
            ['hari' => 'Senin', 'mapel' => 'B. Indonesia', 'jam' => '08:45 - 10:15'],
        ];

        // 2. DATA TUGAS TERBARU (KITA TAMBAHKAN INI)
        // Ini data pura-pura biar dashboard tidak kosong
        $homeworks = collect([
            (object) [
                'subject' => 'Matematika',
                'title' => 'Matematika Halaman 12',
                'description' => 'Kerjakan LKS Halaman 12 Bagian A...',
                'due_date' => Carbon::tomorrow() // Deadline Besok
            ],
            (object) [
                'subject' => 'B. Indonesia',
                'title' => 'Membuat Puisi',
                'description' => 'Buatlah satu bait puisi...',
                'due_date' => Carbon::now()->addDays(3) // Deadline 3 Hari lagi
            ],
             (object) [
                'subject' => 'IPA',
                'title' => 'Pengamatan Tumbuhan',
                'description' => 'Amati dan gambarlah satu jenis daun kering...',
                'due_date' => Carbon::now()->addDays(3) // Deadline 3 Hari lagi
            ],
        ]);
        
        // 3. KIRIM KEDUA DATA (JADWAL & HOMEWORKS) KE VIEW
        return view('siswa.dashboard', compact('jadwal', 'homeworks'));
    }

    public function showAbsensi()
    {
        $tanggal = date('d F Y'); 
        return view('siswa.absensi', compact('tanggal'));
    }

    public function indexOrangTua()
    {
        $tagihan = [
            ['bulan' => 'Januari 2025', 'status' => 'Lunas', 'jumlah' => 'Rp 250.000'],
            ['bulan' => 'Februari 2025', 'status' => 'Belum Bayar', 'jumlah' => 'Rp 250.000'],
        ];

        return view('orangtua.dashboard', compact('tagihan'));
    }

    public function showJadwal()
    {
        $jadwal_mingguan = [
            'Senin' => [
                ['mapel' => 'Upacara Bendera', 'jam' => '07:00 - 07:45'],
                ['mapel' => 'Matematika', 'jam' => '07:45 - 09:15'],
                ['mapel' => 'B. Indonesia', 'jam' => '09:30 - 11:00'],
            ],
            'Selasa' => [
                ['mapel' => 'PJOK (Olahraga)', 'jam' => '07:00 - 08:30'],
                ['mapel' => 'IPA', 'jam' => '08:45 - 10:15'],
                ['mapel' => 'Seni Budaya', 'jam' => '10:30 - 12:00'],
            ],
            'Rabu' => [
                ['mapel' => 'Matematika', 'jam' => '07:00 - 08:30'],
                ['mapel' => 'B. Inggris', 'jam' => '08:45 - 10:15'],
            ],
            'Kamis' => [
                ['mapel' => 'IPS', 'jam' => '07:00 - 08:30'],
                ['mapel' => 'PKN', 'jam' => '08:45 - 10:15'],
                ['mapel' => 'Agama Islam', 'jam' => '10:30 - 12:00'],
            ],
            'Jumat' => [
                ['mapel' => 'Senam Pagi', 'jam' => '06:30 - 07:30'],
                ['mapel' => 'Pramuka', 'jam' => '07:30 - 09:00'],
            ],
        ];

        return view('siswa.jadwal', compact('jadwal_mingguan'));
    }
}