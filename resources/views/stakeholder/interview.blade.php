@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-4xl mx-auto">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    <div class="flex items-start gap-3">
                        {{-- Heroicon: CheckCircle --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2l4-4m1 8a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="prose-sm">{!! session('success') !!}</div>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info mb-4">
                    <div class="flex items-start gap-3">
                        {{-- Heroicon: InformationCircle --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                        </svg>
                        <div class="prose-sm">{!! session('info') !!}</div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error mb-4">
                    <div class="flex items-start gap-3">
                        {{-- Heroicon: Exclamation --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.29 3.86l-6.4 11.14A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                        <div class="prose-sm">
                            @foreach($errors->all() as $e)
                                <div>{{ $e }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- JS Notification Container --}}
            <div id="js-notification-container"></div>

            {{-- Card --}}
            <div class="card bg-white border border-blue-100 shadow-sm overflow-hidden">
                <div
                    class="card-body p-4 md:p-6 flex items-center justify-between bg-gradient-to-r from-blue-600 to-blue-500 text-white">
                    <div>
                        <div class="text-sm font-semibold">{{ __('Room Chat') }} - {{ $session->stakeholder->role_label }}</div>
                        <div class="text-xs opacity-90">{{ __('Proyek') }}: {{ $session->project->name ?? '-' }}</div>
                    </div>
                    <div>
                        @if($session->status === 'completed')
                            <span class="badge badge-success">{{ __('Selesai') }}</span>
                        @else
                            <span class="badge badge-outline badge-lg bg-white text-slate-800">{{ __('Berjalan') }}</span>
                        @endif
                    </div>
                </div>

                {{-- Chat body --}}
                <div id="chat-body" data-stakeholder-name="{{ $session->stakeholder->user->name }}" class="p-4 md:p-6 h-96 overflow-y-auto bg-gradient-to-b from-white to-blue-50">
                    @forelse ($messages as $msg)
                    @if ($msg->sender === 'stakeholder')
                        {{-- Stakeholder message (right) --}}
                        <div class="mb-4 flex justify-end">
                            <div class="max-w-[85%]">
                                <div class="flex items-center justify-end gap-1 mb-1">
                                    <span class="text-xs text-slate-500 font-medium">{{ $session->stakeholder->user->name }}</span>
                                    <span class="text-xs text-slate-400">• {{ $msg->created_at->format('H:i') }}</span>
                                </div>
                                <div class="rounded-lg px-4 py-3 bg-blue-600 text-white shadow-sm">
                                    {{-- preserve simple line breaks --}}
                                    <div class="whitespace-pre-wrap break-words text-sm">{{ $msg->content }}</div>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Agent message (left) --}}
                        <div class="mb-4 flex justify-start">
                            <div class="max-w-[85%]">
                                <div class="flex items-center gap-1 mb-1">
                                    <span class="text-xs text-slate-500 font-medium">{{ __('AI Assistant') }}</span>
                                    <span class="text-xs text-slate-400">• {{ $msg->created_at->format('H:i') }}</span>
                                </div>
                                <div class="rounded-lg px-4 py-3 bg-white border border-blue-100 shadow-sm text-slate-800">
                                    <div class="whitespace-pre-wrap break-words text-sm">{{ $msg->content }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                        <p class="text-center text-sm text-slate-500">{{ __('Belum ada percakapan. Mulailah dengan menjawab pertanyaan agen.') }}</p>
                    @endforelse

                    {{-- Typing Indicator (Hidden by default) --}}
                    <div id="typing-indicator" class="mb-4 flex justify-start hidden">
                        <div class="max-w-[85%]">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="badge badge-primary">{{ __('Agen') }}</span>
                                <span class="text-xs text-base-content/60 animate-pulse">{{ __('sedang mengetik...') }}</span>
                            </div>
                            <div class="rounded-lg px-4 py-3 bg-base-100 border border-base-300 shadow-sm text-base-content w-fit">
                                <span class="loading loading-ball loading-xs"></span> 
                                <span class="loading loading-ball loading-sm"></span> 
                                <span class="loading loading-ball loading-md"></span> 
                                <span class="loading loading-ball loading-lg"></span> 
                                <span class="loading loading-ball loading-xl"></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer: composer --}}
                <div class="p-4 md:p-6 bg-white border-t border-blue-100">
                    @if($canInteract)
                                <form id="interview-form" method="POST" action="{{ route('interview.message', $session->id, false) }}">
                                    @csrf
                                    <label for="content" class="sr-only">{{ __('Pesan') }}</label>
                                    <textarea id="content" name="content" rows="3"
                                        class="textarea textarea-bordered w-full focus:ring-2 focus:ring-blue-300" placeholder="{{ $awaitingConfirm
                        ? __('Silakan tuliskan apakah ringkasan tadi sudah menggambarkan kebutuhan Anda, atau tambahkan hal yang dirasa kurang.')
                        : __('Ketik pertanyaan, klarifikasi, atau jawaban Anda di sini...') }}"></textarea>

                                    <div class="mt-3 flex items-center justify-between gap-4">
                                        <div class="text-sm text-slate-500">
                                            @if($awaitingConfirm)
                                                {{ __('Menunggu konfirmasi ringkasan...') }}
                                            @else
                                                {{ __('Kirim pesan untuk melanjutkan sesi.') }}
                                            @endif
                                        </div>

                                        <button type="submit" class="btn btn-primary gap-2 flex items-center">
                                            {{-- Heroicon: PaperAirplane --}}
                                            <svg aria-hidden="true" class="w-4 h-4 -rotate-45" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 19l9-7-9-7-2 3-7 1 7 3 2 7z" />
                                            </svg>
                                            <span>{{ $awaitingConfirm ? __('Kirim Konfirmasi') : __('Kirim Pesan') }}</span>
                                        </button>
                                    </div>
                                </form>
                    @else
                        <p class="text-sm text-slate-500">{{ __('Sesi ini sudah tidak dapat menerima pesan baru.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </main>

    {{-- AJAX Chat Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const i18nSending = @json(__('Mengirim...'));
            const i18nSystemBusyRetry = @json(__('Maaf sistem sedang sibuk, kirimkan ulang pesan.'));
            const i18nAiAssistant = @json(__('AI Assistant'));
            const chatBody = document.getElementById('chat-body');
            const stakeholderName = (chatBody && chatBody.dataset && chatBody.dataset.stakeholderName) ? chatBody.dataset.stakeholderName : '';
            const form = document.getElementById('interview-form');
            const indicator = document.getElementById('typing-indicator');
            const contentInput = document.getElementById('content');
            let typingHideTimer = null;

            function scheduleHideTyping(delayMs) {
                if (typingHideTimer) {
                    clearTimeout(typingHideTimer);
                    typingHideTimer = null;
                }
                typingHideTimer = setTimeout(() => {
                    indicator.classList.add('hidden');
                }, delayMs);
            }

            // Allow sending with Enter key
            contentInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    // Dispatch submit event
                    const submitEvent = new Event('submit', {
                        bubbles: true,
                        cancelable: true
                    });
                    form.dispatchEvent(submitEvent);
                }
            });

            // Helper to scroll to bottom
            function scrollToBottom() {
                if (chatBody) {
                    chatBody.scrollTop = chatBody.scrollHeight;
                }
            }

            // Initial scroll
            scrollToBottom();

            function pollForNewMessages(pollUrl, afterId, btn, originalBtnContent) {
                const maxAttempts = 30;
                let attempt = 0;
                let delayMs = 1500;

                const pollOnce = () => {
                    attempt++;

                    fetch(`${pollUrl}?after_id=${encodeURIComponent(afterId)}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(async response => {
                        const contentType = (response.headers.get('content-type') || '').toLowerCase();
                        const isJson = contentType.includes('application/json') || contentType.includes('+json');

                        if (!isJson) {
                            const text = await response.text();
                            const trimmed = (text || '').trim();
                            if (trimmed.startsWith('<')) {
                                const err = new Error('Server mengembalikan HTML (bukan JSON).');
                                err.status = response.status;
                                throw err;
                            }
                            try {
                                return JSON.parse(trimmed);
                            } catch (e) {
                                const err = new Error('Response server bukan JSON yang valid.');
                                err.status = response.status;
                                throw err;
                            }
                        }

                        const data = await response.json();
                        if (!response.ok) {
                            throw data || { error: 'Terjadi kesalahan pada server.' };
                        }
                        return data;
                    })
                    .then(data => {
                        const messages = (data && data.messages) ? data.messages : [];
                        if (messages.length > 0) {
                            scheduleHideTyping(0);
                            messages.forEach(msg => {
                                appendAgentMessage(msg.content);
                            });
                            scrollToBottom();

                            if (data.notification) {
                                showNotification(data.notification.type, data.notification.message);
                            }

                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = originalBtnContent;
                            }

                            return;
                        }

                        if (attempt >= maxAttempts) {
                            throw new Error('Jawaban agen masih diproses. Silakan coba lagi sebentar.');
                        }

                        delayMs = Math.min(delayMs + 500, 5000);
                        setTimeout(pollOnce, delayMs);
                    })
                    .catch(error => {
                        console.error('Poll error:', error);
                        scheduleHideTyping(0);

                        let msg = i18nSystemBusyRetry;
                        if (error && error.error) {
                            msg = error.error;
                        } else if (error && error.status === 401) {
                            msg = 'Sesi Anda telah berakhir. Silakan login ulang.';
                        } else if (error && error.status === 419) {
                            msg = 'Sesi Anda telah berakhir. Silakan muat ulang halaman lalu kirim ulang pesan.';
                        } else if (error && error.message && error.message !== 'Failed to fetch' && error.message !== 'Server Error') {
                            msg = error.message;
                        }

                        showNotification('error', msg);

                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = originalBtnContent;
                        }
                    });
                };

                pollOnce();
            }

            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const message = contentInput.value.trim();
                    if (!message) return;

                    // 1. Append User Message immediately
                    appendUserMessage(message);

                    // 2. Reset input & Show loading
                    contentInput.value = '';
                    indicator.classList.remove('hidden');
                    scrollToBottom();

                    // Disable submit button
                    const btn = form.querySelector('button[type="submit"]');
                    const originalBtnContent = btn ? btn.innerHTML : '';
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<span class="loading loading-spinner loading-xs"></span> ' + i18nSending;
                    }

                    const requestHeaders = {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    };
                    const requestBody = JSON.stringify({ content: message });

                    const postJson = (url, allowRetryRedirect = true) => fetch(url, {
                        method: 'POST',
                        headers: requestHeaders,
                        body: requestBody
                    }).then(async response => {
                        const contentType = (response.headers.get('content-type') || '').toLowerCase();
                        const isJson = contentType.includes('application/json') || contentType.includes('+json');

                        if (response.redirected && response.url && !isJson) {
                            const targetUrl = response.url;
                            const lowerUrl = targetUrl.toLowerCase();
                            if (lowerUrl.includes('/login')) {
                                window.location.href = targetUrl;
                                return null;
                            }

                            if (allowRetryRedirect) {
                                try {
                                    const originPath = new URL(url, window.location.href).pathname;
                                    const targetPath = new URL(targetUrl, window.location.href).pathname;
                                    if (originPath === targetPath) {
                                        return postJson(targetUrl, false);
                                    }
                                } catch (e) {}
                            }

                            const err = new Error('Request diarahkan ulang oleh server. Silakan muat ulang halaman lalu coba lagi.');
                            err.status = response.status;
                            err.url = targetUrl;
                            throw err;
                        }

                        let data = null;
                        if (isJson) {
                            data = await response.json();
                        } else {
                            const text = await response.text();
                            const trimmed = (text || '').trim();
                            if (trimmed.startsWith('<')) {
                                const err = new Error('Server mengembalikan HTML (bukan JSON). Kemungkinan sesi habis / redirect / error server.');
                                err.status = response.status;
                                err.url = response.url;
                                throw err;
                            }
                            try {
                                data = JSON.parse(trimmed);
                            } catch (e) {
                                const err = new Error('Response server bukan JSON yang valid.');
                                err.status = response.status;
                                err.url = response.url;
                                throw err;
                            }
                        }

                        if (!response.ok) {
                            throw data || { error: 'Terjadi kesalahan pada server.' };
                        }

                        return data;
                    });

                    postJson(form.action)
                    .then(data => {
                        if (!data) return;
                        if (data.redirect) {
                            // If controller says redirect (e.g. session completed), do it
                            window.location.href = data.redirect;
                        } else if (data.processing && data.poll_url) {
                            pollForNewMessages(data.poll_url, data.after_id || 0, btn, originalBtnContent);
                        } else {
                            scheduleHideTyping(0);
                            // Handle messages
                            if (data.messages) {
                                // Append new agent messages
                                data.messages.forEach(msg => {
                                    appendAgentMessage(msg.content);
                                });
                                scrollToBottom();
                            }

                            // Handle notification
                            if (data.notification) {
                                showNotification(data.notification.type, data.notification.message);
                            }
                            
                            // Re-enable button
                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = originalBtnContent;
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        scheduleHideTyping(0);
                        
                        // Default friendly message as requested by user
                        let msg = i18nSystemBusyRetry;
                        
                        // Use specific server error if available and safe to show
                        if (error.error) {
                            msg = error.error;
                        } else if (error.status === 401) {
                            msg = 'Sesi Anda telah berakhir. Silakan login ulang.';
                        } else if (error.status === 419) {
                            msg = 'Sesi Anda telah berakhir. Silakan muat ulang halaman lalu kirim ulang pesan.';
                        } else if (error.message && error.message !== 'Failed to fetch' && error.message !== 'Server Error') {
                             msg = error.message;
                        }

                        // Always show notification and allow retry (no reload)
                        showNotification('error', msg);
                        
                        // Re-enable button
                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = originalBtnContent;
                        }
                    });
                });
            }

            function showNotification(type, message) {
                const container = document.getElementById('js-notification-container');
                if (!container) return;

                // Map type to DaisyUI alert class & icon
                let alertClass = 'alert-info';
                let iconPath = 'M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z'; // Info

                if (type === 'success') {
                    alertClass = 'alert-success';
                    iconPath = 'M9 12l2 2l4-4m1 8a9 9 0 11-18 0 9 9 0 0118 0z';
                } else if (type === 'error') {
                    alertClass = 'alert-error';
                    iconPath = 'M10.29 3.86l-6.4 11.14A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z';
                }

                const html = `
                    <div class="alert ${alertClass} mb-4 shadow-lg transition-all duration-300 ease-in-out transform">
                        <div class="flex items-start gap-3 w-full">
                            <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${iconPath}" />
                            </svg>
                            <div class="prose-sm flex-1">${escapeHtml(message)}</div>
                            <button class="btn btn-sm btn-ghost btn-circle -mt-1 -mr-2" onclick="this.closest('.alert').remove()">✕</button>
                        </div>
                    </div>
                `;

                container.innerHTML = html;
                container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }

            function appendUserMessage(text) {
                const now = new Date();
                const timeString = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');

                const div = document.createElement('div');
                div.className = 'mb-4 flex justify-end';
                div.innerHTML = `
                    <div class="max-w-[85%]">
                        <div class="flex items-center justify-end gap-1 mb-1">
                            <span class="text-xs text-slate-500 font-medium">${escapeHtml(stakeholderName)}</span>
                            <span class="text-xs text-slate-400">• ${timeString}</span>
                        </div>
                        <div class="rounded-lg px-4 py-3 bg-blue-600 text-white shadow-sm">
                            <div class="whitespace-pre-wrap break-words text-sm">${escapeHtml(text)}</div>
                        </div>
                    </div>
                `;
                // Insert before indicator
                chatBody.insertBefore(div, indicator);
            }

            function appendAgentMessage(text) {
                const now = new Date();
                const timeString = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');

                const div = document.createElement('div');
                div.className = 'mb-4 flex justify-start';
                div.innerHTML = `
                    <div class="max-w-[85%]">
                        <div class="flex items-center gap-1 mb-1">
                            <span class="text-xs text-slate-500 font-medium">${escapeHtml(i18nAiAssistant)}</span>
                            <span class="text-xs text-slate-400">• ${timeString}</span>
                        </div>
                        <div class="rounded-lg px-4 py-3 bg-white border border-blue-100 shadow-sm text-slate-800">
                            <div class="whitespace-pre-wrap break-words text-sm">${escapeHtml(text)}</div>
                        </div>
                    </div>
                `;
                chatBody.insertBefore(div, indicator);
            }

            function escapeHtml(text) {
                if (!text) return '';
                const map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };
                return text.replace(/[&<>"']/g, function(m) { return map[m]; });
            }
        });
    </script>
@endsection
