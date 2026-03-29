<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function show(): View
    {
        return view('dashboards.student');
    }

    public function updateAcademic(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'major' => ['required', 'string', 'max:100'],
            'study_year' => ['required', 'string', 'max:50'],
        ]);

        $request->user()->update($data);

        return back()->with('status', 'academic-updated');
    }
}
