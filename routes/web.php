<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfessorDashboardController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\TpTdController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->dashboardRouteName());
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'show'])->name('admin.dashboard');
});

Route::middleware(['auth', 'verified', 'role:professor'])->group(function () {
    Route::get('/professor/dashboard', [ProfessorDashboardController::class, 'show'])->name('professor.dashboard');
});

Route::middleware(['auth', 'verified', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentDashboardController::class, 'show'])
        ->name('student.dashboard');
    Route::patch('/student/academic', [StudentDashboardController::class, 'updateAcademic'])
        ->name('student.academic.update');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/ai-assistant', [ChatController::class, 'index'])->name('ai.index');
    Route::get('/academic-calendar', [AcademicCalendarController::class, 'index'])
        ->name('academic-calendar.index');
    Route::post('/ai/chat', [ChatController::class, 'reply'])
        ->middleware('throttle:20,1')
        ->name('ai.chat');
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/tp-td', [TpTdController::class, 'index'])->name('tp-td.index');
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])
        ->name('materials.download');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->middleware(['verified'])
        ->name('announcements.index');

    Route::middleware(['verified', 'role:admin,professor'])->group(function () {
        Route::post('/announcements', [AnnouncementController::class, 'store'])
            ->name('announcements.store');
        Route::patch('/announcements/{announcement}', [AnnouncementController::class, 'update'])
            ->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
            ->name('announcements.destroy');

        Route::post('/courses', [CourseController::class, 'store'])
            ->name('courses.store');
        Route::patch('/courses/{course}', [CourseController::class, 'update'])
            ->name('courses.update');
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
            ->name('courses.destroy');

        Route::post('/materials', [MaterialController::class, 'store'])
            ->name('materials.store');
        Route::patch('/materials/{material}', [MaterialController::class, 'update'])
            ->name('materials.update');
        Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])
            ->name('materials.destroy');
    });

    Route::middleware(['verified', 'role:admin'])->group(function () {
        Route::post('/academic-calendar', [AcademicCalendarController::class, 'store'])
            ->name('academic-calendar.store');
        Route::patch('/academic-calendar/{academicEvent}', [AcademicCalendarController::class, 'update'])
            ->name('academic-calendar.update');
        Route::delete('/academic-calendar/{academicEvent}', [AcademicCalendarController::class, 'destroy'])
            ->name('academic-calendar.destroy');
    });
});

require __DIR__.'/auth.php';
