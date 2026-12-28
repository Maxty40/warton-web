@extends('layouts.admin')

@section('title', 'Manajemen Menu - Admin WartOn')
@section('page_title', 'Manajemen Menu')
@section('page_icon')
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v6a2 2 0 01-2 2H6a2 2 0 01-2-2V3m2 8v10M18 3c-1.5 2-2 4.5-2 7v2h2v9"/>
    </svg>
@endsection

@section('content')
{{-- Banner Kelola Menu (Desktop - 3) --}}
<section class="anim-fade-up relative overflow-hidden rounded-2xl border border-[#EFE5DB] bg-[#FAF2E8] min-h-[142px] flex items-center">
    @if(file_exists(public_path('images/admin/banner-menu.jpg')))
        <img src="{{ asset('images/admin/banner-menu.jpg') }}"
             alt="Banner Kelola Menu"
             class="absolute inset-0 w-full h-full object-cover object-right">
        <div class="absolute inset-0 bg-gradient-to-r from-[#FAF2E8] via-[#FAF2E8]/92 to-transparent sm:w-3/4"></div>
    @endif

    <div class="relative z-10 px-6 sm:px-9 py-6 max-w-xl">
        <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#4A2E2A] leading-tight">
            Kelola Menu Warung Nasi Yuniko
        </h2>
        <p class="mt-1.5 text-sm text-[#6B504A]">
            Tambah, edit, atau hapus menu sesuai kebutuhan.
        </p>
    </div>
</section>

{{-- Toolbar Filter Kategori + Pencarian + Tambah Menu --}}
<section class="anim-fade-up-1 flex flex-col xl:flex-row xl:items-center justify-between gap-3.5">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.menus.index', $search !== '' ? ['search' => $search] : []) }}"
           class="rounded-full px-4 py-2 text-xs sm:text-[13px] font-bold transition {{ $categorySlug === '' && $categoryId === '' ? 'bg-[#8D4B55] text-white shadow-sm' : 'bg-[#F8F1EA] text-[#5B3732] hover:bg-[#EFE2D5]' }}">
            Semua
        </a>

        @foreach($categories as $category)
            <a href="{{ route('admin.menus.index', array_filter(['category' => $category->slug, 'search' => $search !== '' ? $search : null])) }}"
               class="rounded-full px-4 py-2 text-xs sm:text-[13px] font-bold transition {{ $categorySlug === $category->slug || (string) $categoryId === (string) $category->id ? 'bg-[#8D4B55] text-white shadow-sm' : 'bg-[#F8F1EA] text-[#5B3732] hover:bg-[#EFE2D5]' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
        <form method="GET" action="{{ route('admin.menus.index') }}" class="relative">
            @if($categorySlug !== '')
                <input type="hidden" name="category" value="{{ $categorySlug }}">
            @endif
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7B6059]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </span>
            <input type="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari menu..."
                   class="w-full sm:w-56 rounded-full border border-[#E5D7C9] bg-white pl-10 pr-4 py-2 text-sm text-[#4A2E2A] placeholder:text-[#9C8781] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition">
        </form>

        <a href="{{ route('admin.menus.create') }}"
           class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#8D4B55] hover:bg-[#763C45] active:scale-[0.98] px-5 py-2 text-sm font-bold text-white shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)] transition whitespace-nowrap">
            <span>+</span>
            <span>Tambah Menu</span>
        </a>
    </div>
</section>

{{-- Tabel Menu --}}
<section class="anim-fade-up-2 rounded-2xl border border-[#EFE5DB] bg-white shadow-[0_8px_24px_-16px_rgba(91,55,50,0.2)] overflow-hidden">
    @if($menus->isEmpty())
        <div class="p-12 text-center">
            <p class="text-base font-extrabold text-[#4A2E2A]">Belum ada data menu yang cocok.</p>
            <p class="text-sm text-[#7B6059] mt-1">Tambahkan menu baru atau ubah filter pencarian di atas.</p>
            @if($search !== '' || $categorySlug !== '' || $categoryId !== '')
                <a href="{{ route('admin.menus.index') }}"
                   class="mt-4 inline-flex items-center rounded-full bg-[#F7ECE2] px-5 py-2 text-xs font-bold text-[#5B3732] hover:bg-[#EFE0D2] transition">
                    Reset Filter
                </a>
            @endif
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#FAF2E8] text-xs font-extrabold text-[#5B3732] border-b border-[#EFE5DB]">
                        <th class="px-5 py-3.5">Foto</th>
                        <th class="px-5 py-3.5">Nama Menu</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Harga</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3EAE2] text-sm">
                    @foreach($menus as $menu)
                        @php
                            $catSlug = strtolower($menu->category?->slug ?? '');
                            $catPill = match ($catSlug) {
                                'ayam' => ['bg' => 'bg-[#FFF3E6]', 'text' => 'text-[#A0522D]'],
                                'telur' => ['bg' => 'bg-[#FFF8E1]', 'text' => 'text-[#B26A00]'],
                                'ikan' => ['bg' => 'bg-[#EEF4FA]', 'text' => 'text-[#3B6998]'],
                                'sayuran' => ['bg' => 'bg-[#EBF6EC]', 'text' => 'text-[#2E7D32]'],
                                default => ['bg' => 'bg-[#F6EFE8]', 'text' => 'text-[#6B504A]'],
                            };

                            $statusPill = match ($menu->status) {
                                'habis' => ['label' => 'Habis', 'bg' => 'bg-[#FDE8E8]', 'text' => 'text-[#B91C1C]', 'dot' => 'bg-[#EF4444]'],
                                'menipis' => ['label' => 'Stok Menipis', 'bg' => 'bg-[#FFF3DC]', 'text' => 'text-[#B26A00]', 'dot' => 'bg-[#F59E0B]'],
                                default => ['label' => 'Tersedia', 'bg' => 'bg-[#E7F4E8]', 'text' => 'text-[#2E7D32]', 'dot' => 'bg-[#4CAF50]'],
                            };
                        @endphp
                        <tr class="hover:bg-[#FFFBF6] transition">
                            <td class="px-5 py-3">
                                <div class="h-14 w-24 rounded-xl overflow-hidden bg-[#FAF2E8] border border-[#EFE5DB]">
                                    @if($menu->image && file_exists(public_path($menu->image)))
                                        <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center text-xs font-bold text-[#9C8279]">
                                            {{ substr($menu->name, 0, 2) }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <p class="font-bold text-[#4A2E2A]">{{ $menu->name }}</p>
                                @if($menu->is_featured)
                                    <span class="inline-block mt-0.5 rounded-full bg-[#F9ECEE] px-2 py-0.5 text-[10px] font-bold text-[#8D4B55]">
                                        Favorit Beranda
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $catPill['bg'] }} {{ $catPill['text'] }}">
                                    {{ $menu->category?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 font-semibold whitespace-nowrap {{ is_null($menu->price) ? 'text-[#9C8279]' : 'text-[#4A2E2A]' }}">
                                {{ $menu->formatted_price }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold whitespace-nowrap {{ $statusPill['bg'] }} {{ $statusPill['text'] }}">
                                    <span class="h-2 w-2 rounded-full {{ $statusPill['dot'] }}"></span>
                                    <span>{{ $statusPill['label'] }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.menus.edit', $menu) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-[#E5D7C9] bg-white hover:bg-[#FAF5EE] px-3 py-1.5 text-xs font-bold text-[#5B3732] transition">
                                        <svg class="w-3.5 h-3.5 text-[#8D4B55]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2.5 2.5 0 113.536 3.536L12.536 14.536 9 15l.464-3.536z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                                          data-confirm-type="delete"
                                          data-confirm-title="Konfirmasi Hapus Menu"
                                          data-confirm-message="Yakin ingin menghapus menu '{{ $menu->name }}'? Data dan foto menu yang dihapus tidak dapat dikembalikan."
                                          data-confirm-ok="Ya, Hapus"
                                          data-confirm-cancel="Batal">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-[#F0D3D7] bg-[#FDF5F6] hover:bg-[#B91C1C] hover:border-[#B91C1C] hover:text-white px-3 py-1.5 text-xs font-bold text-[#8D4B55] transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-[#F3EAE2] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs sm:text-sm text-[#7B6059]">
            <p>
                Menampilkan <span class="font-bold text-[#4A2E2A]">{{ $menus->firstItem() }}&ndash;{{ $menus->lastItem() }}</span>
                dari <span class="font-bold text-[#4A2E2A]">{{ $menus->total() }}</span> menu
            </p>
            {{ $menus->links('vendor.pagination.warton') }}
        </div>
    @endif
</section>
@endsection