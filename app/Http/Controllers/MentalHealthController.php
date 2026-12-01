<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MentalHealthController extends Controller
{
    public function index()
    {
        $articles = [
            [
                'title' => 'Mengelola Stres Akademik & Ujian',
                'category' => 'Manajemen Stres',
                'summary' => 'Teknik pernapasan 4-7-8 dan metode Pomodoro untuk menjaga fokus tanpa merasa kewalahan.',
                'tips' => [
                    'Bagi tugas besar menjadi target kecil berdurasi 25 menit.',
                    'Tidur cukup minimal 7–8 jam sebelum hari ujian.',
                    'Hindari membandingkan progres belajar dengan teman.'
                ]
            ],
            [
                'title' => 'Mengenali Tanda Kelelahan Emosional (Burnout)',
                'category' => 'Kesadaran Diri',
                'summary' => 'Perbedaan antara rasa lelah biasa dengan burnout yang membutuhkan istirahat mental.',
                'tips' => [
                    'Luangkan waktu 30 menit tanpa layar (gadget) setiap sore.',
                    'Ceritakan beban pikiran kepada teman tepercaya, orang tua, atau guru BK.',
                    'Lakukan aktivitas fisik ringan seperti jalan santai.'
                ]
            ],
            [
                'title' => 'Membangun Pertemanan Sehat & Anti-Perundungan',
                'category' => 'Sosial & Lingkungan',
                'summary' => 'Cara menetapkan batasan sehat (boundaries) dan merespons perundungan di lingkungan sekolah.',
                'tips' => [
                    'Berani berkata tidak pada ajakan yang merugikan diri sendiri.',
                    'Segera laporkan tindakan perundungan ke petugas UKS atau Guru BK.',
                    'Dukung teman yang terlihat menarik diri dari lingkungan.'
                ]
            ]
        ];

        $contacts = [
            ['name' => 'Ruang Konseling Guru BK', 'schedule' => 'Senin – Jumat, 08.00 – 15.00 WIB', 'location' => 'Gedung B Lantai 1'],
            ['name' => 'Layanan Sahabat Sebaya UKS', 'schedule' => 'Setiap Jam Istirahat', 'location' => 'Ruang UKS Utama'],
            ['name' => 'Layanan SEJIWA (KemenPPPA)', 'schedule' => '24 Jam (Nasional)', 'location' => 'Telepon 119 ext. 8']
        ];

        return view('mental-health.index', compact('articles', 'contacts'));
    }
}