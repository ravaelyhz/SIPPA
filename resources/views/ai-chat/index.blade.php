<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SapaAI - Asisten Virtual</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Kustomisasi scrollbar agar lebih estetik dan tipis */
        #chat-box::-webkit-scrollbar {
            width: 6px;
        }
        #chat-box::-webkit-scrollbar-track {
            background: rgba(20, 22, 82, 0.3);
        }
        #chat-box::-webkit-scrollbar-thumb {
            background: rgba(245, 158, 11, 0.3);
            border-radius: 10px;
        }
        #chat-box::-webkit-scrollbar-thumb:hover {
            background: rgba(245, 158, 11, 0.5);
        }
    </style>
</head>
<body class="bg-[#0b0c26] h-screen flex flex-col justify-between overflow-hidden antialiased selection:bg-amber-500/30 text-slate-100">

<header class="bg-[#141652]/80 backdrop-blur-md border-b border-gray-700/60 px-4 py-3 sm:px-6 shadow-lg shrink-0 sticky top-0 z-50 rounded-b-3xl">
    <div class="max-w-5xl mx-auto flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ url('/') }}" class="p-2.5 text-gray-400 hover:text-amber-400 hover:bg-white/5 rounded-xl transition-all duration-200 active:scale-95 group" title="Kembali ke Halaman Awal">
                <svg class="w-5 h-5 transform group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            
            <!-- HANYA FOTO LOGO DENGAN SUDUT KOTAK MELENGKUNG (SQUIRCLE) -->
<img src="{{ asset('img/logoAI.png') }}" alt="Logo" class="h-8 w-7 object-cover rounded" />
            <div>
                <h1 class="text-white font-bold text-sm sm:text-base tracking-wide leading-tight"> SapaAI</h1>
                <p class="text-[11px] text-green-400 flex items-center font-medium mt-0.5">
                    <span class="h-2 w-2 bg-green-400 rounded-full inline-block mr-1.5 animate-pulse shadow-[0_0_8px_#4ade80]"></span>
                    Asisten Virtual
                </p>
            </div>
        </div>
        
        <div class="bg-amber-500/10 border border-amber-500/20 text-amber-400 px-3 py-1 rounded-lg text-xs font-semibold tracking-wide hidden sm:block shadow-sm">
            Fokus Layanan
        </div>
    </div>
</header>

    <main id="chat-box" class="flex-1 max-w-5xl w-full mx-auto p-4 sm:p-6 overflow-y-auto space-y-5 bg-[#0f113a]/40 shadow-inner">
        
        <div class="flex items-start space-x-3 fade-in">
            <div class="bg-gradient-to-br from-amber-400 to-amber-500 text-slate-900 text-[11px] font-extrabold px-2.5 py-1.5 rounded-lg shrink-0 shadow-md">
                SapaAI
            </div>
            <div class="bg-[#141652]/70 backdrop-blur-sm p-4 rounded-2xl rounded-tl-none max-w-2xl text-sm leading-relaxed border border-gray-700/50 shadow-md text-gray-100">
                Halo! Saya adalah <span class="text-amber-400 font-semibold">SapaAI</span>. 
                Ada yang bisa saya bantu mengenai informasi penanganan kekerasan, hak anak, atau butuh bantuan panduan pelaporan hari ini?
            </div>
        </div>

        @foreach($chats as $chat)
            <div class="flex items-start space-x-3 justify-end">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-4 rounded-2xl rounded-tr-none max-w-2xl text-sm text-white shadow-md border border-blue-500/30 leading-relaxed">
                    {{ $chat->user_message }}
                </div>
                <div class="bg-blue-600 text-white text-[11px] font-extrabold px-2.5 py-1.5 rounded-lg shrink-0 shadow-md">
                    SAYA
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <div class="bg-gradient-to-br from-amber-400 to-amber-500 text-slate-900 text-[11px] font-extrabold px-2.5 py-1.5 rounded-lg shrink-0 shadow-md">
                    SapaAI
                </div>
                <div class="bg-[#141652]/70 p-4 rounded-2xl rounded-tl-none max-w-2xl text-sm text-gray-200 border border-gray-700/50 shadow-md leading-relaxed">
                    {!! nl2br(e($chat->ai_response)) !!}
                </div>
            </div>
        @endforeach

    </main>

    <footer class="bg-[#141652]/90 backdrop-blur-md border-t border-gray-700/60 p-4 shrink-0 shadow-2xl">
        <div class="max-w-5xl mx-auto">
            <form id="chat-form" class="flex space-x-3 items-center">
                @csrf
                <div class="relative flex-1">
                    <input type="text" id="user-message" autocomplete="off" placeholder="Ketik pertanyaan atau aduan kamu di sini..." 
                        class="w-full bg-[#0b0c26] text-white placeholder-gray-500 rounded-xl border border-gray-600/70 pl-4 pr-4 py-3.5 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-sm transition-all duration-200 shadow-inner">
                </div>
                <button type="submit" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 active:scale-95 text-slate-900 font-bold px-5 sm:px-6 py-3.5 rounded-xl text-sm transition-all duration-150 shadow-lg flex items-center space-x-2 shrink-0 cursor-pointer">
                    <span class="hidden sm:inline tracking-wide">Kirim</span>
                    <svg class="w-4 h-4 transform rotate-45" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                    </svg>
                </button>
            </form>
<p class="text-[11px] text-slate-500 font-medium text-center mt-3 tracking-wide">
    &copy; 2026 <span class="text-cyan-400 font-semibold font-tech">SapaAI</span> • AI dapat membuat kekeliruan. Pastikan untuk memverifikasi kembali informasi krusial Anda.
</p>
        </div>
    </footer>

    <script>
        const chatBox = document.getElementById('chat-box');

        // Auto-scroll ke tumpukan terbawah
        chatBox.scrollTop = chatBox.scrollHeight;

        document.getElementById('chat-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const inputElement = document.getElementById('user-message');
            const message = inputElement.value.trim();
            
            if (!message) return;

            // 1. Render Bubble Chat User
            chatBox.innerHTML += `
                <div class="flex items-start space-x-3 justify-end">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-4 rounded-2xl rounded-tr-none max-w-2xl text-sm text-white shadow-md border border-blue-500/30 leading-relaxed">
                        ${escapeHtml(message)}
                    </div>
                    <div class="bg-blue-600 text-white text-[11px] font-extrabold px-2.5 py-1.5 rounded-lg shrink-0 shadow-md">
                        GUE
                    </div>
                </div>
            `;
            
            inputElement.value = '';
            chatBox.scrollTop = chatBox.scrollHeight;

            // Efek Loading Kustom yang Lebih Cantik
            const typingIndicatorId = 'typing-' + Date.now();
            chatBox.innerHTML += `
                <div id="${typingIndicatorId}" class="flex items-start space-x-3">
                    <div class="bg-gradient-to-br from-amber-400 to-amber-500 text-slate-900 text-[11px] font-extrabold px-2.5 py-1.5 rounded-lg shrink-0 shadow-md">AI</div>
                    <div class="bg-[#141652]/50 text-gray-400 p-4 rounded-2xl rounded-tl-none text-sm border border-gray-700/40 shadow-md flex items-center space-x-1.5">
                        <span class="w-2 h-2 bg-amber-400/80 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                        <span class="w-2 h-2 bg-amber-400/80 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                        <span class="w-2 h-2 bg-amber-400/80 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                    </div>
                </div>
            `;
            chatBox.scrollTop = chatBox.scrollHeight;

            // 2. Kirim via Fetch API
            try {
                const response = await fetch("{{ route('ai.chat.send') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ message: message })
                });

                const data = await response.json();

                // Bersihkan Loading
                const loader = document.getElementById(typingIndicatorId);
                if(loader) loader.remove();

                // Format respon Markdown tebal / baris baru agar rapi
                const cleanAiResponse = parseMarkdown(data.ai_response);

                // 3. Render Jawaban AI
                chatBox.innerHTML += `
                    <div class="flex items-start space-x-3">
                        <div class="bg-gradient-to-br from-amber-400 to-amber-500 text-slate-900 text-[11px] font-extrabold px-2.5 py-1.5 rounded-lg shrink-0 shadow-md">
                            AI
                        </div>
                        <div class="bg-[#141652]/70 p-4 rounded-2xl rounded-tl-none max-w-2xl text-sm text-gray-200 border border-gray-700/50 shadow-md leading-relaxed">
                            ${cleanAiResponse}
                        </div>
                    </div>
                `;
                chatBox.scrollTop = chatBox.scrollHeight;

            } catch (error) {
                console.error("Error:", error);
                const loader = document.getElementById(typingIndicatorId);
                if(loader) loader.remove();
                
                chatBox.innerHTML += `
                    <div class="text-center text-xs text-red-400 my-2 bg-red-950/20 py-2.5 rounded-xl border border-red-900/30 tracking-wide">
                        Koneksi terputus. Mohon periksa kembali jaringan internet Anda.
                    </div>
                `;
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        });

        // Pengaman Teks input dari serangan XSS
        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Parser Sederhana untuk mempercantik Markdown bold bawaan Gemini AI
        function parseMarkdown(text) {
            if(!text) return '';
            let formatted = text
                .replace(/\*\*([^*]+)\*\*/g, '<strong class="text-amber-400 font-bold">$1</strong>') // Bold formatting
                .replace(/^\s*[\-\*]\s+(.+)$/gm, '<li class="ml-4 list-disc">$1</li>') // List bullets
                .replace(/\n/g, '<br>'); // Line breaks
            return formatted;
        }
    </script>
</body>
</html>