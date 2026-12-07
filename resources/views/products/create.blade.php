@extends('layouts.app')

@section('title', 'Tambah Barang — SmartInventory')

@section('content')
<div class="max-w-2xl mx-auto bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900 dark:text-white">Tambah Barang Baru</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Isi detail produk yang akan ditambahkan ke inventaris.</p>
    </div>

    <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
        @csrf
        @include('products._form')

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('products.index', ['tab' => 'stok']) }}" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700">
                Batal
            </a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                Simpan Barang
            </button>
        </div>
    </form>
</div>
@endsection
