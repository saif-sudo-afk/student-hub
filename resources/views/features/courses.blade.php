<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Courses') }}
            </h2>
            <span class="text-sm text-gray-500">Browse and manage course content.</span>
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
                    <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Course title or code"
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
                    <label class="text-sm font-medium text-gray-700">Study Year</label>
                    <select name="study_year"
                            class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All years</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected($filters['study_year'] === $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800">
                        Apply filters
                    </button>
                    <a href="{{ route('courses.index') }}"
                       class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            @php
                $canManage = in_array(auth()->user()->role, ['admin', 'professor'], true);
                $isEditing = !empty($editCourse);
            @endphp

            @if ($canManage)
                <div id="manage" class="bg-white shadow-sm rounded-2xl p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $isEditing ? 'Edit Course' : 'Create Course' }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $isEditing ? 'Update course details below.' : 'Add a new course for students.' }}
                            </p>
                        </div>
                        @if ($isEditing)
                            <a href="{{ route('courses.index', request()->except('edit')) }}"
                               class="text-sm text-gray-500 hover:text-gray-700">Cancel edit</a>
                        @endif
                    </div>

                    <form method="POST"
                          action="{{ $isEditing ? route('courses.update', $editCourse) : route('courses.store') }}"
                          class="mt-6 grid gap-4 sm:grid-cols-2">
                        @csrf
                        @if ($isEditing)
                            @method('PATCH')
                        @endif

                        <div class="sm:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" required
                                   value="{{ old('title', $editCourse->title ?? '') }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('title')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Code (optional)</label>
                            <input type="text" name="code"
                                   value="{{ old('code', $editCourse->code ?? '') }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('code')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Major (optional)</label>
                            <input type="text" name="major"
                                   value="{{ old('major', $editCourse->major ?? '') }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('major')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Study Year (optional)</label>
                            <input type="text" name="study_year"
                                   value="{{ old('study_year', $editCourse->study_year ?? '') }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('study_year')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Description (optional)</label>
                            <textarea name="description" rows="3"
                                      class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $editCourse->description ?? '') }}</textarea>
                            @error('description')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2 flex justify-end">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-gray-900 text-white font-semibold">
                                {{ $isEditing ? 'Save changes' : 'Create course' }}
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-2">
                @forelse ($courses as $course)
                    <article class="bg-white shadow-sm rounded-2xl p-6 space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $course->title }}</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $course->code ?: 'No code' }}
                                    · {{ $course->major ?: 'All majors' }}
                                    · {{ $course->study_year ?: 'All years' }}
                                </p>
                            </div>
                            <span class="text-xs text-gray-500 border border-gray-200 rounded-full px-3 py-1">
                                {{ $course->materials_count }} materials
                            </span>
                        </div>

                        @if ($course->description)
                            <p class="text-sm text-gray-700 leading-relaxed">
                                {{ $course->description }}
                            </p>
                        @endif

                        <div class="border-t pt-4 space-y-3">
                            <div class="flex items-center justify-between text-sm font-medium text-gray-700">
                                <span>Course Materials</span>
                                @if ($canManage)
                                    <a href="{{ route('courses.index', array_merge(request()->query(), ['edit' => $course->id])) }}"
                                       class="text-indigo-600 hover:text-indigo-800 text-xs">Edit course</a>
                                @endif
                            </div>
                            <div class="space-y-2 text-sm">
                                @forelse ($course->materials as $material)
                                    <div class="flex items-center justify-between gap-4 border rounded-lg px-3 py-2">
                                        <div>
                                            <p class="text-gray-900 font-medium">{{ $material->title }}</p>
                                            <p class="text-xs text-gray-500">{{ $material->original_name }}</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('materials.download', $material) }}"
                                               class="text-indigo-600 hover:text-indigo-800 text-xs">Download</a>
                                            @if ($canManage)
                                                <form method="POST" action="{{ route('materials.destroy', $material) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs"
                                                            onclick="return confirm('Delete this file?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-500">No materials uploaded yet.</p>
                                @endforelse
                            </div>
                        </div>

                        @if ($canManage)
                            <form method="POST" action="{{ route('materials.store') }}" enctype="multipart/form-data"
                                  class="border-t pt-4 space-y-3">
                                @csrf
                                <input type="hidden" name="category" value="course">
                                <input type="hidden" name="course_id" value="{{ $course->id }}">

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label class="text-xs font-medium text-gray-600">File title</label>
                                        <input type="text" name="title" required
                                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                    <div>
                                        <label class="text-xs font-medium text-gray-600">File</label>
                                        <input type="file" name="file" required
                                               class="mt-1 w-full text-sm text-gray-600">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="text-xs font-medium text-gray-600">Description (optional)</label>
                                        <input type="text" name="description"
                                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit"
                                            class="px-3 py-2 rounded-lg bg-gray-900 text-white text-xs font-semibold">
                                        Upload material
                                    </button>
                                </div>
                            </form>
                        @endif
                    </article>
                @empty
                    <div class="bg-white shadow-sm rounded-2xl p-8 text-center text-gray-500">
                        No courses found.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
