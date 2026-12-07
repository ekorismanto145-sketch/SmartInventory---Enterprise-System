@extends('layouts.app')

@section('title', 'Insight AI — SmartInventory')

@section('content')
<style>
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .ai-card-animate {
        opacity: 0;
        animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>
<div class="space-y-6">
    {{-- Hero Banner AI --}}
    <div class="rounded-2xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-700 dark:from-indigo-950 dark:via-slate-900 dark:to-violet-950 p-6 text-white shadow-lg shadow-indigo-500/20 dark:shadow-slate-950/70 border border-indigo-500/30 dark:border-indigo-800/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-white/15 text-xs font-semibold tracking-wide">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>AI Analytics Engine Aktif</span>
            </div>
            <h1 class="text-2xl font-bold flex items-center gap-2 pt-1">
                <i data-lucide="sparkles" class="w-6 h-6 text-amber-300"></i>
                <span>Insight AI Inventaris</span>
            </h1>
            <p class="text-sm text-indigo-100 dark:text-slate-300">
                Ditemukan <strong>{{ count($aiInsights) }}</strong> rekomendasi cerdas dari analisis stok, margin, dan kategori produk Anda.
            </p>
        </div>

        <button id="run-ai-btn" type="button"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white text-indigo-700 hover:bg-indigo-50 text-sm font-bold shadow-sm transition shrink-0">
            <i data-lucide="sparkles" class="w-4 h-4"></i>
            <span id="run-ai-label">Analisis AI</span>
        </button>
    </div>

    <div id="ai-empty" class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/60 p-10 text-center space-y-2">
        <div class="mx-auto w-12 h-12 rounded-full bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
            <i data-lucide="sparkles" class="w-6 h-6"></i>
        </div>
        <h2 class="text-base font-bold text-slate-900 dark:text-white">Siap Menganalisis Inventaris</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400">Klik tombol <strong>Analisis AI</strong> di atas untuk melihat hasil analisis stok, penjualan, dan rekomendasi cerdas.</p>
    </div>

    <div id="ai-loading" class="hidden rounded-xl border border-indigo-200 dark:border-indigo-800 bg-indigo-50/70 dark:bg-indigo-950/40 p-6 text-center">
        <div class="inline-flex items-center gap-2 text-indigo-700 dark:text-indigo-300 text-sm font-semibold">
            <i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i>
            <span>AI sedang menganalisis data inventaris...</span>
        </div>
    </div>

    <div id="ai-cards" class="hidden grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach ($aiInsights as $index => $insight)
            @php
                $style = match($insight['type']) {
                    'warning' => [
                        'card' => 'border-rose-200 dark:border-rose-800/80 bg-white dark:bg-slate-800',
                        'badge' => 'bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300',
                        'icon' => 'alert-triangle',
                        'label' => 'Perlu Tindakan',
                    ],
                    'success' => [
                        'card' => 'border-emerald-200 dark:border-emerald-800/80 bg-white dark:bg-slate-800',
                        'badge' => 'bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300',
                        'icon' => 'check-circle-2',
                        'label' => 'Optimal',
                    ],
                    'info' => [
                        'card' => 'border-indigo-200 dark:border-indigo-800/80 bg-white dark:bg-slate-800',
                        'badge' => 'bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300',
                        'icon' => 'trending-up',
                        'label' => 'Peluang',
                    ],
                    default => [
                        'card' => 'border-amber-200 dark:border-amber-800/80 bg-white dark:bg-slate-800',
                        'badge' => 'bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300',
                        'icon' => 'package-check',
                        'label' => 'Perhatian',
                    ],
                };
            @endphp
            <div class="ai-card-animate rounded-2xl border p-5 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60 hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col justify-between {{ $style['card'] }}"
                 style="animation-delay: {{ $index * 120 }}ms;">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $style['badge'] }}">
                            <i data-lucide="{{ $style['icon'] }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $style['label'] }}</span>
                        </span>
                    </div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white mb-1.5">{{ $insight['title'] }}</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $insight['message'] }}</p>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <button type="button" onclick="toggleDetail({{ $index }})"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900 text-xs font-semibold transition">
                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                        <span>Lihat Analisis</span>
                    </button>

                    <a href="{{ route('products.index', ['tab' => 'stok', 'kritis' => $insight['type'] === 'warning' ? 1 : null]) }}"
                       class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                        <span>Buka Stok</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

                <div id="detail-{{ $index }}" class="hidden mt-3 p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 space-y-1">
                    <p class="font-semibold text-slate-800 dark:text-slate-100">Solusi & Rekomendasi Tindakan:</p>
                    <p>{{ $insight['solution'] ?? 'Lakukan evaluasi berkala pada data stok dan harga produk.' }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleDetail(index) {
        const el = document.getElementById('detail-' + index);
        if (el) el.classList.toggle('hidden');
    }

    document.getElementById('run-ai-btn')?.addEventListener('click', () => {
        const empty = document.getElementById('ai-empty');
        const loading = document.getElementById('ai-loading');
        const cards = document.getElementById('ai-cards');
        const label = document.getElementById('run-ai-label');

        empty?.classList.add('hidden');
        cards?.classList.add('hidden');
        loading?.classList.remove('hidden');

        setTimeout(() => {
            loading?.classList.add('hidden');
            cards?.classList.remove('hidden');
            if (label) label.textContent = 'Analisis Ulang AI';
        }, 700);
    });
</script>
@endpush
