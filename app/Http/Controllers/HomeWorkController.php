<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeworkController extends Controller
{
    public function index()
    {
        // KITA PAKAI DATA DUMMY (CONTOH) DULU
        // Nanti kalau fitur Guru sudah jadi, bagian ini kita ganti dengan Database
        $homeworks = collect([
            (object) [
                'subject' => 'Matematika',
                'title' => 'Latihan Perkalian Dasar',
                'description' => "Kerjakan LKS Halaman 12 Bagian A.\nNomor 1 sampai 10 saja.\nJangan lupa pakai cara!",
                'created_at' => now(), // Hari ini
                'due_date' => now()->addDays(2) // 2 hari lagi
            ],
            (object) [
                'subject' => 'Bahasa Indonesia',
                'title' => 'Membuat Puisi',
                'description' => "Buatlah satu bait puisi tentang 'Keindahan Alam'.\nTulis di buku tulis halus.",
                'created_at' => now()->subDay(), // Kemarin
                'due_date' => now()->addDays(1) // Besok
            ],
            (object) [
                'subject' => 'IPA',
                'title' => 'Pengamatan Tumbuhan',
                'description' => "Bawa 1 jenis daun kering dari lingkungan rumah untuk diamati di kelas.",
                'created_at' => now()->subDays(2), 
                'due_date' => now() // Hari ini deadline
            ],
        ]);

        return view('homework.index', compact('homeworks'));
    }
}