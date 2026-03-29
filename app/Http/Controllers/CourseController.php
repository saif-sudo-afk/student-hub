<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->get('q'));
        $major = trim((string) $request->get('major'));
        $studyYear = trim((string) $request->get('study_year'));

        if ($user->role === 'student') {
            if ($major === '' && $user->major) {
                $major = $user->major;
            }
            if ($studyYear === '' && $user->study_year) {
                $studyYear = $user->study_year;
            }
        }

        $query = Course::query()
            ->with(['materials' => function ($builder) {
                $builder->where('category', 'course')->orderByDesc('id');
            }])
            ->withCount(['materials' => function ($builder) {
                $builder->where('category', 'course');
            }]);

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($major !== '') {
            $query->where(function ($builder) use ($major) {
                $builder->whereNull('major')->orWhere('major', $major);
            });
        }

        if ($studyYear !== '') {
            $query->where(function ($builder) use ($studyYear) {
                $builder->whereNull('study_year')->orWhere('study_year', $studyYear);
            });
        }

        $courses = $query->orderBy('title')->paginate(8)->withQueryString();

        $majors = Course::query()
            ->select('major')
            ->whereNotNull('major')
            ->distinct()
            ->orderBy('major')
            ->pluck('major');

        $years = Course::query()
            ->select('study_year')
            ->whereNotNull('study_year')
            ->distinct()
            ->orderBy('study_year')
            ->pluck('study_year');

        $editCourse = null;
        $editId = $request->get('edit');

        if ($editId && in_array($user->role, ['admin', 'professor'], true)) {
            $editCourse = Course::findOrFail($editId);
            $this->ensureOwnership($editCourse, $user->role, $user->id);
        }

        return view('features.courses', [
            'courses' => $courses,
            'majors' => $majors,
            'years' => $years,
            'filters' => [
                'q' => $search,
                'major' => $major,
                'study_year' => $studyYear,
            ],
            'editCourse' => $editCourse,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
            'major' => ['nullable', 'string', 'max:100'],
            'study_year' => ['nullable', 'string', 'max:50'],
        ]);

        $data['created_by'] = $request->user()->id;

        Course::create($data);

        return redirect()
            ->route('courses.index')
            ->with('status', 'Course created.');
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->ensureOwnership($course, $request->user()->role, $request->user()->id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
            'major' => ['nullable', 'string', 'max:100'],
            'study_year' => ['nullable', 'string', 'max:50'],
        ]);

        $course->update($data);

        return redirect()
            ->route('courses.index')
            ->with('status', 'Course updated.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->ensureOwnership($course, $request->user()->role, $request->user()->id);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('status', 'Course deleted.');
    }

    private function ensureOwnership(Course $course, string $role, int $userId): void
    {
        if ($role === 'admin') {
            return;
        }

        if ($course->created_by !== $userId) {
            abort(403);
        }
    }
}
