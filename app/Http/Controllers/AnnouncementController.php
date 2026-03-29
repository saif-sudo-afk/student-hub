<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Announcement::query()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $search = trim((string) $request->get('q'));
        $major = trim((string) $request->get('major'));
        $audience = trim((string) $request->get('audience'));
        $user = $request->user();

        if ($user->role === 'student') {
            if ($major === '' && $user->major) {
                $major = $user->major;
            }
            if ($audience === '') {
                $audience = 'student';
            }
        } elseif ($user->role === 'professor' && $audience === '') {
            $audience = 'professor';
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($major !== '') {
            $query->where(function ($builder) use ($major) {
                $builder->whereNull('major')->orWhere('major', $major);
            });
        }

        if ($audience !== '') {
            $query->where(function ($builder) use ($audience) {
                $builder->where('audience', 'all')->orWhere('audience', $audience);
            });
        }

        $announcements = $query->paginate(8)->withQueryString();

        $majors = Announcement::query()
            ->select('major')
            ->whereNotNull('major')
            ->distinct()
            ->orderBy('major')
            ->pluck('major');

        $editAnnouncement = null;
        $editId = $request->get('edit');

        if ($editId && $user && in_array($user->role, ['admin', 'professor'], true)) {
            $editAnnouncement = Announcement::findOrFail($editId);
            $this->ensureOwnership($editAnnouncement);
        }

        return view('announcements.index', [
            'announcements' => $announcements,
            'majors' => $majors,
            'filters' => [
                'q' => $search,
                'major' => $major,
                'audience' => $audience,
            ],
            'editAnnouncement' => $editAnnouncement,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string'],
            'major' => ['nullable', 'string', 'max:100'],
            'audience' => ['required', 'string', 'in:all,student,professor,admin'],
        ]);

        $data['published_at'] = now();
        $data['user_id'] = $request->user()->id;

        Announcement::create($data);

        return redirect()
            ->route('announcements.index')
            ->with('status', 'Announcement published.');
    }


    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->ensureOwnership($announcement);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string'],
            'major' => ['nullable', 'string', 'max:100'],
            'audience' => ['required', 'string', 'in:all,student,professor,admin'],
        ]);

        $announcement->update($data);

        return redirect()
            ->route('announcements.index')
            ->with('status', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->ensureOwnership($announcement);

        $announcement->delete();

        return redirect()
            ->route('announcements.index')
            ->with('status', 'Announcement deleted.');
    }

    private function ensureOwnership(Announcement $announcement): void
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        if ($user->role !== 'admin' && $announcement->user_id !== $user->id) {
            abort(403);
        }
    }
}
