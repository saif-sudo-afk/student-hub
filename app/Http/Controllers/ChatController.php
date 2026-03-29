<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\Material;
use App\Services\GroqChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if (! in_array($user->role, ['student', 'professor', 'admin'], true)) {
            abort(403);
        }

        return view('ai.index', [
            'profile' => [
                'role' => $user->role,
                'major' => $user->major,
                'study_year' => $user->study_year,
            ],
            'announcements' => $this->getAnnouncements($user, 3),
            'courses' => $this->getCourses($user, 3),
            'materials' => $this->getTpTd($user, 3),
            'events' => $this->getEvents(4),
        ]);
    }

    public function reply(Request $request, GroqChatService $chat): JsonResponse
    {
        $user = $request->user();

        if (! in_array($user->role, ['student', 'professor', 'admin'], true)) {
            abort(403);
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:2000'],
        ]);

        $history = collect($data['history'] ?? [])
            ->map(function ($item) {
                return [
                    'role' => $item['role'] === 'assistant' ? 'assistant' : 'user',
                    'content' => Str::limit(trim($item['content']), 1200),
                ];
            })
            ->take(8)
            ->values()
            ->all();

        $systemPrompt = $this->buildSystemPrompt($user);

        $messages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $history,
            [['role' => 'user', 'content' => trim($data['message'])]]
        );

        $reply = $chat->generate($messages, [
            'temperature' => 0.2,
            'max_tokens' => 900,
        ]);

        return response()->json([
            'reply' => $reply ?: 'Sorry, I could not generate a response.',
        ]);
    }

    private function buildSystemPrompt($user): string
    {
        $context = $this->buildContextSummary($user);

        return implode("\n\n", [
            'You are the StudentHub assistant. Answer clearly, step by step when needed.',
            'Platform: StudentHub has admin, professor, and student dashboards. Main sections are Announcements, Courses, TP/TD, and Academic Calendar. Admins and professors can create content; students can view content and set their major/year.',
            'Use the provided context and role-based rules. If you do not have enough information, ask a clarifying question or say what is missing.',
            'Do not invent data. If data is missing, explain how the user can get it (e.g., admin adds it).',
            'Context:',
            $context,
        ]);
    }

    private function buildContextSummary($user): string
    {
        $lines = [];

        $lines[] = sprintf(
            'User role: %s | Major: %s | Year: %s',
            $user->role,
            $user->major ?: 'not set',
            $user->study_year ?: 'not set'
        );

        $lines[] = 'Recent announcements:';
        $announcements = $this->getAnnouncements($user, 5);
        if ($announcements->isEmpty()) {
            $lines[] = '- none available';
        }
        foreach ($announcements as $announcement) {
            $lines[] = sprintf(
                '- %s (%s) [%s]',
                $announcement->title,
                $announcement->published_at?->format('Y-m-d') ?? $announcement->created_at->format('Y-m-d'),
                $announcement->audience
            );
            if ($announcement->body) {
                $lines[] = sprintf('  Summary: %s', Str::limit(trim(strip_tags($announcement->body)), 140));
            }
        }

        $lines[] = 'Courses:';
        $courses = $this->getCourses($user, 5);
        if ($courses->isEmpty()) {
            $lines[] = '- none available';
        }
        foreach ($courses as $course) {
            $lines[] = sprintf(
                '- %s%s (%s / %s)',
                $course->title,
                $course->code ? ' ['.$course->code.']' : '',
                $course->major ?: 'all',
                $course->study_year ?: 'all'
            );
            if ($course->description) {
                $lines[] = sprintf('  Summary: %s', Str::limit(trim(strip_tags($course->description)), 140));
            }
        }

        $lines[] = 'TP/TD resources:';
        $materials = $this->getTpTd($user, 5);
        if ($materials->isEmpty()) {
            $lines[] = '- none available';
        }
        foreach ($materials as $material) {
            $lines[] = sprintf(
                '- %s (%s) (%s / %s)',
                $material->title,
                strtoupper($material->category),
                $material->major ?: 'all',
                $material->study_year ?: 'all'
            );
            if ($material->description) {
                $lines[] = sprintf('  Summary: %s', Str::limit(trim(strip_tags($material->description)), 140));
            }
        }

        $lines[] = 'Upcoming academic events:';
        $events = $this->getEvents(5);
        if ($events->isEmpty()) {
            $lines[] = '- none available';
        }
        foreach ($events as $event) {
            $lines[] = sprintf(
                '- %s (%s)',
                $event->title,
                $event->event_date->format('Y-m-d')
            );
            if ($event->description) {
                $lines[] = sprintf('  Summary: %s', Str::limit(trim(strip_tags($event->description)), 140));
            }
        }

        return implode("\n", $lines);
    }

    private function getAnnouncements($user, int $limit = 5)
    {
        $query = Announcement::query()->orderByDesc('published_at')->orderByDesc('id');

        if ($user->role === 'student') {
            $query->whereIn('audience', ['all', 'student']);
            if ($user->major) {
                $query->where(function ($builder) use ($user) {
                    $builder->whereNull('major')->orWhere('major', $user->major);
                });
            }
        } elseif ($user->role === 'professor') {
            $query->whereIn('audience', ['all', 'professor']);
        }

        return $query->limit($limit)->get(['title', 'body', 'audience', 'major', 'published_at', 'created_at']);
    }

    private function getCourses($user, int $limit = 5)
    {
        $query = Course::query()->orderBy('title');

        if ($user->role === 'student') {
            if ($user->major) {
                $query->where(function ($builder) use ($user) {
                    $builder->whereNull('major')->orWhere('major', $user->major);
                });
            }
            if ($user->study_year) {
                $query->where(function ($builder) use ($user) {
                    $builder->whereNull('study_year')->orWhere('study_year', $user->study_year);
                });
            }
        }

        return $query->limit($limit)->get(['title', 'code', 'description', 'major', 'study_year']);
    }

    private function getTpTd($user, int $limit = 5)
    {
        $query = Material::query()
            ->whereIn('category', ['tp', 'td'])
            ->orderByDesc('id');

        if ($user->role === 'student') {
            if ($user->major) {
                $query->where(function ($builder) use ($user) {
                    $builder->whereNull('major')->orWhere('major', $user->major);
                });
            }
            if ($user->study_year) {
                $query->where(function ($builder) use ($user) {
                    $builder->whereNull('study_year')->orWhere('study_year', $user->study_year);
                });
            }
        }

        return $query->limit($limit)->get(['title', 'description', 'category', 'major', 'study_year']);
    }

    private function getEvents(int $limit = 5)
    {
        return AcademicEvent::query()
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->limit($limit)
            ->get(['title', 'description', 'event_date']);
    }
}
