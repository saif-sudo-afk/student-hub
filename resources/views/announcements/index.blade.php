<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Announcements') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="GET" class="bg-white shadow-sm rounded-2xl p-6 grid gap-4 lg:grid-cols-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Search</label>
                    <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Title or keyword"
                           class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Major</label>
                    <select name="major"
                            class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All majors</option>
                        @foreach ($majors as $major)
                            <option value="{{ $major }}" @selected($filters['major'] === $major)>{{ $major }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Audience</label>
                    <select name="audience"
                            class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All audiences</option>
                        <option value="all" @selected($filters['audience'] === 'all')>All</option>
                        <option value="student" @selected($filters['audience'] === 'student')>Students</option>
                        <option value="professor" @selected($filters['audience'] === 'professor')>Professors</option>
                        <option value="admin" @selected($filters['audience'] === 'admin')>Admins</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800">
                        Apply filters
                    </button>
                    <a href="{{ route('announcements.index') }}"
                       class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            @php
                $canManage = in_array(auth()->user()->role, ['admin', 'professor'], true);
                $isEditing = !empty($editAnnouncement);
            @endphp

            @if ($canManage)
                <div id="manage" class="bg-white shadow-sm rounded-2xl p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $isEditing ? 'Edit Announcement' : 'Create Announcement' }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $isEditing ? 'Update the selected announcement below.' : 'Share an update with your audience.' }}
                            </p>
                        </div>
                        @if ($isEditing)
                            <a href="{{ route('announcements.index', request()->except('edit')) }}"
                               class="text-sm text-gray-500 hover:text-gray-700">Cancel edit</a>
                        @endif
                    </div>

                    <form method="POST"
                          action="{{ $isEditing ? route('announcements.update', $editAnnouncement) : route('announcements.store') }}"
                          class="mt-6 grid gap-5">
                        @csrf
                        @if ($isEditing)
                            @method('PATCH')
                        @endif

                        <div>
                            <label class="text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title"
                                   value="{{ old('title', $editAnnouncement->title ?? '') }}"
                                   required
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('title')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Announcement</label>
                            <textarea name="body" rows="5" required
                                      class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('body', $editAnnouncement->body ?? '') }}</textarea>
                            @error('body')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Major (optional)</label>
                                <input type="text" name="major"
                                       value="{{ old('major', $editAnnouncement->major ?? '') }}"
                                       class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('major')
                                    <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Audience</label>
                                <select name="audience" required
                                        class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="all" @selected(old('audience', $editAnnouncement->audience ?? 'all') === 'all')>All</option>
                                    <option value="student" @selected(old('audience', $editAnnouncement->audience ?? '') === 'student')>Students</option>
                                    <option value="professor" @selected(old('audience', $editAnnouncement->audience ?? '') === 'professor')>Professors</option>
                                    <option value="admin" @selected(old('audience', $editAnnouncement->audience ?? '') === 'admin')>Admins</option>
                                </select>
                                @error('audience')
                                    <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-gray-900 text-white font-semibold">
                                {{ $isEditing ? 'Save changes' : 'Publish' }}
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($announcements as $announcement)
                    <article class="bg-white shadow-sm rounded-2xl p-6 space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $announcement->title }}</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $announcement->published_at?->format('M d, Y') ?? 'Draft' }}
                                    · {{ $announcement->author?->name ?? 'System' }}
                                </p>
                            </div>
                            <span class="text-xs uppercase tracking-wide text-gray-500 border border-gray-200 rounded-full px-3 py-1">
                                {{ $announcement->audience }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-700 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($announcement->body, 220) }}
                        </p>

                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>{{ $announcement->major ?: 'All majors' }}</span>
                            @if ($canManage)
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('announcements.index', array_merge(request()->query(), ['edit' => $announcement->id])) }}"
                                       class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                    <form method="POST" action="{{ route('announcements.destroy', $announcement) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800"
                                                onclick="return confirm('Delete this announcement?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="bg-white shadow-sm rounded-2xl p-8 text-center text-gray-500">
                        No announcements found.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $announcements->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
