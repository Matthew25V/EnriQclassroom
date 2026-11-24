/**
 * EnriKlassroom Rule-Based Learning Assistant Client
 */

document.addEventListener('DOMContentLoaded', () => {
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const chatMessages = document.getElementById('chatMessages');
    const chipContainer = document.getElementById('chipContainer');

    if (!chatForm || !chatInput || !chatMessages) return;

    function appendMessage(sender, text, topic = null, moduleSlug = null, moduleTitle = null, followups = []) {
        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${sender}`;

        let contentHtml = '';
        if (sender === 'bot' && topic) {
            contentHtml += `<div class="font-mono text-xs mb-1" style="color: var(--primary-text); font-weight: 700; text-transform: uppercase;">${escapeHtml(topic)}</div>`;
        }

        // Basic markdown formatting: **bold**, *italic*, and `code`
        let formattedText = escapeHtml(text)
            .replace(/`([^`\n]+)`/g, '<code>$1</code>')
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.*?)\*/g, '<em>$1</em>')
            .replace(/\n/g, '<br>');

        contentHtml += `<div>${formattedText}</div>`;

        if (moduleSlug && moduleTitle) {
            contentHtml += `
                <div style="margin-top: 0.75rem; padding-top: 0.5rem; border-top: 1px solid var(--surface-border); font-size: 0.8125rem;">
                    <span class="text-muted">Related Study Module:</span><br>
                    <a href="learning-module.php?slug=${encodeURIComponent(moduleSlug)}" style="font-weight: 600; color: var(--primary-text);">
                        ${escapeHtml(moduleTitle)} &rarr;
                    </a>
                </div>
            `;
        }

        bubble.innerHTML = contentHtml;
        chatMessages.appendChild(bubble);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        // Render follow-up suggestions if available
        if (chipContainer && followups && followups.length > 0) {
            chipContainer.innerHTML = '';
            followups.forEach(q => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn btn-secondary chat-chip';
                btn.textContent = q;
                btn.addEventListener('click', () => {
                    chatInput.value = q;
                    chatForm.dispatchEvent(new Event('submit'));
                });
                chipContainer.appendChild(btn);
            });
        }
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const query = chatInput.value.trim();
        if (!query) return;

        // Add user message to UI
        appendMessage('user', query);
        chatInput.value = '';

        // Add loading placeholder
        const loadingBubble = document.createElement('div');
        loadingBubble.className = 'chat-bubble bot';
        loadingBubble.id = 'loadingIndicator';
        loadingBubble.innerHTML = '<span class="text-muted">Looking up curriculum reference...</span>';
        chatMessages.appendChild(loadingBubble);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        try {
            const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';
            const response = await fetch('ai-assistant.php?action=query', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    query: query,
                    csrf_token: csrfToken
                })
            });

            const data = await response.json();
            const loader = document.getElementById('loadingIndicator');
            if (loader) loader.remove();

            if (data.success) {
                appendMessage(
                    'bot',
                    data.response,
                    data.topic,
                    data.module_slug,
                    data.module_title,
                    data.followups || []
                );
            } else {
                appendMessage('bot', data.message || 'I encountered an issue processing your question. Please try asking again.');
            }
        } catch (err) {
            const loader = document.getElementById('loadingIndicator');
            if (loader) loader.remove();
            appendMessage('bot', 'A connection error occurred. Please verify your network and try again.');
        }
    });
});
