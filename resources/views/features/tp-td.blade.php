<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('TP & TD') }}
            </h2>
            <span class="text-sm text-gray-500">Practical work and tutorial resources.</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="GET" class="bg-white shadow-sm rounded-2xl p-6 grid gap-4 lg:grid-cols-5">
                <div>
                    <label class="text-sm font-medium text-gray-700">Search</label>
                    <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="TP/TD title"
                           class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Type</label>
                    <select name="type"
                            class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All</option>
                        <option value="tp" @selected($filters['type'] === 'tp')>TP</option>
                        <option value="td" @selected($filters['type'] === 'td')>TD</option>
                    </select>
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
                    <a href="{{ route('tp-td.index') }}"
                       class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            @php
                $canManage = in_array(auth()->user()->role, ['admin', 'professor'], true);
                $isEditing = !empty($editMaterial);
            @endphp

            @if ($canManage)
                <div id="manage" class="bg-white shadow-sm rounded-2xl p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $isEditing ? 'Edit TP/TD' : 'Upload TP/TD' }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $isEditing ? 'Update the resource details.' : 'Share a new practical or tutorial file.' }}
                            </p>
                        </div>
                        @if ($isEditing)
                            <a href="{{ route('tp-td.index', request()->except('edit')) }}"
                               class="text-sm text-gray-500 hover:text-gray-700">Cancel edit</a>
                        @endif
                    </div>

                    <form method="POST"
                          action="{{ $isEditing ? route('materials.update', $editMaterial) : route('materials.store') }}"
                          enctype="multipart/form-data"
                          class="mt-6 grid gap-4 sm:grid-cols-2">
                        @csrf
                        @if ($isEditing)
                            @method('PATCH')
                        @endif

                        <div class="sm:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" required
                                   value="{{ old('title', $editMaterial->title ?? '') }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('title')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Type</label>
                            <select name="category"
                                    class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    @if ($isEditing) disabled @endif>
                                <option value="tp" @selected(old('category', $editMaterial->category ?? '') === 'tp')>TP</option>
                                <option value="td" @selected(old('category', $editMaterial->category ?? '') === 'td')>TD</option>
                            </select>
                            @if ($isEditing)
                                <input type="hidden" name="category" value="{{ $editMaterial->category }}">
                            @endif
                            @error('category')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Major (optional)</label>
                            <input type="text" name="major"
                                   value="{{ old('major', $editMaterial->major ?? '') }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('major')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Study Year (optional)</label>
                            <input type="text" name="study_year"
                                   value="{{ old('study_year', $editMaterial->study_year ?? '') }}"
                                   class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('study_year')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Description (optional)</label>
                            <textarea name="description" rows="3"
                                      class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $editMaterial->description ?? '') }}</textarea>
                            @error('description')
                                <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        @if (! $isEditing)
                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">File</label>
                                <input type="file" name="file" required class="mt-2 w-full text-sm text-gray-600">
                                @error('file')
                                    <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @else
                            <p class="sm:col-span-2 text-xs text-gray-500">
                                File replacement is not available yet. Delete and re-upload if needed.
                            </p>
                        @endif

                        <div class="sm:col-span-2 flex justify-end">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-gray-900 text-white font-semibold">
                                {{ $isEditing ? 'Save changes' : 'Upload' }}
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($materials as $material)
                    <article class="bg-white shadow-sm rounded-2xl p-6 space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $material->title }}</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ strtoupper($material->category) }}
                                    · {{ $material->major ?: 'All majors' }}
                                    · {{ $material->study_year ?: 'All years' }}
                                </p>
                            </div>
                            <span class="text-xs text-gray-500 border border-gray-200 rounded-full px-3 py-1">
                                {{ $material->uploader?->name ?? 'Staff' }}
                            </span>
                        </div>

                        @if ($material->description)
                            <p class="text-sm text-gray-700 leading-relaxed">
                                {{ $material->description }}
                            </p>
                        @endif

                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>{{ $material->original_name }}</span>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('materials.download', $material) }}"
                                   class="text-indigo-600 hover:text-indigo-800 text-xs">Download</a>
                                @if ($canManage)
                                    <a href="{{ route('tp-td.index', array_merge(request()->query(), ['edit' => $material->id])) }}"
                                       class="text-indigo-600 hover:text-indigo-800 text-xs">Edit</a>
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
                    </article>
                @empty
                    <div class="bg-white shadow-sm rounded-2xl p-8 text-center text-gray-500">
                        No TP/TD resources yet.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $materials->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
