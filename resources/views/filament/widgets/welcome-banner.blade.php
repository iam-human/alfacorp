@php
    $user = auth()->user();
@endphp

<x-filament-widgets::widget>
    <div class="relative overflow-hidden rounded-2xl bg-slate-900 p-6 sm:p-8 text-white shadow-md ring-1 ring-white/10">
        {{-- Subtle corporate ambient glow --}}
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full opacity-25 blur-3xl"
             style="background: radial-gradient(circle, #02bbff, transparent 70%);"></div>
        <div class="pointer-events-none absolute -bottom-20 left-1/3 h-56 w-56 rounded-full opacity-15 blur-3xl"
             style="background: radial-gradient(circle, #0099d6, transparent 70%);"></div>

        <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-sky-300 ring-1 ring-inset ring-white/15">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sistem CMS Aktif · {{ now()->translatedFormat('d M Y') }}
                </div>

                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                    Selamat Datang, {{ $user?->name ?? 'Administrator' }}
                </h2>

                <p class="text-sm text-slate-300 leading-relaxed">
                    Kelola konten landing page, layanan, portfolio, artikel blog, dan pesan masuk AlfaCorp secara terpusat dan real-time.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ \App\Filament\Resources\HeroResource::getUrl('index') }}"
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5"
                   style="background: linear-gradient(135deg, #02bbff, #0099d6);">
                    <x-heroicon-o-photo class="h-4 w-4" />
                    <span>Kelola Hero</span>
                </a>

                <a href="{{ \App\Filament\Resources\BlogResource::getUrl('create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-xs sm:text-sm font-semibold text-white ring-1 ring-inset ring-white/15 transition hover:bg-white/20">
                    <x-heroicon-o-plus class="h-4 w-4" />
                    <span>Tulis Artikel</span>
                </a>

                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-xl bg-white/5 px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-200 ring-1 ring-inset ring-white/10 transition hover:bg-white/15 hover:text-white">
                    <x-heroicon-o-globe-alt class="h-4 w-4" />
                    <span>Buka Landing Page</span>
                </a>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
