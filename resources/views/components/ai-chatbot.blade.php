{{-- Floating AI Chatbot Widget (Veloce Store) --}}
<div id="veloce-chatbot-root" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40 flex flex-col items-end font-sans">

    {{-- Chat Window --}}
    <div id="veloce-chat-window"
        class="hidden mb-3 w-[calc(100vw-2rem)] sm:w-[390px] h-[520px] max-h-[75vh] sm:max-h-[80vh] bg-[#FAFAF8] rounded-lg border border-[#E5E5E0] shadow-lg flex flex-col overflow-hidden transition-all duration-200">

        {{-- Header --}}
        <div class="px-4 py-3.5 bg-[#171717] text-white flex items-center justify-between shrink-0 border-b border-[#2A2A2A]">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-full bg-white text-[#171717] flex items-center justify-center shrink-0 text-xs font-bold tracking-tight">
                    V
                </div>
                <div class="min-w-0">
                    <h4 class="text-xs sm:text-sm font-semibold tracking-tight truncate">Trợ lý Veloce</h4>
                    <div class="flex items-center gap-1.5 text-[11px] text-[#A3A3A3]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D97745]"></span>
                        <span>Tư vấn chọn giày &amp; size</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-1 shrink-0">
                <button type="button" id="veloce-chat-reset" title="Cuộc trò chuyện mới"
                    class="p-1.5 rounded-md text-[#A3A3A3] hover:text-white hover:bg-white/10 transition-colors">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </button>
                <button type="button" id="veloce-chat-close" title="Đóng"
                    class="p-1.5 rounded-md text-[#A3A3A3] hover:text-white hover:bg-white/10 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        {{-- Messages Container --}}
        <div id="veloce-chat-messages" class="flex-1 overflow-y-auto p-3.5 sm:p-4 space-y-3.5 bg-[#FAFAF8] scroll-smooth">
            {{-- Rendered dynamically --}}
        </div>

        {{-- Input Footer --}}
        <form id="veloce-chat-form" class="p-3 bg-white border-t border-[#E5E5E0] flex items-center gap-2 shrink-0">
            <input type="text" id="veloce-chat-input" maxlength="1000" autocomplete="off"
                placeholder="Hỏi về giày, size, ngân sách..."
                class="flex-1 min-w-0 h-10 rounded-md border border-[#E5E5E0] bg-[#FAFAF8] px-3 text-xs text-[#171717] placeholder-[#737373] focus:outline-none focus:bg-white focus:border-[#171717] transition-colors">
            <button type="submit" id="veloce-chat-send"
                class="w-10 h-10 rounded-md bg-[#171717] hover:bg-[#D97745] text-white flex items-center justify-center shrink-0 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                aria-label="Gửi tin nhắn">
                <i data-lucide="send" class="w-4 h-4"></i>
            </button>
        </form>
    </div>

    {{-- Floating Toggle Button --}}
    <button type="button" id="veloce-chat-toggle"
        class="flex items-center gap-2 rounded-full bg-[#171717] hover:bg-[#D97745] text-white px-4 py-3 shadow-md transition-colors duration-150"
        aria-label="Mở trợ lý tư vấn Veloce">
        <i data-lucide="message-square" class="w-4 h-4 shrink-0"></i>
        <span class="text-xs font-semibold tracking-wide hidden sm:inline">Tư vấn giày</span>
    </button>
</div>

<script>
(function() {
    const toggleBtn = document.getElementById('veloce-chat-toggle');
    const closeBtn = document.getElementById('veloce-chat-close');
    const resetBtn = document.getElementById('veloce-chat-reset');
    const chatWindow = document.getElementById('veloce-chat-window');
    const messagesBox = document.getElementById('veloce-chat-messages');
    const chatForm = document.getElementById('veloce-chat-form');
    const chatInput = document.getElementById('veloce-chat-input');
    const sendBtn = document.getElementById('veloce-chat-send');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const API_HISTORY = "{{ url('/api/client/chatbot/history') }}";
    const API_MESSAGE = "{{ url('/api/client/chatbot/message') }}";

    let historyLoaded = false;
    let isSending = false;

    const DEFAULT_QUICK_PROMPTS = [
        'Tìm giày dưới 2 triệu để đi hằng ngày',
        'Tư vấn giày chạy bộ hoặc đi chơi',
        'Tìm giày Nike hoặc Adidas đang có'
    ];

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[m]);
    }

    function formatMessageText(text) {
        return escapeHtml(text).replace(/\n/g, '<br>');
    }

    function scrollToBottom() {
        if (messagesBox) {
            messagesBox.scrollTop = messagesBox.scrollHeight;
        }
    }

    function renderWelcomeMessage() {
        const chipsHtml = DEFAULT_QUICK_PROMPTS.map(q =>
            `<button type="button" onclick="window.veloceChatbotSendQuick('${escapeHtml(q)}')"
                class="text-left px-3 py-1.5 rounded-md bg-white border border-[#E5E5E0] hover:border-[#171717] text-[11px] font-medium text-[#171717] transition-colors">
                ${escapeHtml(q)}
            </button>`
        ).join('');

        messagesBox.innerHTML = `
            <div class="flex items-start gap-2.5">
                <div class="w-7 h-7 rounded-full bg-[#171717] text-white flex items-center justify-center shrink-0 mt-0.5 text-[11px] font-bold">
                    V
                </div>
                <div class="flex-1 min-w-0 space-y-2.5">
                    <div class="bg-white border border-[#E5E5E0] rounded-lg rounded-tl-none p-3 text-xs text-[#171717] leading-relaxed">
                        Xin chào! Mình là trợ lý tư vấn của <strong>Veloce Store</strong>. Bạn đang tìm giày theo ngân sách, nhu cầu sử dụng hay thương hiệu nào?
                    </div>
                    <div class="flex flex-wrap gap-1.5">${chipsHtml}</div>
                </div>
            </div>
        `;
        if (window.lucide) lucide.createIcons();
    }

    function renderProductCards(products) {
        if (!Array.isArray(products) || products.length === 0) return '';

        return `<div class="space-y-2 mt-2">` + products.map(p => {
            const imgHtml = p.image_url
                ? `<img src="${escapeHtml(p.image_url)}" alt="${escapeHtml(p.name)}" class="w-14 h-14 rounded object-contain p-1 border border-[#E5E5E0] shrink-0 bg-[#F1F1EF]">`
                : `<div class="w-14 h-14 rounded bg-[#F1F1EF] border border-[#E5E5E0] flex items-center justify-center shrink-0 text-[#737373]"><i data-lucide="image" class="w-4 h-4"></i></div>`;

            const stockBadge = p.in_stock
                ? `<span class="text-[10px] font-semibold text-emerald-700">Còn ${p.stock} sp</span>`
                : `<span class="text-[10px] font-semibold text-[#D97745]">Hết hàng</span>`;

            const oldPrice = p.has_discount
                ? `<span class="text-[10px] text-[#737373] line-through">${escapeHtml(p.formatted_price)}</span>`
                : '';

            const metaParts = [];
            if (p.sizes && p.sizes.length) metaParts.push('Size: ' + p.sizes.join(', '));
            if (p.colors && p.colors.length) metaParts.push('Màu: ' + p.colors.join(', '));

            return `
                <div class="bg-white border border-[#E5E5E0] rounded-md p-2.5 flex items-center gap-2.5 hover:border-[#171717] transition-colors">
                    ${imgHtml}
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-[#737373] truncate">${escapeHtml(p.brand_name || 'Veloce')}</p>
                        <h5 class="text-xs font-semibold text-[#171717] line-clamp-1">${escapeHtml(p.name)}</h5>
                        <div class="flex items-center flex-wrap gap-1.5 mt-0.5">
                            <span class="text-xs font-bold text-[#171717]">${escapeHtml(p.formatted_final_price)}</span>
                            ${oldPrice}
                            <span class="text-[#D4D4CE]">•</span>
                            ${stockBadge}
                        </div>
                        ${metaParts.length ? `<p class="text-[10px] text-[#737373] truncate mt-0.5">${escapeHtml(metaParts.join(' • '))}</p>` : ''}
                        <a href="${escapeHtml(p.detail_url)}" class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-semibold text-[#171717] hover:text-[#D97745] transition-colors">
                            <span>Xem chi tiết</span>
                            <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>
            `;
        }).join('') + `</div>`;
    }

    function appendMessage(msg) {
        const wrapper = document.createElement('div');
        if (msg.role === 'user') {
            wrapper.className = 'flex justify-end';
            wrapper.innerHTML = `
                <div class="max-w-[82%] bg-[#171717] text-white rounded-lg rounded-tr-none px-3.5 py-2.5 text-xs leading-relaxed">
                    ${formatMessageText(msg.content)}
                </div>
            `;
        } else {
            wrapper.className = 'flex items-start gap-2.5';
            const productsHtml = renderProductCards(msg.products || []);
            const followUps = Array.isArray(msg.follow_up_questions) && msg.follow_up_questions.length > 0
                ? `<div class="flex flex-wrap gap-1.5 mt-2">` + msg.follow_up_questions.map(q =>
                    `<button type="button" onclick="window.veloceChatbotSendQuick('${escapeHtml(q).replace(/'/g, "\\'")}')"
                        class="text-left px-2.5 py-1 rounded-md bg-white border border-[#E5E5E0] hover:border-[#171717] text-[11px] font-medium text-[#171717] transition-colors">
                        ${escapeHtml(q)}
                    </button>`
                  ).join('') + `</div>`
                : '';

            wrapper.innerHTML = `
                <div class="w-7 h-7 rounded-full bg-[#171717] text-white flex items-center justify-center shrink-0 mt-0.5 text-[11px] font-bold">
                    V
                </div>
                <div class="flex-1 min-w-0">
                    <div class="bg-white border border-[#E5E5E0] rounded-lg rounded-tl-none p-3 text-xs text-[#171717] leading-relaxed">
                        ${formatMessageText(msg.content)}
                    </div>
                    ${productsHtml}
                    ${followUps}
                </div>
            `;
        }

        messagesBox.appendChild(wrapper);
        if (window.lucide) lucide.createIcons();
        scrollToBottom();
    }

    function appendTypingIndicator() {
        const el = document.createElement('div');
        el.id = 'veloce-chat-typing';
        el.className = 'flex items-start gap-2.5';
        el.innerHTML = `
            <div class="w-7 h-7 rounded-full bg-[#171717] text-white flex items-center justify-center shrink-0 mt-0.5 text-[11px] font-bold">
                V
            </div>
            <div class="bg-white border border-[#E5E5E0] rounded-lg rounded-tl-none px-3.5 py-2.5 text-xs text-[#737373] flex items-center gap-2">
                <span class="flex gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#D97745] animate-bounce"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#D97745] animate-bounce" style="animation-delay:0.15s"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#D97745] animate-bounce" style="animation-delay:0.3s"></span>
                </span>
                <span>Đang tìm sản phẩm phù hợp...</span>
            </div>
        `;
        messagesBox.appendChild(el);
        if (window.lucide) lucide.createIcons();
        scrollToBottom();
    }

    function removeTypingIndicator() {
        document.getElementById('veloce-chat-typing')?.remove();
    }

    async function loadHistory() {
        if (historyLoaded) return;
        historyLoaded = true;
        try {
            const res = await fetch(API_HISTORY, { headers: { 'Accept': 'application/json' } });
            const json = await res.json();
            const msgs = json.data?.messages || [];
            renderWelcomeMessage();
            msgs.forEach(m => appendMessage(m));
        } catch (err) {
            renderWelcomeMessage();
        }
    }

    async function sendMessage(text) {
        const clean = (text || '').trim();
        if (!clean || isSending) return;

        isSending = true;
        sendBtn.disabled = true;
        chatInput.value = '';

        appendMessage({ role: 'user', content: clean });
        appendTypingIndicator();

        try {
            const res = await fetch(API_MESSAGE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ message: clean }),
            });
            const json = await res.json();
            removeTypingIndicator();

            if (res.ok && json.success && json.data) {
                appendMessage({
                    role: 'assistant',
                    content: json.data.reply,
                    products: json.data.products || [],
                    follow_up_questions: json.data.follow_up_questions || [],
                });
            } else {
                appendMessage({
                    role: 'assistant',
                    content: json.message || 'Xin lỗi, mình chưa thể xử lý yêu cầu lúc này. Bạn vui lòng thử lại sau nhé.',
                });
            }
        } catch (err) {
            removeTypingIndicator();
            appendMessage({
                role: 'assistant',
                content: 'Kết nối mạng bị gián đoạn. Bạn vui lòng kiểm tra lại kết nối và thử gửi lại nhé.',
            });
        } finally {
            isSending = false;
            sendBtn.disabled = false;
            chatInput.focus();
        }
    }

    window.veloceChatbotSendQuick = function(text) {
        if (chatWindow.classList.contains('hidden')) {
            chatWindow.classList.remove('hidden');
        }
        sendMessage(text);
    };

    toggleBtn?.addEventListener('click', () => {
        const isHidden = chatWindow.classList.contains('hidden');
        if (isHidden) {
            chatWindow.classList.remove('hidden');
            loadHistory();
            setTimeout(() => chatInput.focus(), 100);
        } else {
            chatWindow.classList.add('hidden');
        }
        if (window.lucide) lucide.createIcons();
    });

    closeBtn?.addEventListener('click', () => {
        chatWindow.classList.add('hidden');
    });

    resetBtn?.addEventListener('click', async () => {
        try {
            await fetch(API_HISTORY, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            });
        } catch (e) {}
        renderWelcomeMessage();
    });

    chatForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        sendMessage(chatInput.value);
    });
})();
</script>
