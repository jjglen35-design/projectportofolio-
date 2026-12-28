<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = [
            'nama' => 'Glen Henokh Abelardo',
            'peran' => 'Pelajar & Web Developer',
            'bio' => 'Saya menyukai pengembangan web dengan PHP dan Laravel serta tertarik membangun antarmuka yang rapi dan mudah digunakan.',
            'email' => 'jjglen35@gmail.com',
            'github' => 'https://github.com/jjglen35-design',
            'keahlian' => ['HTML5', 'CSS3', 'JavaScript', 'PHP', 'Laravel', 'MySQL', 'Git'],
            'proyek' => [
                [
                    'judul' => 'Website Portofolio Pribadi',
                    'deskripsi' => 'Halaman profil diri berbasis Laravel dengan struktur Controller, Route, dan Blade.',
                    'teknologi' => 'Laravel • Blade • CSS',
                    'link' => '#'
                ],
                [
                    'judul' => 'Aplikasi Catatan Tugas',
                    'deskripsi' => 'Aplikasi web sederhana untuk mencatat tugas harian dan memantau status pengerjaannya.',
                    'teknologi' => 'PHP • MySQL',
                    'link' => '#'
                ],
                [
                    'judul' => 'Landing Page Komunitas',
                    'deskripsi' => 'Halaman informasi kegiatan dan pendaftaran yang responsif di berbagai ukuran layar.',
                    'teknologi' => 'HTML • CSS • JS',
                    'link' => '#'
                ],
            ]
        ];

        return view('portofolio', compact('profile'));
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'pesan' => 'required|string|max:1000',
        ]);

        return back()->with('success', 'Terima kasih, ' . $request->nama . '! Pesan kamu sudah diterima.');
    }
}
