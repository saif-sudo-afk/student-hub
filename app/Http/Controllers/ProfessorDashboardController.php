<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Course;
use App\Models\Material;
use Illuminate\View\View;

class ProfessorDashboardController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();

        $stats = [
            'courses' => Course::where('created_by', $user->id)->count(),
            'materials' => Material::where('uploaded_by', $user->id)->count(),
            'announcements' => Announcement::where('user_id', $user->id)->count(),
            'tp_td' => Material::where('uploaded_by', $user->id)
                ->whereIn('category', ['tp', 'td'])
                ->count(),
        ];

        $recentMaterials = Material::query()
            ->where('uploaded_by', $user->id)
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboards.professor', [
            'stats' => $stats,
            'recentMaterials' => $recentMaterials,
        ]);
    }
}
