<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Professor Dashboard') }}
            </h2>
            <div class="text-sm text-gray-500">Hello, {{ auth()->user()->name }}</div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="bg-white shadow-sm rounded-2xl p-5">
                    <p class="text-sm text-gray-500">My Courses</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats['courses'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">Courses created</p>
                </div>
                <div class="bg-white shadow-sm rounded-2xl p-5">
                    <p class="text-sm text-gray-500">Materials</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats['materials'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">Uploaded files</p>
                </div>
                <div class="bg-white shadow-sm rounded-2xl p-5">
                    <p class="text-sm text-gray-500">TP/TD Files</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats['tp_td'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">Practical resources</p>
                </div>
                <div class="bg-white shadow-sm rounded-2xl p-5">
                    <p class="text-sm text-gray-500">Announcements</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats['announcements'] }}</p>
                    <p class="text-xs text-gray-400 mt-2">Published updates</p>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-3">
                <div class="bg-white shadow-sm rounded-2xl p-6 lg:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900">Upcoming Classes</h3>
                    <p class="mt-4 text-sm text-gray-500">Schedule management will appear here.</p>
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
                        <button class="w-full text-left px-4 py-3 border rounded-lg hover:bg-gray-50">Create lesson</button>
                        <button class="w-full text-left px-4 py-3 border rounded-lg hover:bg-gray-50">Post assignment</button>
                        <button class="w-full text-left px-4 py-3 border rounded-lg hover:bg-gray-50">Grade submissions</button>
                        <button class="w-full text-left px-4 py-3 border rounded-lg hover:bg-gray-50">Message class</button>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="bg-white shadow-sm rounded-2xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Pending Reviews</h3>
                    <p class="mt-4 text-sm text-gray-500">No pending reviews.</p>
                </div>

                <div class="bg-white shadow-sm rounded-2xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Uploads</h3>
                    <div class="mt-4 space-y-3 text-sm text-gray-600">
                        @forelse ($recentMaterials as $material)
                            <div class="flex items-center justify-between border rounded-lg p-3">
                                <span>{{ $material->title }}</span>
                                <span class="text-xs text-gray-400">{{ strtoupper($material->category) }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No uploads yet.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

