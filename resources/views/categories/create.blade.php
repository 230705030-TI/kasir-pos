@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
    <div class="mb-7">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Tambah Kategori</h1>
        <p class="text-xs text-slate-400 mt-1">
            Dashboard <span class="mx-1">/</span> Kategori <span class="mx-1">/</span>
            <span class="text-slate-700 font-medium">Tambah</span>
        </p>
    </div>
  <div class="max-w-xl bg-white rounded-2xl border border-slate-100 shadow-[0_1px_3px_rgba(15,23,42,0.03)] p-6 sm:p-8">
        <form action="{{ route('categories.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Contoh: Pemrograman Web"
                       class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm focus:border-violet-500 focus:ring-2 
focus:ring-violet-100 focus:outline-none">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="description" class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi (Opsional)</label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Penjelasan singkat tentang kategori buku..."
                          class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm focus:border-violet-500 focus:ring-2 
focus:ring-violet-100 focus:outline-none">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium transition">
                    Simpan Kategori
                </button>
                <a href="{{ route('categories.index') }}"
                   class="px-5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection