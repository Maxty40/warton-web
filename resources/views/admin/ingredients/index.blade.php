@extends('layouts.admin')

@section('title', 'Stok Bahan - Admin WartOn')
@section('page_title', 'Stok Bahan')
@section('page_icon')
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
    </svg>
@endsection

@section('content')
{{-- Banner Kelola Stok Bahan (Desktop - 4) --}}
<section class="anim-fade-up relative overflow-hidden rounded-2xl border border-[#EFE5DB] bg-[#FAF2E8] min-h-[142px] flex items-center">
    @if(file_exists(public_path('images/admin/banner-bahan.jpg')))
        <img src="{{ asset('images/admin/banner-bahan.jpg') }}"
             alt="Banner Kelola Stok Bahan"
             class="absolute inset-0 w-full h-full object-cover object-right">
        <div class="absolute inset-0 bg-gradient-to-r from-[#FAF2E8] via-[#FAF2E8]/92 to-transparent sm:w-3/4"></div>
    @endif

    <div class="relative z-10 px-6 sm:px-9 py-6 max-w-xl">
        <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#4A2E2A] leading-tight">
            Kelola Stok Bahan Masakan
        </h2>
        <p class="mt-1.5 text-sm text-[#6B504A]">
            Pastikan bahan selalu tersedia untuk menjaga kualitas masakan.
        </p>
    </div>
</section>

{{-- 4 Kartu Statistik yang Bisa Diklik untuk Filter --}}
<section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('admin.ingredients.index') }}"
       class="anim-fade-up-1 relative overflow-hidden rounded-2xl border bg-gradient-to-br from-[#FFFDF9] to-[#FAF2E8] p-4 sm:p-5 flex items-center gap-3.5 shadow-[0_6px_20px_-14px_rgba(91,55,50,0.2)] transition hover:-translate-y-0.5 {{ $status === '' ? 'border-[#8D4B55] ring-2 ring-[#8D4B55]/15' : 'border-[#EFE5DB]' }}">
        <div class="h-12 w-12 rounded-2xl bg-[#F5EAE3] text-[#8D4B55] flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#4A2E2A] leading-none">{{ $summary['total'] }}</p>
            <p class="text-xs font-medium text-[#7B6059] mt-1">Total Bahan</p>
        </div>
    </a>

    <a href="{{ route('admin.ingredients.index', ['status' => 'aman']) }}"
       class="anim-fade-up-1 relative overflow-hidden rounded-2xl border bg-gradient-to-br from-[#FFFDF9] to-[#FAF2E8] p-4 sm:p-5 flex items-center gap-3.5 shadow-[0_6px_20px_-14px_rgba(91,55,50,0.2)] transition hover:-translate-y-0.5 {{ $status === 'aman' ? 'border-[#4E8C4A] ring-2 ring-[#4E8C4A]/15' : 'border-[#EFE5DB]' }}">
        <div class="h-12 w-12 rounded-full bg-[#4E8C4A] text-white flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#4A2E2A] leading-none">{{ $summary['aman'] }}</p>
            <p class="text-xs font-medium text-[#7B6059] mt-1">Stok Aman</p>
        </div>
    </a>

    <a href="{{ route('admin.ingredients.index', ['status' => 'menipis']) }}"
       class="anim-fade-up-2 relative overflow-hidden rounded-2xl border bg-gradient-to-br from-[#FFFDF9] to-[#FAF2E8] p-4 sm:p-5 flex items-center gap-3.5 shadow-[0_6px_20px_-14px_rgba(91,55,50,0.2)] transition hover:-translate-y-0.5 {{ $status === 'menipis' ? 'border-[#F59E0B] ring-2 ring-[#F59E0B]/15' : 'border-[#EFE5DB]' }}">
        <div class="h-12 w-12 rounded-full bg-[#F59E0B] text-white flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 4h.01"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#4A2E2A] leading-none">{{ $summary['menipis'] }}</p>
            <p class="text-xs font-medium text-[#7B6059] mt-1">Stok Menipis</p>
        </div>
    </a>

    <a href="{{ route('admin.ingredients.index', ['status' => 'habis']) }}"
       class="anim-fade-up-3 relative overflow-hidden rounded-2xl border bg-gradient-to-br from-[#FFFDF9] to-[#FAF2E8] p-4 sm:p-5 flex items-center gap-3.5 shadow-[0_6px_20px_-14px_rgba(91,55,50,0.2)] transition hover:-translate-y-0.5 {{ $status === 'habis' ? 'border-[#DC2626] ring-2 ring-[#DC2626]/15' : 'border-[#EFE5DB]' }}">
        <div class="h-12 w-12 rounded-full bg-[#DC4C46] text-white flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#4A2E2A] leading-none">{{ $summary['habis'] }}</p>
            <p class="text-xs font-medium text-[#7B6059] mt-1">Stok Habis</p>
        </div>
    </a>
</section>

{{-- Toolbar Cari Bahan + Tambah Bahan --}}
<section class="anim-fade-up-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.ingredients.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
        @if($status !== '')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <div class="relative flex-1 sm:w-72">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7B6059]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </span>
            <input type="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari bahan..."
                   class="w-full rounded-full border border-[#E5D7C9] bg-white pl-10 pr-4 py-2 text-sm text-[#4A2E2A] placeholder:text-[#9C8781] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition">
        </div>
        @if($search !== '' || $category !== '' || $status !== '')
            <a href="{{ route('admin.ingredients.index') }}"
               class="rounded-full bg-[#F7ECE2] hover:bg-[#EFE0D2] px-4 py-2 text-xs font-bold text-[#5B3732] transition whitespace-nowrap">
                Reset
            </a>
        @endif
    </form>

    <a href="{{ route('admin.ingredients.create') }}"
       class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#8D4B55] hover:bg-[#763C45] active:scale-[0.98] px-5 py-2 text-sm font-bold text-white shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)] transition whitespace-nowrap">
        <span>+</span>
        <span>Tambah Bahan</span>
    </a>
</section>

{{-- Tabel Stok Bahan --}}
<section class="anim-fade-up-3 rounded-2xl border border-[#EFE5DB] bg-white shadow-[0_8px_24px_-16px_rgba(91,55,50,0.2)] overflow-hidden">
    @if($ingredients->isEmpty())
        <div class="p-12 text-center">
            <p class="text-base font-extrabold text-[#4A2E2A]">Belum ada data bahan baku yang cocok.</p>
            <p class="text-sm text-[#7B6059] mt-1">Tambahkan bahan baru atau ubah filter di atas.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#FAF2E8] text-xs font-extrabold text-[#5B3732] border-b border-[#EFE5DB]">
                        <th class="px-4 py-3.5 text-center w-12">No</th>
                        <th class="px-4 py-3.5">Nama Bahan</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Stok Saat Ini</th>
                        <th class="px-4 py-3.5">Satuan</th>
                        <th class="px-4 py-3.5">Batas Minimal</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3EAE2] text-sm">
                    @foreach($ingredients as $ingredient)
                        @php
                            $stockFormatted = rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',');
                            $minFormatted = rtrim(rtrim(number_format((float) $ingredient->min_stock, 2, ',', '.'), '0'), ',');
                            $catKey = strtolower($ingredient->category);
                            $catBadge = match ($catKey) {
                                'karbohidrat' => 'bg-[#F5EFE6] text-[#7D5A38]',
                                'protein' => 'bg-[#FFF3E6] text-[#A0522D]',
                                'sayuran' => 'bg-[#EBF6EC] text-[#2E7D32]',
                                'bumbu' => 'bg-[#FDECEE] text-[#B91C1C]',
                                default => 'bg-[#F6EFE8] text-[#6B504A]',
                            };
                            $badge = match ($ingredient->status) {
                                'habis' => ['label' => 'Habis', 'bg' => 'bg-[#FDE8E8]', 'text' => 'text-[#B91C1C]', 'dot' => 'bg-[#EF4444]'],
                                'menipis' => ['label' => 'Menipis', 'bg' => 'bg-[#FFF3DC]', 'text' => 'text-[#B26A00]', 'dot' => 'bg-[#F59E0B]'],
                                default => ['label' => 'Aman', 'bg' => 'bg-[#E7F4E8]', 'text' => 'text-[#2E7D32]', 'dot' => 'bg-[#4CAF50]'],
                            };
                        @endphp
                        <tr class="hover:bg-[#FFFBF6] transition">
                            <td class="px-4 py-3 text-center font-semibold text-[#7B6059]">
                                {{ $ingredients->firstItem() + $loop->index }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($ingredient->image && file_exists(public_path($ingredient->image)))
                                        <img src="{{ asset($ingredient->image) }}" alt="{{ $ingredient->name }}" class="h-10 w-14 rounded-lg object-cover border border-[#EFE5DB] shrink-0">
                                    @else
                                        <div class="h-10 w-14 rounded-lg bg-[#FAF2E8] border border-[#EFE5DB] text-[#8D4B55] font-extrabold text-xs flex items-center justify-center uppercase shrink-0">
                                            {{ substr($ingredient->name, 0, 2) }}
                                        </div>
                                    @endif
                                    <span class="font-bold text-[#4A2E2A]">{{ $ingredient->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $catBadge }}">
                                    {{ $ingredient->category }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-bold text-[#4A2E2A] whitespace-nowrap">
                                {{ $stockFormatted }} {{ $ingredient->unit }}
                            </td>
                            <td class="px-4 py-3 text-[#6B504A] whitespace-nowrap">{{ $ingredient->unit }}</td>
                            <td class="px-4 py-3 text-[#6B504A] whitespace-nowrap">
                                {{ $minFormatted }} {{ $ingredient->unit }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold whitespace-nowrap {{ $badge['bg'] }} {{ $badge['text'] }}">
                                    <span class="h-2 w-2 rounded-full {{ $badge['dot'] }}"></span>
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.ingredients.edit', $ingredient) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-[#E5D7C9] bg-white hover:bg-[#FAF5EE] px-3 py-1.5 text-xs font-bold text-[#5B3732] transition">
                                        <svg class="w-3.5 h-3.5 text-[#8D4B55]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2.5 2.5 0 113.536 3.536L12.536 14.536 9 15l.464-3.536z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form method="POST" action="{{ route('admin.ingredients.destroy', $ingredient) }}"
                                          data-confirm-type="delete"
                                          data-confirm-title="Konfirmasi Hapus Bahan"
                                          data-confirm-message="Yakin ingin menghapus bahan '{{ $ingredient->name }}'? Data yang dihapus tidak dapat dikembalikan."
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
                Menampilkan <span class="font-bold text-[#4A2E2A]">{{ $ingredients->firstItem() }}&ndash;{{ $ingredients->lastItem() }}</span>
                dari <span class="font-bold text-[#4A2E2A]">{{ $ingredients->total() }}</span> bahan
            </p>
            {{ $ingredients->links('vendor.pagination.warton') }}
        </div>
    @endif
</section>
@endsection