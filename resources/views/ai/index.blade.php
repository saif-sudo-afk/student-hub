@php($hideChatWidget = true)

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('AI Assistant') }}
            </h2>
            <div class="text-sm text-gray-500">Ask about announcements, courses, TP/TD, and the academic calendar.</div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[320px_1fr]">
                <aside class="bg-white shadow-sm rounded-2xl p-6 border border-gray-100 space-y-6">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Quick prompts</h3>
                        <div class="mt-4 grid gap-2">
                            <button type="button" data-chat-target="ai-main" data-chat-prompt="What are the latest announcements for my major?" class="text-left px-3 py-2 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50">
                                Latest announcements for my major
                            </button>
                            <button type="button" data-chat-target="ai-main" data-chat-prompt="List the next academic events and their dates." class="text-left px-3 py-2 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50">
                                Upcoming academic events
                            </button>
                            <button type="button" data-chat-target="ai-main" data-chat-prompt="What TP or TD resources are available for me?" class="text-left px-3 py-2 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50">
                                TP/TD resources for me
                            </button>
                            <button type="button" data-chat-target="ai-main" data-chat-prompt="Which courses match my major and year?" class="text-left px-3 py-2 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50">
                                Courses for my major and year
                            </button>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Your profile</h3>
                        <div class="mt-3 text-sm text-gray-600 space-y-1">
                            <div>Role: <span class="font-semibold text-gray-900">{{ $profile['role'] }}</span></div>
                            <div>Major: <span class="font-semibold text-gray-900">{{ $profile['major'] ?: 'not set' }}</span></div>
                            <div>Year: <span class="font-semibold text-gray-900">{{ $profile['study_year'] ?: 'not set' }}</span></div>
                        </div>
                        @if (! $profile['major'] || ! $profile['study_year'])
                            <div class="mt-3 text-xs text-amber-600">
                                Tip: Set your major and year in the student dashboard to personalize answers.
                            </div>
                        @endif
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Context snapshot</h3>
                        <div class="mt-3 space-y-3 text-sm text-gray-600">
                            <div>
                                <div class="font-semibold text-gray-900">Announcements</div>
                                <ul class="mt-1 space-y-1">
                                    @forelse ($announcements as $announcement)
                                        <li>{{ $announcement->title }}</li>
                                    @empty
                                        <li class="text-gray-500">No announcements yet.</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Courses</div>
                                <ul class="mt-1 space-y-1">
                                    @forelse ($courses as $course)
                                        <li>{{ $course->title }}</li>
                                    @empty
                                        <li class="text-gray-500">No courses yet.</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">TP/TD</div>
                                <ul class="mt-1 space-y-1">
                                    @forelse ($materials as $material)
                                        <li>{{ $material->title }}</li>
                                    @empty
                                        <li class="text-gray-500">No TP/TD resources yet.</li>
                                    @endforelse
                                </ul>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Academic events</div>
                                <ul class="mt-1 space-y-1">
                                    @forelse ($events as $event)
                                        <li>{{ $event->title }} ({{ $event->event_date->format('M d') }})</li>
                                    @empty
                                        <li class="text-gray-500">No events scheduled.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                </aside>

                <section class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">StudentHub AI</h3>
                            <p class="text-sm text-gray-500">Ask anything about your learning space.</p>
                        </div>
                        <div class="text-xs text-gray-500">Powered by Groq</div>
                    </div>

                    <div data-chat-surface data-chat-id="ai-main" data-chat-endpoint="/ai/chat" data-chat-greeting="Hi! How can I help you today?">
                        <div data-chat-messages class="h-[420px] overflow-y-auto px-6 py-4 space-y-3 text-sm"></div>

                        <form data-chat-form class="px-6 py-4 border-t border-gray-100 flex items-center gap-3 bg-white">
                            @csrf
                            <input type="text"
                                   data-chat-input
                                   placeholder="Ask about announcements, courses, TP/TD, or the academic calendar..."
                                   class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold">
                                Send
                            </button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
