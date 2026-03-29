<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $monthInput = $request->get('month');
        $month = now()->startOfMonth();
        if ($monthInput) {
            try {
                $month = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
            } catch (\Throwable $e) {
                $month = now()->startOfMonth();
            }
        }

        $events = AcademicEvent::query()
            ->whereBetween('event_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->orderBy('event_date')
            ->orderBy('id')
            ->get()
            ->groupBy(fn ($event) => $event->event_date->toDateString());

        $daysInMonth = $month->daysInMonth;
        $startOffset = $month->dayOfWeek; // 0 (Sun) to 6 (Sat)

        $calendarDays = [];
        for ($i = 0; $i < $startOffset; $i++) {
            $calendarDays[] = null;
        }
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = $month->copy()->day($day)->toDateString();
            $calendarDays[] = [
                'date' => $date,
                'day' => $day,
                'isToday' => $date === now()->toDateString(),
                'events' => $events->get($date, collect()),
            ];
        }

        $editEvent = null;
        $editId = $request->get('edit');
        $user = $request->user();

        if ($editId && $user && $user->role === 'admin') {
            $editEvent = AcademicEvent::findOrFail($editId);
        }

        return view('academic-calendar.index', [
            'month' => $month,
            'calendarDays' => $calendarDays,
            'editEvent' => $editEvent,
            'prevMonth' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonth()->format('Y-m'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
        ]);

        $data['created_by'] = $request->user()->id;

        AcademicEvent::create($data);

        return back()->with('status', 'Event added.');
    }

    public function update(Request $request, AcademicEvent $academicEvent): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
        ]);

        $academicEvent->update($data);

        return back()->with('status', 'Event updated.');
    }

    public function destroy(AcademicEvent $academicEvent): RedirectResponse
    {
        $academicEvent->delete();

        return back()->with('status', 'Event deleted.');
    }
}
