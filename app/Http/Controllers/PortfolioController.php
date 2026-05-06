<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = [
            [
                'title' => 'SaaS Admin Dashboard',
                'description' => 'A comprehensive admin panel for multi-tenant SaaS applications featuring real-time analytics, user role management, and subscription billing integration.',
                'problem' => 'Clients needed a way to manage thousands of users and track revenue metrics without complex spreadsheet manual updates.',
                'solution' => 'Built a robust dashboard using Laravel and Alpine.js with automated reporting and granular permission systems.',
                'result' => 'Reduced admin overhead by 40% and improved data accuracy for stakeholders.',
                'tech' => ['Laravel', 'Tailwind CSS', 'Alpine.js', 'MySQL'],
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
                'github' => '#',
                'demo' => '#'
            ],
            [
                'title' => 'E-commerce API Engine',
                'description' => 'A headless e-commerce backend with support for thousands of products, complex inventory logic, and seamless Stripe payment integration.',
                'problem' => 'Existing legacy systems were slow and couldn\'t handle peak traffic during sales events.',
                'solution' => 'Developed a high-performance REST API with Redis caching and optimized database queries.',
                'result' => 'Handles over 10,000 requests per minute with sub-100ms response times.',
                'tech' => ['Laravel', 'REST API', 'Redis', 'Stripe'],
                'image' => 'https://images.unsplash.com/photo-1557821552-17105176677c?auto=format&fit=crop&w=800&q=80',
                'github' => '#',
                'demo' => '#'
            ],
            [
                'title' => 'Healthcare Booking System',
                'description' => 'An automated appointment scheduling platform with real-time notifications, calendar sync, and patient record management.',
                'problem' => 'Medical clinics were losing patients due to double-bookings and missed appointments.',
                'solution' => 'Implemented a synchronized calendar system with SMS/Email notifications using Twilio and Mailgun.',
                'result' => 'Decreased no-show rates by 65% across 50+ clinics.',
                'tech' => ['Laravel', 'Livewire', 'PostgreSQL', 'Twilio'],
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=800&q=80',
                'github' => '#',
                'demo' => '#'
            ]
        ];

        $services = [
            [
                'title' => 'Laravel Web Applications',
                'description' => 'Custom enterprise-grade web applications built with clean code and scalable architecture.',
                'icon' => 'code'
            ],
            [
                'title' => 'API Development',
                'description' => 'Secure, well-documented RESTful and GraphQL APIs for mobile and web frontends.',
                'icon' => 'api'
            ],
            [
                'title' => 'SaaS MVP Development',
                'description' => 'Fast-tracking your idea from concept to a production-ready Minimum Viable Product.',
                'icon' => 'rocket'
            ],
            [
                'title' => 'Backend Optimization',
                'description' => 'Refactoring legacy code and optimizing database performance for speed and efficiency.',
                'icon' => 'zap'
            ]
        ];

        $skills = [
            ['name' => 'Laravel', 'level' => 'Expert'],
            ['name' => 'PHP', 'level' => 'Expert'],
            ['name' => 'MySQL', 'level' => 'Advanced'],
            ['name' => 'REST APIs', 'level' => 'Advanced'],
            ['name' => 'Tailwind CSS', 'level' => 'Advanced'],
            ['name' => 'Redis/Caching', 'level' => 'Intermediate'],
            ['name' => 'Docker', 'level' => 'Intermediate'],
            ['name' => 'AWS', 'level' => 'Intermediate'],
        ];

        return view('portfolio', compact('projects', 'services', 'skills'));
    }
}
