<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Student Dashboard') }}
            </h2>
            <div class="text-sm text-gray-500">Hi, {{ auth()->user()->name }}</div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if (session('status') === 'academic-updated')
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                    Academic details updated.
                </div>
            @endif

            @if (! auth()->user()->major || ! auth()->user()->study_year)
                <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-lg">
                    Please set your major and study year to personalize your content.
                </div>
            @endif

            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <a href="{{ route('announcements.index') }}" class="bg-white shadow-sm rounded-2xl p-6 border border-transparent hover:border-indigo-200">
                    <h3 class="text-lg font-semibold text-gray-900">Announcements</h3>
                    <p class="text-sm text-gray-500 mt-2">Read the latest updates for your major.</p>
                </a>
                <a href="{{ route('courses.index') }}" class="bg-white shadow-sm rounded-2xl p-6 border border-transparent hover:border-indigo-200">
                    <h3 class="text-lg font-semibold text-gray-900">Courses</h3>
                    <p class="text-sm text-gray-500 mt-2">Access course materials and schedules.</p>
                </a>
                <a href="{{ route('tp-td.index') }}" class="bg-white shadow-sm rounded-2xl p-6 border border-transparent hover:border-indigo-200">
                    <h3 class="text-lg font-semibold text-gray-900">TP & TD</h3>
                    <p class="text-sm text-gray-500 mt-2">View practical work and tutorials.</p>
                </a>
            </section>

            <section class="bg-white shadow-sm rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-gray-900">Academic Profile</h3>
                <p class="text-sm text-gray-500 mt-1">Choose your major and study year to personalize your content.</p>

                <form method="POST" action="{{ route('student.academic.update') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="text-sm font-medium text-gray-700">Major</label>
                        <input type="text" name="major" value="{{ old('major', auth()->user()->major) }}" required
                               class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('major')
                            <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Study Year</label>
                        <input type="text" name="study_year" value="{{ old('study_year', auth()->user()->study_year) }}" required
                               class="mt-2 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('study_year')
                            <p class="text-sm text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-gray-900 text-white font-semibold">
                            Save academic info
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
