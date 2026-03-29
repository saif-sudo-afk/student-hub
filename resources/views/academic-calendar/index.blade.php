<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Academic Calendar') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Hover any event to see details.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('academic-calendar.index', ['month' => $prevMonth]) }}"
                   class="px-3 py-2 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">
                    Previous
                </a>
                <span class="text-sm font-semibold text-gray-700">
                    {{ $month->format('F Y') }}
                </span>
                <a href="{{ route('academic-calendar.index', ['month' => $nextMonth]) }}"
                   class="px-3 py-2 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">
                    Next
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            @php
                $isAdmin = auth()->user()->role === 'admin';
                $isEditing = !empty($editEvent);
            @endphp

            @if ($isAdmin)
                <div id="manage" class="bg-white shadow-sm rounded-2xl p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $isEditing ? 'Edit Event' : 'Add Event' }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $isEditing ? 'Update the event details.' : 'Create a new academic event.' }}
                            </p>
                        </div>
                        @if ($isEditing)
                            <a href="{{ route('academic-calendar.index', request()->except('edit')) }}"
                               class="text-sm text-gray-500 hover:text-gray-700">Cancel edit</a>
                        @endif
                    </div>

                    <form method="POST"
                          action="{{ $isEditing ? route('academic-calendar.update', $editEvent) : route('academic-calendar.store') }}"
                          class="mt-6 grid gap-4 sm:grid-cols-3">
                        @csrf
                        @if ($isEditing)
                            @method('PATCH')
                        @endif

                        <div class="sm:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Event title</label>
                            <input type="text" name="title" required
                                   value="{{ old('title', $editEvent->title ?? '') }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('title')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Date</label>
                            <input type="date" name="event_date" required
                                   value="{{ old('event_date', $editEvent?->event_date?->format('Y-m-d')) }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('event_date')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="sm:col-span-3">
                            <label class="text-sm font-medium text-gray-700">Description (optional)</label>
                            <textarea name="description" rows="3"
                                      class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $editEvent->description ?? '') }}</textarea>
                            @error('description')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="sm:col-span-3 flex justify-end">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-gray-900 text-white font-semibold">
                                {{ $isEditing ? 'Save changes' : 'Add event' }}
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-2xl p-6">
                <div class="grid grid-cols-7 gap-3 text-xs text-gray-500 mb-4">
                    <span>Sun</span>
                    <span>Mon</span>
                    <span>Tue</span>
                    <span>Wed</span>
                    <span>Thu</span>
                    <span>Fri</span>
                    <span>Sat</span>
                </div>

                <div class="grid grid-cols-7 gap-3">
                    @foreach ($calendarDays as $day)
                        @if (is_null($day))
                            <div class="h-24"></div>
                        @else
                            <div class="group border border-gray-200 rounded-xl p-3 min-h-[6rem] relative overflow-visible">
                                <div class="text-sm font-semibold text-gray-700">
                                    {{ $day['day'] }}
                                </div>

                                <div class="mt-2 space-y-2">
                                    @foreach ($day['events'] as $event)
                                        <div class="relative">
                                            <div class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-1 rounded-lg inline-flex items-center gap-2">
                                                <span>{{ $event->title }}</span>
                                            </div>
                                            @if ($event->description)
                                                <div class="opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-200 absolute z-20 left-0 mt-2 w-56 bg-gray-900 text-white text-xs p-3 rounded-lg shadow-lg">
                                                    <p class="font-semibold text-white">{{ $event->title }}</p>
                                                    <p class="text-gray-200 mt-1">{{ $event->description }}</p>
                                                </div>
                                            @endif

                                            @if ($isAdmin)
                                                <div class="flex items-center gap-2 mt-1 text-[11px] text-gray-500">
                                                    <a href="{{ route('academic-calendar.index', ['month' => $month->format('Y-m'), 'edit' => $event->id]) }}"
                                                       class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                                    <form method="POST" action="{{ route('academic-calendar.destroy', $event) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-rose-600 hover:text-rose-800"
                                                                onclick="return confirm('Delete this event?')">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
