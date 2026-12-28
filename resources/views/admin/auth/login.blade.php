<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - WartOn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes fadeUpIn {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes toastSlideIn {
            0% { opacity: 0; transform: translateX(48px) scale(0.96); }
            65% { opacity: 1; transform: translateX(-4px) scale(1.01); }
            100% { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes toastSlideOut {
            from { opacity: 1; transform: translateX(0) scale(1); }
            to { opacity: 0; transform: translateX(52px) scale(0.95); }
        }
        @keyframes toastProgress {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }
        @keyframes drawCheck {
            from { stroke-dashoffset: 30; }
            to { stroke-dashoffset: 0; }
        }
        .anim-fade-up { animation: fadeUpIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-fade-up-delay { animation: fadeUpIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both; }
        .toast-enter { animation: toastSlideIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .toast-exit { animation: toastSlideOut 0.3s ease-in forwards; }
        .toast-bar { transform-origin: left center; animation: toastProgress 4.5s linear forwards; }
        .toast-card:hover .toast-bar { animation-play-state: paused; }
        .check-path { stroke-dasharray: 30; stroke-dashoffset: 30; animation: drawCheck 0.45s ease-out 0.18s forwards; }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans antialiased bg-[#FAF3EB] text-[#4A2E2A] overflow-x-hidden">

    {{-- Toast Notifikasi --}}
    <div id="warton-toast-container" class="fixed top-5 right-5 z-[100] flex flex-col gap-3 w-[calc(100%-2.5rem)] max-w-sm pointer-events-none"></div>

    {{-- Area Utama --}}
    <main class="relative flex-1 flex items-center overflow-hidden">
        {{-- Foto Latar --}}
        @if(file_exists(public_path('images/admin/login-bg.jpg')))
            <img src="{{ asset('images/admin/login-bg.jpg') }}"
                 alt="Sajian Warung Nasi Yuniko"
                 class="absolute inset-0 w-full h-full object-cover object-left-bottom">
        @endif

        {{-- Lapisan Gradasi Krem Lembut agar Teks Kiri & Kartu Kanan Menonjol --}}
        <div class="absolute inset-0 bg-gradient-to-b from-[#FAF4EC]/95 via-[#FAF4EC]/45 to-transparent lg:bg-[linear-gradient(125deg,rgba(250,244,236,0.96)_0%,rgba(250,244,236,0.82)_34%,rgba(250,244,236,0.18)_62%,rgba(250,244,236,0.68)_100%)]"></div>

        {{-- Ornamen Daun Sudut Kiri Atas --}}
        <svg class="pointer-events-none absolute -top-6 -left-6 w-52 h-52 text-[#C89B7B]/20" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
            <path d="M18 170C35 120 75 72 135 28C110 75 88 125 48 168C38 178 24 179 18 170Z"/>
            <path d="M55 112C50 75 68 42 102 22C102 58 86 92 55 112Z" opacity="0.65"/>
            <path d="M98 78C118 50 148 34 182 32C162 62 132 82 98 78Z" opacity="0.55"/>
            <path d="M22 102C8 74 12 42 32 16C50 44 46 76 22 102Z" opacity="0.5"/>
        </svg>

        <div class="relative z-10 w-full max-w-6xl mx-auto px-6 sm:px-10 py-10 lg:py-14 flex flex-col lg:flex-row items-center lg:items-start justify-between gap-10">

            {{-- Blok Brand Kiri --}}
            <div class="anim-fade-up w-full lg:w-1/2 lg:pt-8 text-center lg:text-left">
                <h1 class="text-5xl sm:text-6xl font-extrabold tracking-tight text-[#8D4B55] drop-shadow-[0_1px_1px_rgba(255,255,255,0.8)]">
                    WartOn
                </h1>
                <p class="mt-2 text-2xl sm:text-[28px] italic font-medium text-[#5B3732]">
                    Warung Nasi Yuniko
                </p>
                <p class="mt-2 text-base sm:text-lg font-medium text-[#6B4B45]">
                    Rasa Lezat, Harga Bersahabat
                </p>
                <div class="mt-3 mx-auto lg:mx-0 h-[3px] w-24 rounded-full bg-[#8D4B55]"></div>
            </div>

            {{-- Kartu Login Kanan --}}
            <section class="anim-fade-up-delay relative w-full max-w-[430px] overflow-hidden rounded-[24px] bg-[#FFFCFA]/95 backdrop-blur-md border border-[#EDE0D4] shadow-[0_24px_60px_-20px_rgba(91,55,50,0.28)] p-7 sm:p-10">
                {{-- Ornamen Daun Tipis dalam Kartu --}}
                <svg class="pointer-events-none absolute -top-4 -right-6 w-32 h-32 text-[#C89B7B]/15 rotate-12" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
                    <path d="M18 170C35 120 75 72 135 28C110 75 88 125 48 168C38 178 24 179 18 170Z"/>
                    <path d="M55 112C50 75 68 42 102 22C102 58 86 92 55 112Z" opacity="0.7"/>
                </svg>
                <svg class="pointer-events-none absolute -bottom-8 -right-6 w-36 h-36 text-[#C89B7B]/15 -rotate-45" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
                    <path d="M18 170C35 120 75 72 135 28C110 75 88 125 48 168C38 178 24 179 18 170Z"/>
                    <path d="M98 78C118 50 148 34 182 32C162 62 132 82 98 78Z" opacity="0.6"/>
                </svg>

                <div class="relative z-10">
                    {{-- Ikon Warung --}}
                    <div class="flex justify-center mb-3">
                        <div class="w-16 h-16 rounded-2xl bg-[#F9EFE6] border border-[#EADBCC] flex items-center justify-center text-[#8D4B55] shadow-sm">
                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-5h15L21 9M3 9a2.5 2.5 0 005 0 2.5 2.5 0 005 0 2.5 2.5 0 005 0 2.5 2.5 0 003 0M5 11.5V20h14v-8.5M9.5 20v-5h5v5"/>
                            </svg>
                        </div>
                    </div>

                    <h2 class="text-center text-3xl font-extrabold text-[#8D4B55]">Admin Login</h2>
                    <p class="mt-2 text-center text-sm text-[#6B504A] leading-relaxed">
                        Masuk ke panel admin untuk mengelola informasi Warung Nasi Yuniko.
                    </p>

                    <form id="login-form" method="POST" action="{{ route('admin.login.post') }}" class="mt-7 space-y-4">
                        @csrf

                        <div>
                            <label for="username" class="sr-only">Email atau Username</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6E4D47]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </span>
                                <input
                                    id="username"
                                    type="text"
                                    name="username"
                                    value="{{ old('username') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Email atau Username"
                                    class="w-full rounded-xl border border-[#E5D7C9] bg-white pl-12 pr-4 py-3 text-sm text-[#3E2723] placeholder:text-[#9C8781] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="password" class="sr-only">Password</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6E4D47]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Password"
                                    class="w-full rounded-xl border border-[#E5D7C9] bg-white pl-12 pr-12 py-3 text-sm text-[#3E2723] placeholder:text-[#9C8781] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                                >
                                <button
                                    type="button"
                                    id="toggle-password"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#7B6059] hover:text-[#8D4B55] transition"
                                >
                                    <svg id="eye-off-icon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                    <svg id="eye-on-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button
                            id="login-submit-btn"
                            type="submit"
                            class="w-full rounded-xl bg-[#8D4B55] hover:bg-[#763C45] active:scale-[0.985] px-5 py-3 text-sm font-bold text-white shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)] transition flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <span>Masuk</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>

                    {{-- Pembatas "atau" --}}
                    <div class="my-6 flex items-center gap-3 text-xs font-medium text-[#9C8781]">
                        <div class="h-px flex-1 bg-[#EADBCC]"></div>
                        <span>atau</span>
                        <div class="h-px flex-1 bg-[#EADBCC]"></div>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-[#5B3732] hover:text-[#8D4B55] transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z"/>
                            </svg>
                            <span>Kembali ke Website</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    {{-- Footer Cokelat Tua --}}
    <footer class="bg-[#5B3732] text-[#F5EBE0] py-4 px-6 text-center text-xs sm:text-sm font-medium">
        &copy; {{ date('Y') }} WartOn. All rights reserved.
    </footer>

    <script>
        // Toggle Password
        const toggleBtn = document.getElementById('toggle-password');
        const pwdInput = document.getElementById('password');
        const eyeOff = document.getElementById('eye-off-icon');
        const eyeOn = document.getElementById('eye-on-icon');

        toggleBtn?.addEventListener('click', () => {
            const show = pwdInput.type === 'password';
            pwdInput.type = show ? 'text' : 'password';
            eyeOff?.classList.toggle('hidden', show);
            eyeOn?.classList.toggle('hidden', !show);
        });

        // Toast Notification Helper
        function showWartonToast(type, message) {
            const container = document.getElementById('warton-toast-container');
            if (!container || !message) return;

            const isSuccess = type === 'success';
            const borderColor = isSuccess ? 'border-emerald-200' : 'border-red-200';
            const iconBg = isSuccess ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600';
            const barColor = isSuccess ? 'bg-emerald-500' : 'bg-red-500';
            const title = isSuccess ? 'Berhasil' : 'Login Gagal';
            const icon = isSuccess
                ? `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path class="check-path" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`
                : `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A2 2 0 004.5 20h15a2 2 0 001.71-3.14l-7.5-13a2 2 0 00-3.42 0z"/></svg>`;

            const toast = document.createElement('div');
            toast.className = `toast-card toast-enter pointer-events-auto relative overflow-hidden rounded-2xl bg-white border ${borderColor} shadow-[0_14px_35px_-12px_rgba(91,55,50,0.28)] px-4 py-3.5 flex items-start gap-3`;
            toast.innerHTML = `
                <div class="shrink-0 w-9 h-9 rounded-xl ${iconBg} flex items-center justify-center mt-0.5">${icon}</div>
                <div class="flex-1 min-w-0 pr-5">
                    <p class="text-sm font-bold text-[#4A2E2A]">${title}</p>
                    <p class="text-xs text-[#6B504A] mt-0.5 leading-relaxed">${message.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>
                </div>
                <button type="button" aria-label="Tutup notifikasi" class="absolute top-2.5 right-2.5 p-1 rounded-lg text-[#9C8279] hover:text-[#4A2E2A] hover:bg-[#FAF3EB] transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <div class="toast-bar absolute bottom-0 left-0 right-0 h-[3px] ${barColor}"></div>
            `;

            const closeToast = () => {
                toast.classList.remove('toast-enter');
                toast.classList.add('toast-exit');
                setTimeout(() => toast.remove(), 300);
            };

            toast.querySelector('button')?.addEventListener('click', closeToast);
            container.appendChild(toast);

            let timer = setTimeout(closeToast, 4500);
            toast.addEventListener('mouseenter', () => clearTimeout(timer));
            toast.addEventListener('mouseleave', () => { timer = setTimeout(closeToast, 2200); });
        }

        // Loading state saat submit login
        const loginForm = document.getElementById('login-form');
        const loginBtn = document.getElementById('login-submit-btn');
        loginForm?.addEventListener('submit', () => {
            if (!loginBtn) return;
            loginBtn.disabled = true;
            loginBtn.classList.add('opacity-85', 'cursor-wait');
            loginBtn.innerHTML = `<svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg><span>Memproses...</span>`;
        });

        @if(session('success'))
            showWartonToast('success', @json(session('success')));
        @endif

        @if($errors->any())
            showWartonToast('error', @json($errors->first()));
        @endif
    </script>
</body>
</html>