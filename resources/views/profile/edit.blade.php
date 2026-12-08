@extends('layouts.app')

@section('title', 'Profil Saya — SmartInventory')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i data-lucide="user-circle" class="w-6 h-6 text-indigo-600 dark:text-indigo-400"></i>
            <span>Profil Saya</span>
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Kelola nama tampilan dan foto profil Anda.</p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 space-y-6">
        {{-- Preview & Hapus Foto --}}
        <div class="flex flex-col sm:flex-row items-center gap-5 pb-5 border-b border-slate-200 dark:border-slate-700">
            @if ($user->avatar)
                <img src="{{ str_starts_with($user->avatar, 'data:') ? $user->avatar : asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                     class="w-20 h-20 rounded-full object-cover border-2 border-indigo-500 shadow-sm">
            @else
                <div class="w-20 h-20 rounded-full bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 flex items-center justify-center text-2xl font-bold border-2 border-indigo-200 dark:border-indigo-800">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif

            <div class="text-center sm:text-left space-y-2">
                <div>
                    <p class="font-bold text-slate-900 dark:text-white">{{ $user->name }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $user->email }} &bull; <span class="uppercase font-semibold">{{ $user->role }}</span></p>
                </div>

                @if ($user->avatar)
                    <form action="{{ route('profile.avatar.destroy') }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus foto profil?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 hover:bg-rose-200 dark:hover:bg-rose-900 transition">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            <span>Hapus Foto</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Form Update Nama & Upload/Ubah Foto --}}
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">
                    {{ $user->avatar ? 'Ubah Foto Profil' : 'Upload Foto Profil' }}
                    <span class="text-xs text-slate-400">(JPG, PNG, WEBP, maks. 2MB)</span>
                </label>
                <input type="file" name="avatar" accept="image/*"
                    class="w-full text-sm text-slate-800 dark:text-slate-100 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 p-1.5 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
