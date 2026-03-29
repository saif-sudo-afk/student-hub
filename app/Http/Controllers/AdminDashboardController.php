<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function show(): View
    {
        $stats = [
            'students' => User::where('role', User::ROLE_STUDENT)->count(),
            'professors' => User::where('role', User::ROLE_PROFESSOR)->count(),
            'courses' => Course::count(),
            'materials' => Material::count(),
            'announcements' => Announcement::count(),
        ];

        $recentAnnouncements = Announcement::query()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboards.admin', [
            'stats' => $stats,
            'recentAnnouncements' => $recentAnnouncements,
        ]);
    }
}
