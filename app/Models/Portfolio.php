<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    public static function allDummy(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Starlight Company Profile',
                'subtitle' => 'Website Profil Perusahaan Premium',
                'subtitle_en' => 'Premium Company Profile Website',
                'slug' => 'starlight-company-profile',
                'short_description' => 'Website elegan bernuansa sinematik untuk membangun identitas brand premium.',
                'description' => 'Website company profile dengan dark theme modern, animasi halus, dan struktur konten storytelling untuk meningkatkan kredibilitas dan daya tarik visual brand.',
                'thumbnail' => 'img/aurora.jpg', 
                'images' => [
                    'thumbnail' => 'img/aurora.jpg', 
                  'images' => [
                'img/h1.jpg', 
                'img/h2.jpg', 
                'img/h3.jpg',
                ],
                ],
                'tech_stack' => [
                    'HTML',
                    'Tailwind CSS',
                    'JavaScript',
                ],
                'features' => [
                    'Cinematic Hero Section',
                    'Smooth Scroll Animation',
                    'Responsive Layout',
                    'Optimized Performance',
                ],
                'client' => 'Starlight Corp',
                'year' => 2024,
                'category' => 'Company Website',
                'url' => '#',
            ],

            [
                'id' => 2,
                'title' => 'Aurora Landing Experience',
                'subtitle' => 'Landing Page Konversi Tinggi',
                'subtitle_en' => 'High-Converting Landing Page',
                'slug' => 'aurora-landing-experience',
                'short_description' => 'Landing page konversi tinggi dengan aksen glow dan gradient modern.',
                'description' => 'Landing page dirancang dengan fokus pada conversion rate, CTA yang kuat, dan visual glow biru-ungu untuk memberikan pengalaman digital yang immersive.',
                'thumbnail' => 'img/st.jpg',
                'images' => [
                    'img/portofolio/h1.jpg', // Sementara saya samakan agar tidak pecah
                    'img/portofolio/h2.jpg',
                ],
                'tech_stack' => [
                    'HTML',
                    'Tailwind CSS',
                ],
                'features' => [
                    'Strong CTA Section',
                    'Gradient Glow UI',
                    'Mobile Optimized',
                ],
                'client' => 'Aurora Digital',
                'year' => 2024,
                'category' => 'Landing Page',
                'url' => '#',
            ],

            [
                'id' => 3,
                'title' => 'Nebula Web Application',
                'subtitle' => 'Aplikasi Web Modern & Terstruktur',
                'subtitle_en' => 'Modern & Structured Web Application',
                'slug' => 'nebula-web-application',
                'short_description' => 'Aplikasi web modern dengan dashboard elegan dan sistem terstruktur.',
                'description' => 'Web application dengan fitur autentikasi, manajemen role, dan integrasi API.',
                'thumbnail' => 'img/nebula.jpg',
                'images' => [
                    'img/portofolio/h1.jpg', // Sementara saya samakan
                    'img/portofolio/h3.jpg',
                ],
                'tech_stack' => [
                    'Laravel',
                    'REST API',
                    'JavaScript',
                ],
                'features' => [
                    'Authentication System',
                    'Role Management',
                    'Interactive Dashboard',
                ],
                'client' => 'Nebula Tech',
                'year' => 2023,
                'category' => 'Web Application',
                'url' => '#',
            ],
        ];
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::allDummy() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }
}