@extends('layouts.admin')

@php
    $isEdit = $menu->exists;
@endphp

@section('title', ($isEdit ? 'Edit Menu' : 'Tambah Menu') . ' - Admin WartOn')
@section('page_title', $isEdit ? 'Edit Menu' : 'Tambah Menu')
@section('page_icon')
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v6a2 2 0 01-2 2H6a2 2 0 01-2-2V3m2 8v10M18 3c-1.5 2-2 4.5-2 7v2h2v9"/>
    </svg>
@endsection

@section('content')
<div class="max-w-3xl space-y-5 anim-fade-up">
    <a href="{{ route('admin.menus.index') }}"
       class="inline-flex items-center gap-2 text-sm font-bold text-[#5B3732] hover:text-[#8D4B55] transition">
        <span>&larr;</span>
        <span>Kembali ke Manajemen Menu</span>
    </a>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.menus.update', $menu) : route('admin.menus.store') }}"
        enctype="multipart/form-data"
        data-confirm-type="{{ $isEdit ? 'edit' : 'create' }}"
        data-confirm-title="{{ $isEdit ? 'Konfirmasi Perubahan Menu' : 'Konfirmasi Tambah Menu' }}"
        data-confirm-message="{{ $isEdit ? 'Apakah Anda yakin ingin menyimpan perubahan pada menu ini?' : 'Apakah data menu baru sudah sesuai dan siap ditambahkan ke katalog?' }}"
        data-confirm-ok="{{ $isEdit ? 'Ya, Perbarui' : 'Ya, Simpan' }}"
        data-confirm-cancel="Cek Lagi"
        class="rounded-2xl border border-[#EFE5DB] bg-white p-6 sm:p-8 shadow-[0_8px_24px_-16px_rgba(91,55,50,0.2)] space-y-5"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="pb-4 border-b border-[#F3EAE2]">
            <h2 class="text-xl font-extrabold text-[#4A2E2A]">{{ $isEdit ? 'Perbarui Informasi Menu' : 'Tambah Menu Baru' }}</h2>
            <p class="text-xs sm:text-sm text-[#7B6059] mt-1">Isi detail menu di bawah dengan lengkap. Kolom bertanda * wajib diisi.</p>
        </div>

        @if($errors->any())
            <div class="rounded-xl bg-[#FDE8E8] border border-[#F8C8C8] px-4 py-3 text-sm text-[#B91C1C] space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Nama Menu *</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $menu->name) }}"
                    required
                    placeholder="Contoh: Ayam Goreng Serundeng"
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
            </div>

            <div>
                <label for="category_id" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Kategori *</label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $menu->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="price" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Harga (Rp) — Opsional</label>
                <input
                    id="price"
                    type="number"
                    name="price"
                    min="0"
                    step="500"
                    value="{{ old('price', $menu->price) }}"
                    placeholder="Kosongkan jika Harga Menyusul"
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
            </div>

            <div>
                <label for="status" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Status Ketersediaan *</label>
                <select
                    id="status"
                    name="status"
                    required
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
                    <option value="tersedia" @selected(old('status', $menu->status ?: 'tersedia') === 'tersedia')>Tersedia</option>
                    <option value="menipis" @selected(old('status', $menu->status) === 'menipis')>Stok Menipis</option>
                    <option value="habis" @selected(old('status', $menu->status) === 'habis')>Habis</option>
                </select>
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Deskripsi Singkat</label>
            <textarea
                id="description"
                name="description"
                rows="3"
                placeholder="Jelaskan cita rasa atau isian menu (opsional)..."
                class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
            >{{ old('description', $menu->description) }}</textarea>
        </div>

        <div>
            <label for="image" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Foto Menu (JPG/PNG/WEBP, maks. 10 MB)</label>
            <input
                id="image"
                type="file"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm text-[#6B504A] file:mr-4 file:rounded-xl file:border-0 file:bg-[#FAF2E8] file:px-4 file:py-2 file:text-xs file:font-bold file:text-[#5B3732] hover:file:bg-[#8D4B55] hover:file:text-white transition"
            >

            <div class="mt-3 flex flex-wrap items-center gap-4">
                <img
                    id="image-preview"
                    src="{{ $isEdit && $menu->image && file_exists(public_path($menu->image)) ? asset($menu->image) : '' }}"
                    alt="Preview foto menu"
                    class="h-28 w-40 rounded-xl object-cover border border-[#EADBCC] {{ $isEdit && $menu->image && file_exists(public_path($menu->image)) ? '' : 'hidden' }}"
                >

                @if($isEdit && $menu->image)
                    <label class="flex items-center gap-2 text-xs font-bold text-[#B91C1C] cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-[#E5D7C9] text-[#B91C1C] focus:ring-[#B91C1C]">
                        <span>Hapus foto saat ini</span>
                    </label>
                @endif
            </div>
        </div>

        <div class="pt-1">
            <label class="flex items-center gap-2.5 text-sm font-semibold text-[#4A2E2A] cursor-pointer">
                <input
                    type="checkbox"
                    name="is_featured"
                    value="1"
                    @checked($errors->any() ? (bool) old('is_featured') : ($isEdit ? $menu->is_featured : false))
                    class="rounded border-[#E5D7C9] text-[#8D4B55] focus:ring-[#8D4B55]"
                >
                <span>Tampilkan di Menu Favorit (Beranda)</span>
            </label>
        </div>

        <div class="pt-4 border-t border-[#F3EAE2] flex items-center justify-end gap-3">
            <a href="{{ route('admin.menus.index') }}"
               class="rounded-full border border-[#E5D7C9] bg-white hover:bg-[#FAF5EE] px-5 py-2.5 text-sm font-bold text-[#5B3732] transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-full bg-[#8D4B55] hover:bg-[#763C45] active:scale-[0.98] px-6 py-2.5 text-sm font-bold text-white shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)] transition cursor-pointer">
                {{ $isEdit ? 'Perbarui Menu' : 'Simpan Menu' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const input = document.getElementById('image');
    const preview = document.getElementById('image-preview');
    input?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    });
</script>
@endpush