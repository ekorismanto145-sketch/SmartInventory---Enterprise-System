@extends('layouts.app')

@section('title', 'Login — SmartInventory')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-1 flex items-center gap-2">
        <i data-lucide="log-in" class="w-6 h-6 text-indigo-600 dark:text-indigo-400"></i>
        <span>Login</span>
    </h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Masuk untuk mengelola inventaris barang.</p>

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-200">
                <input type="checkbox" name="remember" class="rounded border-slate-300 dark:border-slate-600 text-indigo-600">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
            Masuk
        </button>
    </form>
</div>
@endsection
