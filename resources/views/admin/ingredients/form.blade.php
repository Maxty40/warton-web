@extends('layouts.admin')

@php
    $isEdit = $ingredient->exists;
@endphp

@section('title', ($isEdit ? 'Edit Bahan Baku' : 'Tambah Bahan Baku') . ' - Admin WartOn')
@section('page_title', $isEdit ? 'Edit Bahan Baku' : 'Tambah Bahan Baku')
@section('page_icon')
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
    </svg>
@endsection

@section('content')
<div class="max-w-2xl space-y-5 anim-fade-up">
    <a href="{{ route('admin.ingredients.index') }}"
       class="inline-flex items-center gap-2 text-sm font-bold text-[#5B3732] hover:text-[#8D4B55] transition">
        <span>&larr;</span>
        <span>Kembali ke Stok Bahan</span>
    </a>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.ingredients.update', $ingredient) : route('admin.ingredients.store') }}"
        enctype="multipart/form-data"
        data-confirm-type="{{ $isEdit ? 'edit' : 'create' }}"
        data-confirm-title="{{ $isEdit ? 'Konfirmasi Perubahan Bahan' : 'Konfirmasi Tambah Bahan' }}"
        data-confirm-message="{{ $isEdit ? 'Apakah Anda yakin ingin menyimpan perubahan data stok bahan ini?' : 'Apakah data bahan baku baru sudah sesuai dan siap disimpan?' }}"
        data-confirm-ok="{{ $isEdit ? 'Ya, Perbarui' : 'Ya, Simpan' }}"
        data-confirm-cancel="Cek Lagi"
        class="rounded-2xl border border-[#EFE5DB] bg-white p-6 sm:p-8 shadow-[0_8px_24px_-16px_rgba(91,55,50,0.2)] space-y-5"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="pb-4 border-b border-[#F3EAE2]">
            <h2 class="text-xl font-extrabold text-[#4A2E2A]">{{ $isEdit ? 'Perbarui Data Bahan Baku' : 'Tambah Bahan Baku Baru' }}</h2>
            <p class="text-xs sm:text-sm text-[#7B6059] mt-1">Status Aman, Menipis, dan Habis dihitung otomatis berdasarkan stok saat ini dan batas minimal.</p>
        </div>

        @if($errors->any())
            <div class="rounded-xl bg-[#FDE8E8] border border-[#F8C8C8] px-4 py-3 text-sm text-[#B91C1C] space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Nama Bahan *</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $ingredient->name) }}"
                    required
                    placeholder="Contoh: Beras, Ayam, Cabai Merah"
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
            </div>

            <div>
                <label for="category" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Kategori Bahan *</label>
                <input
                    id="category"
                    type="text"
                    name="category"
                    list="ingredient-categories"
                    value="{{ old('category', $ingredient->category) }}"
                    required
                    placeholder="Contoh: Protein / Sayuran"
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
                <datalist id="ingredient-categories">
                    <option value="Karbohidrat">
                    <option value="Protein">
                    <option value="Sayuran">
                    <option value="Bumbu">
                    <option value="Lainnya">
                </datalist>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="current_stock" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Stok Saat Ini *</label>
                <input
                    id="current_stock"
                    type="number"
                    name="current_stock"
                    step="0.01"
                    min="0"
                    value="{{ old('current_stock', $ingredient->current_stock) }}"
                    required
                    placeholder="0"
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
            </div>

            <div>
                <label for="unit" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Satuan *</label>
                <input
                    id="unit"
                    type="text"
                    name="unit"
                    list="unit-suggestions"
                    value="{{ old('unit', $ingredient->unit) }}"
                    required
                    placeholder="kg / liter / pcs"
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
                <datalist id="unit-suggestions">
                    <option value="kg">
                    <option value="gram">
                    <option value="liter">
                    <option value="ml">
                    <option value="pcs">
                    <option value="ikat">
                    <option value="bungkus">
                    <option value="butir">
                    <option value="papan">
                </datalist>
            </div>

            <div>
                <label for="min_stock" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Batas Minimal *</label>
                <input
                    id="min_stock"
                    type="number"
                    name="min_stock"
                    step="0.01"
                    min="0"
                    value="{{ old('min_stock', $ingredient->min_stock) }}"
                    required
                    placeholder="1"
                    class="w-full rounded-xl border border-[#E5D7C9] bg-[#FFFDFA] px-4 py-2.5 text-sm text-[#4A2E2A] focus:border-[#8D4B55] focus:outline-none focus:ring-2 focus:ring-[#8D4B55]/20 transition"
                >
            </div>
        </div>

        <div>
            <label for="image" class="block text-sm font-bold text-[#4A2E2A] mb-1.5">Foto Bahan — Opsional (JPG/PNG/WEBP, maks. 10 MB)</label>
            <input
                id="image"
                type="file"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm text-[#6B504A] file:mr-4 file:rounded-xl file:border-0 file:bg-[#FAF2E8] file:px-4 file:py-2 file:text-xs file:font-bold file:text-[#5B3732] hover:file:bg-[#8D4B55] hover:file:text-white transition"
            >

            <div class="mt-3 flex flex-wrap items-center gap-4">
                <img
                    id="ingredient-image-preview"
                    src="{{ $isEdit && $ingredient->image && file_exists(public_path($ingredient->image)) ? asset($ingredient->image) : '' }}"
                    alt="Preview foto bahan"
                    class="h-24 w-28 rounded-xl object-cover border border-[#EADBCC] {{ $isEdit && $ingredient->image && file_exists(public_path($ingredient->image)) ? '' : 'hidden' }}"
                >

                @if($isEdit && $ingredient->image)
                    <label class="flex items-center gap-2 text-xs font-bold text-[#B91C1C] cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-[#E5D7C9] text-[#B91C1C] focus:ring-[#B91C1C]">
                        <span>Hapus foto saat ini</span>
                    </label>
                @endif
            </div>
        </div>

        <div class="rounded-xl bg-[#FAF2E8] border border-[#EFE5DB] px-4 py-3 text-xs text-[#6B504A] leading-relaxed">
            <strong class="text-[#4A2E2A]">Aturan Status Otomatis:</strong>
            Stok <span class="font-bold text-[#B91C1C]">0</span> = Habis &middot;
            Stok <span class="font-bold text-[#B26A00]">&le; Batas Minimal</span> = Menipis &middot;
            Stok <span class="font-bold text-[#2E7D32]">&gt; Batas Minimal</span> = Aman.
        </div>

        <div class="pt-4 border-t border-[#F3EAE2] flex items-center justify-end gap-3">
            <a href="{{ route('admin.ingredients.index') }}"
               class="rounded-full border border-[#E5D7C9] bg-white hover:bg-[#FAF5EE] px-5 py-2.5 text-sm font-bold text-[#5B3732] transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-full bg-[#8D4B55] hover:bg-[#763C45] active:scale-[0.98] px-6 py-2.5 text-sm font-bold text-white shadow-[0_8px_18px_-8px_rgba(141,75,85,0.65)] transition cursor-pointer">
                {{ $isEdit ? 'Perbarui Bahan' : 'Simpan Bahan' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const ingInput = document.getElementById('image');
    const ingPreview = document.getElementById('ingredient-image-preview');
    ingInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        ingPreview.src = URL.createObjectURL(file);
        ingPreview.classList.remove('hidden');
    });
</script>
@endpush