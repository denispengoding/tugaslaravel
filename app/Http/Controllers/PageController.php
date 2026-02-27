<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Portfolio;

class PageController extends Controller
{
    public function index()
    {
        $hero = [
            'title' => 'Selamat datang di website kami',
            'subtitle' => 'website perusahaan yang menyediakan berbagai layanan',
        ];

        $about = [
            'intro' => [
                'Kami adalah perusahaan digital yang bergerak di bidang pengembangan website dan aplikasi berbasis web dengan fokus pada kualitas, performa, dan tampilan modern.',
                'Dengan pengalaman membangun berbagai jenis website, mulai dari company profile, landing page, hingga web application, kami berkomitmen memberikan solusi digital yang efektif dan efisien.',
                'Kami percaya desain rapi, user experience yang baik, dan teknologi tepat dapat membantu bisnis berkembang lebih cepat.',
            ],
            'visi' => [
                'Menjadi partner digital terpercaya bagi bisnis dan individu dalam membangun kehadiran online yang kuat.',
                'Kami terus mengikuti perkembangan teknologi agar solusi selalu relevan, aman, dan mudah digunakan.',
            ],
            'values' => [
                '✔ Desain modern & responsif',
                '✔ Kode bersih dan terstruktur',
                '✔ Fokus pada user experience',
                '✔ Mudah dikembangkan di masa depan',
            ],
        ];

        $services   = Service::allDummy();
        $portfolios = Portfolio::allDummy();

        return view('index', compact(
            'hero',
            'about',
            'services',
            'portfolios'
        ));
    }

    public function portfolioDetail($slug)
    {
        $projects = Portfolio::allDummy();

        // Cari project berdasarkan slug
        $project = collect($projects)->firstWhere('slug', $slug);

        // Kalau data tidak ditemukan, tampilkan halaman 404
        if (!$project) {
            abort(404);
        }

        // Memanggil file view: resources/views/project_show.blade.php
        return view('project_show', compact('project'));
    }

    public function login()
    {
        return view('login');
    }

    public function data()
    {
        return view('data');
    }
}