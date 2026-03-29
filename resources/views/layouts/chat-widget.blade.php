<div data-chat-widget data-chat-surface data-chat-endpoint="/ai/chat" data-chat-greeting="Hi! Ask me about courses, announcements, TP/TD, or the academic calendar." class="fixed bottom-6 right-6 z-50">
    <button type="button"
            data-chat-toggle
            class="flex items-center gap-2 px-4 py-3 rounded-full bg-gray-900 text-white text-sm font-semibold shadow-lg">
        <span>AI Assistant</span>
    </button>

    <div data-chat-panel class="hidden mt-4 w-[340px] sm:w-[380px] bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 bg-gray-50">
            <div>
                <p class="text-sm font-semibold text-gray-900">StudentHub AI</p>
                <p class="text-xs text-gray-500">Ask about courses, TP/TD, announcements.</p>
            </div>
            <button type="button" data-chat-close class="text-gray-500 hover:text-gray-700">x</button>
        </div>

        <div data-chat-messages class="h-72 overflow-y-auto px-4 py-3 space-y-3 text-sm"></div>

        <form data-chat-form class="px-4 py-3 border-t border-gray-200 flex items-center gap-2 bg-white">
            @csrf
            <input type="text"
                   data-chat-input
                   placeholder="Type your question..."
                   class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button type="submit" class="px-3 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold">
                Send
            </button>
        </form>
    </div>
</div>
