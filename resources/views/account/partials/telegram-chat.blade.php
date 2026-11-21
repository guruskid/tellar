@php($isSupportStaff = Auth::check() && in_array((int) Auth::user()->role, [2, 7], true))
    <div id="telegram-support" class="position-fixed" style="right:60px;bottom:20px;z-index:1080;font-family:Arial,sans-serif">
        <button id="telegram-chat-toggle" type="button" class="btn btn-primary shadow rounded-pill px-3" aria-expanded="false" aria-controls="telegram-chat-panel" title="Open support chat">
            <i class="fas fa-comments me-2" aria-hidden="true"></i><span>Support</span>
        </button>
        <section id="telegram-chat-panel" class="card shadow mt-2" hidden style="width:min(380px,calc(100vw - 32px));height:min(520px,calc(100vh - 100px))">
            <header class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $isSupportStaff ? 'Support inbox' : 'Tellar Support' }}</strong>
                    <small class="d-block text-muted">{{ $isSupportStaff ? 'Customer conversations' : 'Private conversation with our team' }}</small>
                </div>
                <button id="telegram-chat-close" class="btn btn-sm btn-outline-secondary" type="button" aria-label="Close chat">×</button>
            </header>
            <div class="d-flex flex-column flex-grow-1 overflow-hidden">
                @if ($isSupportStaff)
                    <div id="telegram-chat-list" class="border-bottom overflow-auto p-2" style="max-height:150px" aria-label="Conversation list"></div>
                    <div id="telegram-chat-thread-title" class="px-3 pt-2 small text-muted">Select a conversation</div>
                @else
                    <p class="px-3 pt-3 mb-0 small text-muted">Send us a message here. Only you and our support team can see this conversation.</p>
                @endif
                <div id="telegram-chat-thread" class="flex-grow-1 overflow-auto p-3" aria-live="polite"></div>
                <div id="telegram-chat-typing" class="small text-muted px-3" aria-live="polite"></div>
                <div id="telegram-chat-error" class="text-danger small px-3" role="alert"></div>
                <form id="telegram-chat-reply" class="p-2">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="input-group">
                        <input id="telegram-chat-message" name="message" class="form-control" maxlength="4000"
                            placeholder="{{ $isSupportStaff ? 'Write a reply…' : 'Write your message…' }}" aria-label="Chat message"
                            @if ($isSupportStaff) disabled @endif>
                        <button class="btn btn-primary" type="submit" @if ($isSupportStaff) disabled @endif>Send</button>
                    </div>
                    @unless ($isSupportStaff)
                        <input id="telegram-chat-attachment" name="attachment" type="file" class="form-control form-control-sm mt-2"
                            accept="image/*,.pdf,.doc,.docx,.txt,.csv,.zip" aria-label="Attach a file">
                        <small class="text-muted">Optional attachment, up to 5 MB.</small>
                    @endunless
                </form>
            </div>
        </section>
    </div>
    <script>
        (() => {
            const isStaff = @json($isSupportStaff);
            const toggle = document.getElementById('telegram-chat-toggle');
            const close = document.getElementById('telegram-chat-close');
            const panel = document.getElementById('telegram-chat-panel');
            const list = document.getElementById('telegram-chat-list');
            const thread = document.getElementById('telegram-chat-thread');
            const title = document.getElementById('telegram-chat-thread-title');
            const error = document.getElementById('telegram-chat-error');
            const form = document.getElementById('telegram-chat-reply');
            const input = document.getElementById('telegram-chat-message');
            const attachment = document.getElementById('telegram-chat-attachment');
            const typing = document.getElementById('telegram-chat-typing');
            const send = form.querySelector('button[type="submit"]');
            const conversationsUrl = @json(route('telegram-chat.conversations'));
            const messagesUrl = @json(route('telegram-chat.messages', ['id' => '__ID__']));
            const replyUrl = @json(route('telegram-chat.reply', ['id' => '__ID__']));
            const customerUrl = @json(route('telegram-chat.customer.messages'));
            const customerSendUrl = @json(route('telegram-chat.customer.send'));
            const customerTypingUrl = @json(route('telegram-chat.customer.typing'));
            const typingUrl = @json(route('telegram-chat.typing.status', ['id' => '__ID__']));
            let selectedId = null;
            let busy = false;
            let typingSentAt = 0;

            async function request(url, options = {}) {
                const isFormData = options.body instanceof FormData;
                const response = await fetch(url, {
                    ...options,
                    headers: {
                        'Accept': 'application/json',
                        ...(!isFormData && options.body ? {'Content-Type': 'application/json'} : {}),
                        ...(options.headers || {})
                    }
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(result.message || 'Chat request failed.');
                return result;
            }

            function showError(message = '') {
                error.textContent = message;
            }

            function renderMessages(messages) {
                thread.replaceChildren();
                if (!messages.length && !isStaff) {
                    const empty = document.createElement('p');
                    empty.className = 'text-muted small text-center my-3';
                    empty.textContent = 'Start a conversation and our support team will reply here.';
                    thread.appendChild(empty);
                    return;
                }

                messages.forEach((message) => {
                    const bubble = document.createElement('div');
                    bubble.className = 'rounded p-2 mb-2 ' + (message.direction === 'staff' ? 'bg-primary text-white ms-4' : 'bg-light me-4');
                    const body = document.createElement('div');
                    body.textContent = message.body;
                    const date = document.createElement('small');
                    date.className = 'd-block opacity-75 mt-1';
                    date.textContent = message.created_at ? new Date(message.created_at).toLocaleString() : '';
                    bubble.append(body, date);
                    if (message.attachment_url) {
                        const link = document.createElement('a');
                        link.href = message.attachment_url;
                        link.target = '_blank';
                        link.rel = 'noopener';
                        link.className = 'd-block small mt-1';
                        link.textContent = 'View attachment';
                        bubble.insertBefore(link, date);
                    }
                    thread.appendChild(bubble);
                });
                thread.scrollTop = thread.scrollHeight;
            }

            async function loadConversations() {
                const conversations = await request(conversationsUrl);
                list.replaceChildren();
                if (!conversations.length) {
                    list.textContent = 'No conversations yet. New messages will appear here.';
                    return;
                }
                conversations.forEach((conversation) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'btn btn-sm w-100 text-start mb-1 ' + (String(selectedId) === String(conversation.id) ? 'btn-primary' : 'btn-outline-secondary');
                    button.textContent = conversation.username + (conversation.last_message ? ' — ' + conversation.last_message : '');
                    button.addEventListener('click', () => loadStaffMessages(conversation.id));
                    list.appendChild(button);
                });
            }

            async function loadStaffMessages(id) {
                selectedId = id;
                showError();
                const result = await request(messagesUrl.replace('__ID__', encodeURIComponent(id)));
                title.textContent = result.conversation.username;
                renderMessages(result.messages);
                input.disabled = false;
                send.disabled = false;
                await loadConversations();
            }

            async function checkTyping() {
                if (!isStaff || selectedId === null) {
                    typing.textContent = '';
                    return;
                }

                try {
                    const result = await request(typingUrl.replace('__ID__', encodeURIComponent(selectedId)));
                    typing.textContent = result.typing ? 'Customer is typing…' : '';
                } catch (exception) {
                    typing.textContent = '';
                }
            }

            async function refresh() {
                if (busy) return;
                busy = true;
                try {
                    if (isStaff) {
                        await loadConversations();
                        if (selectedId !== null) {
                            const result = await request(messagesUrl.replace('__ID__', encodeURIComponent(selectedId)));
                            renderMessages(result.messages);
                        }
                        await checkTyping();
                    } else {
                        const result = await request(customerUrl);
                        renderMessages(result.messages);
                    }
                    showError();
                } catch (exception) {
                    showError(exception.message);
                } finally {
                    busy = false;
                }
            }

            toggle.addEventListener('click', async () => {
                panel.hidden = !panel.hidden;
                toggle.setAttribute('aria-expanded', String(!panel.hidden));
                toggle.hidden = !panel.hidden;
                if (!panel.hidden) await refresh();
            });
            close.addEventListener('click', () => {
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
                toggle.hidden = false;
            });
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const message = input.value.trim();
                const file = (!isStaff && attachment && attachment.files.length) ? attachment.files[0] : null;
                if ((!message && !file) || (isStaff && selectedId === null)) return;
                send.disabled = true;
                showError();
                try {
                    const url = isStaff ? replyUrl.replace('__ID__', encodeURIComponent(selectedId)) : customerSendUrl;
                    const headers = {'X-CSRF-TOKEN': form.elements._token.value};
                    let body;
                    if (file) {
                        body = new FormData();
                        if (message) body.append('message', message);
                        body.append('attachment', file);
                    } else {
                        body = JSON.stringify({message});
                    }
                    await request(url, {method: 'POST', headers, body});
                    input.value = '';
                    if (attachment) attachment.value = '';
                    typing.textContent = '';
                    if (isStaff) {
                        await loadStaffMessages(selectedId);
                    } else {
                        await refresh();
                    }
                } catch (exception) {
                    showError(exception.message);
                } finally {
                    send.disabled = false;
                }
            });

            if (!isStaff && input) {
                input.addEventListener('input', () => {
                    if (!input.value.trim() || Date.now() - typingSentAt < 3000) return;
                    typingSentAt = Date.now();
                    request(customerTypingUrl, {
                        method: 'POST',
                        headers: {'X-CSRF-TOKEN': form.elements._token.value}
                    }).catch(() => {});
                });
            }

            window.setInterval(() => {
                if (!panel.hidden) refresh();
            }, 10000);
        })();
    </script>
