<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - WartOn')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes fadeUpIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes modalBackdropIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes modalCardIn {
            0% { opacity: 0; transform: scale(0.86) translateY(18px); }
            70% { opacity: 1; transform: scale(1.02) translateY(-2px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes modalCardOut {
            from { opacity: 1; transform: scale(1) translateY(0); }
            to { opacity: 0; transform: scale(0.92) translateY(10px); }
        }
        @keyframes iconPulseRing {
            0% { transform: scale(0.92); opacity: 0.65; }
            70% { transform: scale(1.28); opacity: 0; }
            100% { transform: scale(1.28); opacity: 0; }
        }
        @keyframes iconWiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-10deg); }
            55% { transform: rotate(8deg); }
            80% { transform: rotate(-4deg); }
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
        @keyframes dropdownIn {
            from { opacity: 0; transform: translateY(-6px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .anim-fade-up { animation: fadeUpIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-fade-up-1 { animation: fadeUpIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both; }
        .anim-fade-up-2 { animation: fadeUpIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both; }
        .anim-fade-up-3 { animation: fadeUpIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both; }
        .modal-backdrop-enter { animation: modalBackdropIn 0.22s ease-out forwards; }
        .modal-card-enter { animation: modalCardIn 0.34s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .modal-card-exit { animation: modalCardOut 0.2s ease-in forwards; }
        .pulse-ring { animation: iconPulseRing 1.6s ease-out infinite; }
        .icon-wiggle { animation: iconWiggle 0.55s ease-in-out 0.12s 1; }
        .toast-enter { animation: toastSlideIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .toast-exit { animation: toastSlideOut 0.28s ease-in forwards; }
        .toast-bar { transform-origin: left center; animation: toastProgress 4.5s linear forwards; }
        .toast-card:hover .toast-bar { animation-play-state: paused; }
        .check-path { stroke-dasharray: 30; stroke-dashoffset: 30; animation: drawCheck 0.45s ease-out 0.15s forwards; }
        .dropdown-enter { animation: dropdownIn 0.18s ease-out forwards; }
    </style>
</head>
<body class="bg-[#FFFDFA] text-[#4A2E2A] font-sans antialiased">

{{-- Toast Notifikasi Global --}}
<div id="warton-toast-container" class="fixed top-5 right-5 z-[120] flex flex-col gap-3 w-[calc(100%-2.5rem)] max-w-sm pointer-events-none"></div>

{{-- Modal Konfirmasi Global (Logout, Tambah, Edit, Hapus) --}}
<div id="warton-confirm-modal" class="fixed inset-0 z-[110] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
    <div id="confirm-modal-backdrop" class="absolute inset-0 bg-[#3B211E]/45 backdrop-blur-[2px]"></div>

    <div id="confirm-modal-card" class="relative z-10 w-full max-w-[400px] overflow-hidden rounded-[24px] bg-[#FFFCFA] border border-[#EADBCC] shadow-[0_24px_65px_-16px_rgba(59,33,30,0.45)] p-7 text-center">
        {{-- Ornamen Daun Tipis --}}
        <svg class="pointer-events-none absolute -top-5 -right-5 w-28 h-28 text-[#C89B7B]/15 rotate-12" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
            <path d="M18 170C35 120 75 72 135 28C110 75 88 125 48 168C38 178 24 179 18 170Z"/>
            <path d="M55 112C50 75 68 42 102 22C102 58 86 92 55 112Z" opacity="0.65"/>
        </svg>

        <div class="relative mx-auto w-16 h-16 flex items-center justify-center mb-4">
            <span id="confirm-modal-ring" class="pulse-ring absolute inset-0 rounded-full bg-[#8D4B55]/25"></span>
            <div id="confirm-modal-icon-wrap" class="relative w-16 h-16 rounded-2xl bg-[#F9ECEE] border border-[#E8CFD3] text-[#8D4B55] flex items-center justify-center shadow-sm">
                <span id="confirm-modal-icon" class="icon-wiggle flex items-center justify-center"></span>
            </div>
        </div>

        <h3 id="confirm-modal-title" class="text-xl font-extrabold text-[#4A2E2A]">Konfirmasi</h3>
        <p id="confirm-modal-message" class="mt-2 text-sm text-[#7B6059] leading-relaxed">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>

        <div class="mt-6 flex items-center justify-center gap-3">
            <button id="confirm-modal-cancel" type="button"
                    class="flex-1 rounded-xl border border-[#E5D7C9] bg-white hover:bg-[#FAF5EE] active:scale-[0.98] px-4 py-2.5 text-sm font-bold text-[#5B3732] transition cursor-pointer">
                Batal
            </button>
            <button id="confirm-modal-ok" type="button"
                    class="flex-1 rounded-xl bg-[#8D4B55] hover:bg-[#763C45] active:scale-[0.98] px-4 py-2.5 text-sm font-bold text-white shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)] transition flex items-center justify-center gap-2 cursor-pointer">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<div class="min-h-screen flex flex-col">
    <div class="flex flex-1 min-w-0">
        {{-- Overlay Mobile --}}
        <div id="admin-overlay" class="fixed inset-0 z-40 bg-[#3B211E]/45 backdrop-blur-[1px] hidden lg:hidden"></div>

        {{-- Sidebar Kiri Cokelat Tua --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-[236px] bg-[#5B3732] text-[#F5EBE0] flex flex-col transform -translate-x-full transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-auto shrink-0 overflow-hidden">
            {{-- Ornamen Daun Bawah Sidebar --}}
            <svg class="pointer-events-none absolute -bottom-6 -left-6 w-44 h-44 text-[#E8CFC0]/10" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
                <path d="M18 185C35 125 75 75 138 25C112 78 90 130 50 175C38 188 24 192 18 185Z"/>
                <path d="M52 118C48 80 65 44 100 22C102 60 85 96 52 118Z" opacity="0.7"/>
                <path d="M98 84C120 55 152 38 188 35C166 66 135 88 98 84Z" opacity="0.6"/>
            </svg>

            <div class="relative z-10 px-6 pt-7 pb-6 flex items-start justify-between">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <p class="text-[26px] font-extrabold tracking-tight text-white leading-none">WartOn</p>
                    <p class="text-xs font-medium text-[#E6CFC2]/80 mt-1.5">Admin Panel</p>
                </a>

                <button id="admin-close-btn" type="button" class="lg:hidden p-1.5 rounded-lg text-white/80 hover:bg-white/10" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="relative z-10 flex-1 px-3.5 py-2 space-y-2 text-sm font-semibold">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#8D4B55] text-white shadow-[0_6px_16px_-6px_rgba(0,0,0,0.35)]' : 'text-[#EFE1D6]/90 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.menus.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.menus.*') ? 'bg-[#8D4B55] text-white shadow-[0_6px_16px_-6px_rgba(0,0,0,0.35)]' : 'text-[#EFE1D6]/90 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v6a2 2 0 01-2 2H6a2 2 0 01-2-2V3m2 8v10M18 3c-1.5 2-2 4.5-2 7v2h2v9"/>
                    </svg>
                    <span>Manajemen Menu</span>
                </a>

                <a href="{{ route('admin.ingredients.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.ingredients.*') ? 'bg-[#8D4B55] text-white shadow-[0_6px_16px_-6px_rgba(0,0,0,0.35)]' : 'text-[#EFE1D6]/90 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Stok Bahan</span>
                </a>

                <div class="pt-3 mt-3 border-t border-white/10">
                    <form method="POST" action="{{ route('admin.logout') }}"
                          data-confirm-type="logout"
                          data-confirm-title="Konfirmasi Logout"
                          data-confirm-message="Apakah Anda yakin ingin keluar dari panel admin WartOn? Anda perlu login kembali untuk mengelola menu dan stok."
                          data-confirm-ok="Ya, Keluar"
                          data-confirm-cancel="Batal">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-[#EFE1D6]/85 hover:bg-white/10 hover:text-white transition cursor-pointer">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Kolom Kanan: Header + Konten --}}
        <div class="flex-1 flex flex-col min-w-0 bg-[#FFFDFA]">
            <header class="h-[68px] bg-white border-b border-[#EFE5DB] px-4 sm:px-7 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="admin-menu-btn" type="button" class="lg:hidden p-2 rounded-xl text-[#5B3732] hover:bg-[#FAF5EE] cursor-pointer" aria-label="Buka sidebar">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="text-[#6B3E39] shrink-0">
                            @yield('page_icon')
                        </span>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#4A2E2A] truncate">
                            @yield('page_title', 'Dashboard')
                        </h1>
                    </div>
                </div>

                {{-- Dropdown Admin Kanan Atas --}}
                <div class="relative">
                    <button id="admin-profile-btn" type="button"
                            class="flex items-center gap-2 rounded-full pl-1.5 pr-3 py-1 hover:bg-[#FAF5EE] transition cursor-pointer">
                        <span class="h-8 w-8 rounded-full bg-[#F7ECE5] border border-[#EADBCC] text-[#6B3E39] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12a4 4 0 100-8 4 4 0 000 8zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5z"/>
                            </svg>
                        </span>
                        <span class="text-sm font-bold text-[#4A2E2A] max-w-[120px] sm:max-w-[200px] truncate">{{ auth()->user()->name ?? 'Admin' }}</span>
                        <svg class="w-4 h-4 text-[#7B6059] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="admin-profile-menu" class="dropdown-enter hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-[#EADBCC] shadow-[0_18px_40px_-14px_rgba(91,55,50,0.28)] overflow-hidden z-40">
                        <div class="px-4 py-3 bg-[#FAF5EE] border-b border-[#EFE5DB]">
                            <p class="text-sm font-bold text-[#4A2E2A] truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-xs text-[#7B6059] truncate">{{ auth()->user()->email ?? auth()->user()->username }}</p>
                        </div>
                        <div class="p-1.5 space-y-0.5 text-sm font-semibold">
                            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[#5B3732] hover:bg-[#FAF5EE] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                <span>Lihat Website</span>
                            </a>
                            <form method="POST" action="{{ route('admin.logout') }}"
                                  data-confirm-type="logout"
                                  data-confirm-title="Konfirmasi Logout"
                                  data-confirm-message="Apakah Anda yakin ingin keluar dari panel admin WartOn?"
                                  data-confirm-ok="Ya, Keluar"
                                  data-confirm-cancel="Batal">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-[#B91C1C] hover:bg-[#FDE8E8] transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-7 space-y-5 max-w-[1360px] w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Footer Cokelat Tua 3 Kolom (Sesuai Figma Desktop 2, 3, 4) --}}
    <footer class="bg-[#5B3732] text-[#F5EBE0] border-t border-white/10">
        <div class="max-w-[1600px] mx-auto px-6 sm:px-10 py-5 grid grid-cols-1 md:grid-cols-3 gap-5 items-center text-xs sm:text-[13px]">
            <div class="md:pr-6 md:border-r md:border-white/15">
                <p class="text-base font-extrabold text-white">WartOn</p>
                <p class="text-[#E6CFC2]/85 mt-1 leading-relaxed">Temukan hidangan favoritmu dengan mudah melalui WartOn.</p>
            </div>

            <div class="md:text-center md:px-6 md:border-r md:border-white/15 text-[#E6CFC2]/90 font-medium">
                &copy; {{ date('Y') }} WartOn. All rights reserved.
            </div>

            <div class="md:pl-6 space-y-1.5 text-[#F5EBE0]">
                <p class="flex items-center gap-2 font-bold">
                    <svg class="w-4 h-4 shrink-0 text-[#E6CFC2]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-5h15L21 9M5 11.5V20h14v-8.5"/>
                    </svg>
                    <span>Warung Nasi Yuniko</span>
                </p>
                <p class="flex items-start gap-2 text-[#E6CFC2]/85 leading-snug">
                    <svg class="w-4 h-4 shrink-0 mt-0.5 text-[#E6CFC2]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Jl. Setu Kibing No. 24, Pabuaran, Cibinong, Kabupaten Bogor</span>
                </p>
            </div>
        </div>
    </footer>
</div>

<script>
    // Sidebar Mobile
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('admin-overlay');
    const openBtn = document.getElementById('admin-menu-btn');
    const closeBtn = document.getElementById('admin-close-btn');

    const toggleSidebar = (show) => {
        sidebar?.classList.toggle('-translate-x-full', !show);
        overlay?.classList.toggle('hidden', !show);
    };

    openBtn?.addEventListener('click', () => toggleSidebar(true));
    closeBtn?.addEventListener('click', () => toggleSidebar(false));
    overlay?.addEventListener('click', () => toggleSidebar(false));

    // Dropdown Admin Kanan Atas
    const profileBtn = document.getElementById('admin-profile-btn');
    const profileMenu = document.getElementById('admin-profile-menu');
    profileBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        profileMenu?.classList.toggle('hidden');
    });
    document.addEventListener('click', (e) => {
        if (profileMenu && !profileMenu.classList.contains('hidden') && !profileMenu.contains(e.target) && !profileBtn?.contains(e.target)) {
            profileMenu.classList.add('hidden');
        }
    });

    // Toast Notifikasi Animasi
    window.showWartonToast = function (type, message) {
        const container = document.getElementById('warton-toast-container');
        if (!container || !message) return;

        const styles = {
            success: {
                title: 'Berhasil!',
                border: 'border-emerald-200',
                iconBg: 'bg-emerald-50 text-emerald-600',
                bar: 'bg-emerald-500',
                svg: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path class="check-path" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`,
            },
            error: {
                title: 'Terjadi Kesalahan',
                border: 'border-red-200',
                iconBg: 'bg-red-50 text-red-600',
                bar: 'bg-red-500',
                svg: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A2 2 0 004.5 20h15a2 2 0 001.71-3.14l-7.5-13a2 2 0 00-3.42 0z"/></svg>`,
            },
            info: {
                title: 'Informasi',
                border: 'border-[#EADBCC]',
                iconBg: 'bg-[#FAF3EB] text-[#8D4B55]',
                bar: 'bg-[#8D4B55]',
                svg: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
            },
        };

        const st = styles[type] || styles.info;
        const safeMsg = String(message).replace(/</g, '&lt;').replace(/>/g, '&gt;');

        const toast = document.createElement('div');
        toast.className = `toast-card toast-enter pointer-events-auto relative overflow-hidden rounded-2xl bg-white border ${st.border} shadow-[0_14px_38px_-12px_rgba(91,55,50,0.3)] px-4 py-3.5 flex items-start gap-3`;
        toast.innerHTML = `
            <div class="shrink-0 w-9 h-9 rounded-xl ${st.iconBg} flex items-center justify-center mt-0.5">${st.svg}</div>
            <div class="flex-1 min-w-0 pr-5">
                <p class="text-sm font-extrabold text-[#4A2E2A]">${st.title}</p>
                <p class="text-xs text-[#6B504A] mt-0.5 leading-relaxed">${safeMsg}</p>
            </div>
            <button type="button" aria-label="Tutup" class="absolute top-2.5 right-2.5 p-1 rounded-lg text-[#9C8279] hover:text-[#4A2E2A] hover:bg-[#FAF5EE] transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="toast-bar absolute bottom-0 left-0 right-0 h-[3px] ${st.bar}"></div>
        `;

        const dismiss = () => {
            toast.classList.remove('toast-enter');
            toast.classList.add('toast-exit');
            setTimeout(() => toast.remove(), 290);
        };

        toast.querySelector('button')?.addEventListener('click', dismiss);
        container.appendChild(toast);

        let timer = setTimeout(dismiss, 4500);
        toast.addEventListener('mouseenter', () => clearTimeout(timer));
        toast.addEventListener('mouseleave', () => { timer = setTimeout(dismiss, 2200); });
    };

    // Modal Konfirmasi Animasi (Otomatis menangkap semua form ber-atribut data-confirm-type)
    const modal = document.getElementById('warton-confirm-modal');
    const modalBackdrop = document.getElementById('confirm-modal-backdrop');
    const modalCard = document.getElementById('confirm-modal-card');
    const modalRing = document.getElementById('confirm-modal-ring');
    const modalIconWrap = document.getElementById('confirm-modal-icon-wrap');
    const modalIcon = document.getElementById('confirm-modal-icon');
    const modalTitle = document.getElementById('confirm-modal-title');
    const modalMessage = document.getElementById('confirm-modal-message');
    const modalCancel = document.getElementById('confirm-modal-cancel');
    const modalOk = document.getElementById('confirm-modal-ok');

    let pendingForm = null;
    let isSubmitting = false;

    const modalThemes = {
        logout: {
            ring: 'bg-[#8D4B55]/25',
            wrap: 'bg-[#F9ECEE] border-[#E8CFD3] text-[#8D4B55]',
            btn: 'bg-[#8D4B55] hover:bg-[#763C45] shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)]',
            svg: `<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>`,
        },
        delete: {
            ring: 'bg-red-500/25',
            wrap: 'bg-[#FDE8E8] border-[#F8C8C8] text-[#B91C1C]',
            btn: 'bg-[#B91C1C] hover:bg-[#991B1B] shadow-[0_8px_18px_-8px_rgba(185,28,28,0.6)]',
            svg: `<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>`,
        },
        create: {
            ring: 'bg-emerald-500/25',
            wrap: 'bg-[#E7F4E8] border-[#C5E4C8] text-[#2E7D32]',
            btn: 'bg-[#8D4B55] hover:bg-[#763C45] shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)]',
            svg: `<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>`,
        },
        edit: {
            ring: 'bg-amber-500/25',
            wrap: 'bg-[#FFF3DC] border-[#F4D9A3] text-[#B26A00]',
            btn: 'bg-[#8D4B55] hover:bg-[#763C45] shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)]',
            svg: `<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>`,
        },
    };

    function openConfirmModal(form) {
        const type = form.dataset.confirmType || 'edit';
        const theme = modalThemes[type] || modalThemes.edit;

        pendingForm = form;
        isSubmitting = false;

        modalTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi';
        modalMessage.textContent = form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan?';
        modalCancel.textContent = form.dataset.confirmCancel || 'Batal';
        modalOk.textContent = form.dataset.confirmOk || 'Ya, Lanjutkan';
        modalOk.disabled = false;
        modalCancel.disabled = false;

        modalRing.className = `pulse-ring absolute inset-0 rounded-full ${theme.ring}`;
        modalIconWrap.className = `relative w-16 h-16 rounded-2xl border flex items-center justify-center shadow-sm ${theme.wrap}`;
        modalOk.className = `flex-1 rounded-xl active:scale-[0.98] px-4 py-2.5 text-sm font-bold text-white transition flex items-center justify-center gap-2 cursor-pointer ${theme.btn}`;
        modalIcon.innerHTML = theme.svg;

        // Restart icon wiggle animation
        modalIcon.classList.remove('icon-wiggle');
        void modalIcon.offsetWidth;
        modalIcon.classList.add('icon-wiggle');

        modalCard.classList.remove('modal-card-exit');
        modalBackdrop.classList.remove('hidden');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modalBackdrop.classList.add('modal-backdrop-enter');
        modalCard.classList.add('modal-card-enter');
        profileMenu?.classList.add('hidden');
    }

    function closeConfirmModal() {
        if (isSubmitting) return;
        modalCard.classList.remove('modal-card-enter');
        modalCard.classList.add('modal-card-exit');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            pendingForm = null;
        }, 190);
    }

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (!form.dataset.confirmType) return;
        e.preventDefault();
        openConfirmModal(form);
    });

    modalCancel?.addEventListener('click', closeConfirmModal);
    modalBackdrop?.addEventListener('click', closeConfirmModal);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeConfirmModal();
        }
    });

    modalOk?.addEventListener('click', () => {
        if (!pendingForm || isSubmitting) return;
        isSubmitting = true;
        modalOk.disabled = true;
        modalCancel.disabled = true;
        modalOk.innerHTML = `<svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg><span>Memproses...</span>`;
        HTMLFormElement.prototype.submit.call(pendingForm);
    });

    // Trigger Toast otomatis dari Flash Session Laravel
    @if(session('success'))
        showWartonToast('success', @json(session('success')));
    @endif
    @if(session('error'))
        showWartonToast('error', @json(session('error')));
    @endif
    @if(session('info'))
        showWartonToast('info', @json(session('info')));
    @endif
    @if($errors->any())
        showWartonToast('error', @json($errors->first()));
    @endif
</script>
@stack('scripts')
</body>
</html>