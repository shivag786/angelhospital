<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Article;
use App\Models\Speciality;
use App\Models\ContactMessage;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $statusCounts = Appointment::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        // Appointment requests received over the last 7 days, for the mini bar chart.
        $week = collect(range(6, 0))->map(function ($daysAgo) {
            $day = now()->subDays($daysAgo);

            return [
                'label' => $day->format('D'),
                'total' => Appointment::whereDate('created_at', $day->toDateString())->count(),
            ];
        });

        return view('admin.dashboard', [
            'stats' => [
                'total' => Appointment::count(),
                'pending' => $statusCounts['pending'] ?? 0,
                'today' => Appointment::whereDate('preferred_date', today())->count(),
                'messages' => ContactMessage::where('is_read', false)->count(),
                'reviews' => Testimonial::where('is_approved', false)->count(),
                'articles' => Article::where('is_published', true)->count(),
                'article_views' => (int) Article::sum('views'),
                'month' => Appointment::where('created_at', '>=', now()->startOfMonth())->count(),
            ],
            'topSpecialities' => Speciality::withCount('appointments')
                ->having('appointments_count', '>', 0)->orderByDesc('appointments_count')->take(5)->get(),
            'latestMessages' => ContactMessage::latest()->take(4)->get(),
            'popularArticles' => Article::orderByDesc('views')->take(4)->get(['id', 'title', 'slug', 'views']),
            'statusCounts' => $statusCounts,
            'week' => $week,
            'upcoming' => Appointment::with('speciality')
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('preferred_date', '>=', today())
                ->orderBy('preferred_date')->take(8)->get(),
        ]);
    }
}
