import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const themeKey = 'studenthub-theme';
const root = document.documentElement;

const setTheme = (theme) => {
    root.dataset.theme = theme;
    localStorage.setItem(themeKey, theme);
};

const updateToggleLabels = () => {
    const isDark = root.dataset.theme === 'dark';
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        const label = button.querySelector('[data-theme-label]');
        if (label) {
            label.textContent = isDark ? 'Dark' : 'Light';
        }
    });
};

const bindThemeToggles = () => {
    if (window.__studenthubThemeBound) {
        updateToggleLabels();
        return;
    }
    window.__studenthubThemeBound = true;

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
            setTheme(next);
            updateToggleLabels();
        });
    });

    updateToggleLabels();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindThemeToggles);
} else {
    bindThemeToggles();
}

const createChatSession = (surface) => {
    const panel = surface.querySelector('[data-chat-panel]') || surface;
    const toggle = surface.querySelector('[data-chat-toggle]');
    const closeBtn = surface.querySelector('[data-chat-close]');
    const form = surface.querySelector('[data-chat-form]');
    const input = surface.querySelector('[data-chat-input]');
    const messagesEl = surface.querySelector('[data-chat-messages]');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const endpoint = surface.getAttribute('data-chat-endpoint') || '/ai/chat';
    const greeting = surface.getAttribute('data-chat-greeting') || '';

    if (!form || !input || !messagesEl) {
        return null;
    }

    let history = [];
    let greeted = false;

    const renderMessage = (role, content) => {
        const wrapper = document.createElement('div');
        wrapper.className = role === 'user'
            ? 'ml-auto max-w-[80%] rounded-2xl bg-gray-900 text-white px-3 py-2'
            : 'mr-auto max-w-[80%] rounded-2xl bg-gray-50 text-gray-800 px-3 py-2 border border-gray-200';
        wrapper.textContent = content;
        messagesEl.appendChild(wrapper);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const ensureGreeting = () => {
        if (!greeted && greeting) {
            renderMessage('assistant', greeting);
            greeted = true;
        }
    };

    const openPanel = () => {
        if (panel.classList.contains('hidden')) {
            panel.classList.remove('hidden');
        }
        ensureGreeting();
    };

    const closePanel = () => {
        if (panel !== surface) {
            panel.classList.add('hidden');
        }
    };

    const sendMessage = async (message) => {
        if (!message) {
            return;
        }

        openPanel();
        renderMessage('user', message);
        history.push({ role: 'user', content: message });

        const typingBubble = document.createElement('div');
        typingBubble.className = 'mr-auto max-w-[80%] rounded-2xl bg-gray-50 text-gray-500 px-3 py-2 border border-gray-200';
        typingBubble.textContent = 'Thinking...';
        messagesEl.appendChild(typingBubble);
        messagesEl.scrollTop = messagesEl.scrollHeight;

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf || '',
                },
                body: JSON.stringify({
                    message,
                    history: history.slice(-8),
                }),
            });

            if (!response.ok) {
                throw new Error('Chat request failed.');
            }

            const data = await response.json();
            typingBubble.remove();
            const reply = data.reply || 'Sorry, I could not answer that.';
            renderMessage('assistant', reply);
            history.push({ role: 'assistant', content: reply });
        } catch (error) {
            typingBubble.remove();
            renderMessage('assistant', 'Sorry, something went wrong. Please try again.');
        }
    };

    toggle?.addEventListener('click', openPanel);
    closeBtn?.addEventListener('click', closePanel);

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const message = input.value.trim();
        if (!message) {
            return;
        }
        input.value = '';
        await sendMessage(message);
    });

    if (!toggle) {
        ensureGreeting();
    }

    return {
        send: sendMessage,
        open: openPanel,
    };
};

const bindChatSurfaces = () => {
    const surfaces = [];
    const surfaceMap = new Map();

    document.querySelectorAll('[data-chat-surface]').forEach((surface) => {
        const session = createChatSession(surface);
        if (!session) {
            return;
        }
        surfaces.push(session);
        const id = surface.getAttribute('data-chat-id');
        if (id) {
            surfaceMap.set(id, session);
        }
    });

    if (surfaces.length === 0) {
        return;
    }

    document.querySelectorAll('[data-chat-prompt]').forEach((button) => {
        button.addEventListener('click', () => {
            const prompt = button.getAttribute('data-chat-prompt') || button.textContent.trim();
            const targetId = button.getAttribute('data-chat-target');
            const session = targetId ? surfaceMap.get(targetId) : surfaces[0];
            if (session && prompt) {
                session.send(prompt);
            }
        });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindChatSurfaces);
} else {
    bindChatSurfaces();
}
