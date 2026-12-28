@extends('layouts.admin')

@section('title', 'Dashboard Admin - WartOn')
@section('page_title', 'Dashboard')
@section('page_icon')
    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z"/>
    </svg>
@endsection

@section('content')
{{-- Banner Sambutan (Desktop - 2) --}}
<section class="anim-fade-up relative overflow-hidden rounded-2xl border border-[#EFE5DB] bg-[#FAF2E8] min-h-[146px] flex items-center">
    @if(file_exists(public_path('images/admin/banner-menu.jpg')))
        <img src="{{ asset('images/admin/banner-menu.jpg') }}"
             alt="Banner WartOn"
             class="absolute inset-0 w-full h-full object-cover object-right">
        <div class="absolute inset-0 bg-gradient-to-r from-[#FAF2E8] via-[#FAF2E8]/92 to-transparent sm:w-3/4"></div>
    @endif

    <svg class="pointer-events-none absolute right-[36%] -top-4 w-36 h-36 text-[#C89B7B]/15" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
        <path d="M18 170C35 120 75 72 135 28C110 75 88 125 48 168C38 178 24 179 18 170Z"/>
        <path d="M55 112C50 75 68 42 102 22C102 58 86 92 55 112Z" opacity="0.65"/>
    </svg>

    <div class="relative z-10 px-6 sm:px-9 py-6 max-w-xl">
        <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#4A2E2A] leading-tight">
            Selamat Datang, {{ auth()->user()?->name ?? 'Admin' }}!
        </h2>
        <p class="mt-1.5 text-sm sm:text-[15px] text-[#6B504A]">
            Kelola informasi Warung Nasi Yuniko dengan mudah.
        </p>
    </div>
</section>

{{-- 3 Kartu Statistik (Sesuai Figma Desktop - 2) --}}
<section class="grid grid-cols-1 md:grid-cols-3 gap-4">
    {{-- Total Menu --}}
    <div class="anim-fade-up-1 relative overflow-hidden rounded-2xl border border-[#EFE5DB] bg-gradient-to-br from-[#FFFDF9] to-[#FAF2E8] p-5 sm:p-6 flex items-center gap-4 shadow-[0_6px_20px_-14px_rgba(91,55,50,0.2)]">
        <svg class="pointer-events-none absolute -right-4 -bottom-6 w-24 h-24 text-[#C89B7B]/15" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
            <path d="M18 170C35 120 75 72 135 28C110 75 88 125 48 168C38 178 24 179 18 170Z"/>
        </svg>
        <div class="h-14 w-14 rounded-2xl bg-[#F5EAE3] text-[#8D4B55] flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v6a2 2 0 01-2 2H6a2 2 0 01-2-2V3m2 8v10M18 3c-1.5 2-2 4.5-2 7v2h2v9"/>
            </svg>
        </div>
        <div class="relative z-10">
            <p class="text-3xl font-extrabold text-[#4A2E2A] leading-none">{{ $totalMenus }}</p>
            <p class="text-xs sm:text-sm font-medium text-[#7B6059] mt-1.5">Total Menu</p>
        </div>
    </div>

    {{-- Menu Tersedia --}}
    <div class="anim-fade-up-2 relative overflow-hidden rounded-2xl border border-[#EFE5DB] bg-gradient-to-br from-[#FFFDF9] to-[#FAF2E8] p-5 sm:p-6 flex items-center gap-4 shadow-[0_6px_20px_-14px_rgba(91,55,50,0.2)]">
        <svg class="pointer-events-none absolute -right-4 -bottom-6 w-24 h-24 text-[#C89B7B]/15" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
            <path d="M18 170C35 120 75 72 135 28C110 75 88 125 48 168C38 178 24 179 18 170Z"/>
        </svg>
        <div class="h-14 w-14 rounded-full bg-[#4E8C4A] text-white flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="relative z-10">
            <p class="text-3xl font-extrabold text-[#4A2E2A] leading-none">{{ $availableMenus }}</p>
            <p class="text-xs sm:text-sm font-medium text-[#7B6059] mt-1.5">Menu Tersedia</p>
        </div>
    </div>

    {{-- Stok Menipis --}}
    <div class="anim-fade-up-3 relative overflow-hidden rounded-2xl border border-[#EFE5DB] bg-gradient-to-br from-[#FFFDF9] to-[#FAF2E8] p-5 sm:p-6 flex items-center gap-4 shadow-[0_6px_20px_-14px_rgba(91,55,50,0.2)]">
        <svg class="pointer-events-none absolute -right-4 -bottom-6 w-24 h-24 text-[#C89B7B]/15" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
            <path d="M18 170C35 120 75 72 135 28C110 75 88 125 48 168C38 178 24 179 18 170Z"/>
        </svg>
        <div class="h-14 w-14 rounded-full bg-[#F59E0B] text-white flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 4h.01"/>
            </svg>
        </div>
        <div class="relative z-10">
            <p class="text-3xl font-extrabold text-[#4A2E2A] leading-none">{{ $lowIngredientsCount }}</p>
            <p class="text-xs sm:text-sm font-medium text-[#7B6059] mt-1.5">
                Stok Menipis
                @if($outOfStockIngredientsCount > 0)
                    <span class="text-[#B91C1C] font-semibold">({{ $outOfStockIngredientsCount }} habis)</span>
                @endif
            </p>
        </div>
    </div>
</section>

{{-- Panel 2 Kolom Bawah --}}
<section class="grid grid-cols-1 xl:grid-cols-12 gap-5">
    {{-- Kiri: Ringkasan Menu --}}
    <div class="xl:col-span-6 anim-fade-up-2 rounded-2xl border border-[#EFE5DB] bg-white p-5 sm:p-6 shadow-[0_8px_24px_-16px_rgba(91,55,50,0.2)]">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2.5">
                <svg class="w-6 h-6 text-[#8D4B55]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v6a2 2 0 01-2 2H6a2 2 0 01-2-2V3m2 8v10M18 3c-1.5 2-2 4.5-2 7v2h2v9"/>
                </svg>
                <h3 class="text-lg font-extrabold text-[#4A2E2A]">Ringkasan Menu</h3>
            </div>

            <a href="{{ route('admin.menus.index') }}"
               class="inline-flex items-center gap-1.5 rounded-full bg-[#8D4B55] hover:bg-[#763C45] px-4 py-1.5 text-xs font-bold text-white transition">
                <span>Lihat Semua</span>
                <span>&rarr;</span>
            </a>
        </div>

        @if($summaryMenus->isEmpty())
            <p class="py-10 text-center text-sm text-[#7B6059]">Belum ada data menu.</p>
        @else
            <div class="divide-y divide-[#F3EAE2]">
                @foreach($summaryMenus as $menu)
                    @php
                        $menuBadge = match ($menu->status) {
                            'tersedia' => ['label' => 'Tersedia', 'bg' => 'bg-[#E7F4E8]', 'text' => 'text-[#2E7D32]', 'dot' => 'bg-[#4CAF50]'],
                            'habis' => ['label' => 'Habis', 'bg' => 'bg-[#FDE8E8]', 'text' => 'text-[#B91C1C]', 'dot' => 'bg-[#EF4444]'],
                            default => ['label' => ucfirst(str_replace('_', ' ', $menu->status ?: 'Habis')), 'bg' => 'bg-[#FDE8E8]', 'text' => 'text-[#B91C1C]', 'dot' => 'bg-[#EF4444]'],
                        };
                    @endphp
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="h-12 w-20 rounded-xl overflow-hidden bg-[#FAF2E8] border border-[#EFE5DB] shrink-0">
                                @if($menu->image && file_exists(public_path($menu->image)))
                                    <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-[10px] font-bold text-[#9C8279]">
                                        {{ substr($menu->name, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#4A2E2A] truncate">{{ $menu->name }}</p>
                                <p class="text-xs text-[#8E766E] truncate">
                                    {{ $menu->category?->name ?? 'Tanpa Kategori' }} &bull; {{ $menu->formatted_price }}
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold shrink-0 whitespace-nowrap {{ $menuBadge['bg'] }} {{ $menuBadge['text'] }}">
                            <span class="h-2 w-2 rounded-full {{ $menuBadge['dot'] }}"></span>
                            <span>{{ $menuBadge['label'] }}</span>
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Kanan: Ringkasan Stok Bahan --}}
    <div class="xl:col-span-6 anim-fade-up-3 rounded-2xl border border-[#EFE5DB] bg-white p-5 sm:p-6 shadow-[0_8px_24px_-16px_rgba(91,55,50,0.2)] flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <svg class="w-6 h-6 text-[#6B3E39]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <h3 class="text-lg font-extrabold text-[#4A2E2A]">Ringkasan Stok Bahan</h3>
                </div>

                <a href="{{ route('admin.ingredients.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-[#F7ECE2] hover:bg-[#EFE0D2] px-4 py-1.5 text-xs font-bold text-[#5B3732] transition">
                    <span>Lihat Detail</span>
                    <span>&rarr;</span>
                </a>
            </div>

            @if($summaryIngredients->isEmpty())
                <p class="py-10 text-center text-sm text-[#7B6059]">Belum ada data stok bahan.</p>
            @else
                <div class="divide-y divide-[#F3EAE2]">
                    @foreach($summaryIngredients as $ingredient)
                        @php
                            $stockNum = rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',');
                            $badge = match ($ingredient->status) {
                                'habis' => ['label' => 'Habis', 'bg' => 'bg-[#FDE8E8]', 'text' => 'text-[#B91C1C]', 'dot' => 'bg-[#EF4444]'],
                                'menipis' => ['label' => 'Menipis', 'bg' => 'bg-[#FFF3DC]', 'text' => 'text-[#B26A00]', 'dot' => 'bg-[#F59E0B]'],
                                default => ['label' => 'Aman', 'bg' => 'bg-[#E7F4E8]', 'text' => 'text-[#2E7D32]', 'dot' => 'bg-[#4CAF50]'],
                            };
                        @endphp
                        <div class="py-3 grid grid-cols-12 items-center gap-2 text-sm">
                            <span class="col-span-5 font-semibold text-[#4A2E2A] truncate">{{ $ingredient->name }}</span>
                            <span class="col-span-4 text-center font-semibold text-[#6B504A] whitespace-nowrap">{{ $stockNum }} {{ $ingredient->unit }}</span>
                            <div class="col-span-3 flex justify-end">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $badge['bg'] }} {{ $badge['text'] }}">
                                    <span class="h-2 w-2 rounded-full {{ $badge['dot'] }}"></span>
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kotak Peringatan Stok di Bawah List --}}
        @if($stockAlert)
            <div class="mt-5 relative overflow-hidden rounded-2xl border {{ $stockAlert->status === 'habis' ? 'border-[#F8C8C8] bg-[#FFF5F5]' : 'border-[#F4DDB3] bg-[#FFF8EB]' }} px-4 py-4 flex items-center gap-3.5">
                <div class="h-10 w-10 rounded-full {{ $stockAlert->status === 'habis' ? 'bg-[#EF4444]' : 'bg-[#F59E0B]' }} text-white flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 4h.01"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-extrabold {{ $stockAlert->status === 'habis' ? 'text-[#991B1B]' : 'text-[#8F5300]' }}">
                        Stok {{ $stockAlert->name }} {{ $stockAlert->status === 'habis' ? 'sudah habis!' : 'mulai menipis!' }}
                    </p>
                    <p class="text-xs text-[#7B6059] mt-0.5">Segera lakukan penambahan stok di halaman Stok Bahan.</p>
                </div>
            </div>
        @else
            <div class="mt-5 rounded-2xl border border-[#C5E4C8] bg-[#F2FAF3] px-4 py-4 flex items-center gap-3.5">
                <div class="h-10 w-10 rounded-full bg-[#4E8C4A] text-white flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-extrabold text-[#2E7D32]">Semua stok bahan aman!</p>
                    <p class="text-xs text-[#557A58] mt-0.5">Tidak ada bahan yang menipis atau habis saat ini.</p>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection