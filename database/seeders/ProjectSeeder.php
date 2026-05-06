<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('projects')->insert([
            [
                'title' => 'SaaS Admin Dashboard',
                'description' => 'A comprehensive admin panel for multi-tenant SaaS applications featuring real-time analytics, user role management, and subscription billing integration.',
                'problem' => 'Clients needed a way to manage thousands of users and track revenue metrics without complex spreadsheet manual updates.',
                'solution' => 'Built a robust dashboard using Laravel and Alpine.js with automated reporting and granular permission systems.',
                'result' => 'Reduced admin overhead by 40% and improved data accuracy for stakeholders.',
                'tech' => json_encode(['Laravel', 'Tailwind CSS', 'Alpine.js', 'MySQL']),
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
                'github' => '#',
                'demo' => '#'
            ],
            // ... I can add others if I want, but for demonstration this is enough.
        ]);
    }
}
