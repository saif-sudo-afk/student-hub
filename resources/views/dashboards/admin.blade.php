<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Admin Dashboard') }}
            </h2>
            <div class="text-sm text-gray-500">Welcome, {{ auth()->user()->name }}</div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="bg-white shadow-sm rounded-2xl p-5">
                    <p class="text-sm text-gray-500">Total Students</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats['students'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">Registered students</p>
                </div>
                <div class="bg-white shadow-sm rounded-2xl p-5">
                    <p class="text-sm text-gray-500">Active Professors</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats['professors'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">Teaching staff</p>
                </div>
                <div class="bg-white shadow-sm rounded-2xl p-5">
                    <p class="text-sm text-gray-500">Courses</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats['courses'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">Active courses</p>
                </div>
                <div class="bg-white shadow-sm rounded-2xl p-5">
                    <p class="text-sm text-gray-500">Resources</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats['materials'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">Uploaded files</p>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-3">
                <div class="bg-white shadow-sm rounded-2xl p-6 lg:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                    <div class="mt-4 text-sm text-gray-600 space-y-3">
                        @forelse ($recentAnnouncements as $announcement)
                            <div class="flex items-start justify-between gap-4 border rounded-lg p-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $announcement->title }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $announcement->author?->name ?? 'System' }}
                                        · {{ $announcement->published_at?->format('M d, Y') ?? 'Draft' }}
                                    </p>
                                </div>
                                <span class="text-xs text-gray-400">{{ strtoupper($announcement->audience) }}</span>
                            </div>
                        @empty
                            <div class="text-sm text-gray-500">No announcements yet.</div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-2xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                    <div class="mt-4 space-y-3 text-sm">
                        <a href="{{ route('announcements.index') }}" class="w-full block text-left px-4 py-3 border rounded-lg hover:bg-gray-50">
                            View announcements
                        </a>
                        <a href="{{ route('announcements.index') }}#manage" class="w-full block text-left px-4 py-3 border rounded-lg hover:bg-gray-50">
                            Create announcement
                        </a>
                        <button class="w-full text-left px-4 py-3 border rounded-lg hover:bg-gray-50">Add new user</button>
                        <button class="w-full text-left px-4 py-3 border rounded-lg hover:bg-gray-50">Create program</button>
                        <button class="w-full text-left px-4 py-3 border rounded-lg hover:bg-gray-50">Review requests</button>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="bg-white shadow-sm rounded-2xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Upcoming Milestones</h3>
                    <p class="mt-4 text-sm text-gray-500">No milestones scheduled.</p>
                </div>

                <div class="bg-white shadow-sm rounded-2xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900">System Status</h3>
                    <p class="mt-4 text-sm text-gray-500">System status not configured yet.</p>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

