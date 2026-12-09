@extends('layouts.app')

@section('title', $portfolio->title)

@section('content')
<!-- Hero Banner -->
<section class="text-white pt-40 lg:pt-48 pb-20 relative overflow-hidden">
    <img src="/images/header_bg.jpg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Hero Background">
    <div class="absolute inset-0 bg-[#02bbff]/90 mix-blend-multiply z-0"></div>
    <div class="absolute inset-0 bg-slate-900/60 z-0"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center justify-between gap-6 md:gap-0 mt-8 md:mt-0 text-center md:text-left">
        <div>
            <span class="inline-block bg-white/20 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold tracking-wider mb-3 uppercase text-white shadow-sm">{{ $portfolio->category->name }}</span>
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-heading font-black text-white drop-shadow-sm tracking-tight">{{ $portfolio->title }}</h1>
        </div>
        <div class="flex items-center gap-2 text-white/90 font-semibold text-sm sm:text-base relative z-10 bg-white/10 px-5 py-2.5 rounded-2xl backdrop-blur-md border border-white/20 shadow-lg">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span class="text-white/50">/</span>
            <span class="font-bold text-white">{{ $portfolio->title }}</span>
        </div>
    </div>
</section>

<!-- Project Content -->
<section class="py-20 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                @if($portfolio->thumbnail_url)
                    <div class="mb-8 rounded-2xl overflow-hidden shadow-lg border border-slate-100 dark:border-gray-800">
                        <img src="{{ $portfolio->thumbnail_url }}" alt="{{ $portfolio->title }}" class="w-full h-auto">
                    </div>
                @endif

                {{-- Deskripsi Singkat --}}
                @if($portfolio->short_description)
                    <div class="mb-10 rounded-2xl bg-sky-50/80 dark:bg-sky-950/30 border border-sky-100 dark:border-sky-900/50 p-6">
                        <span class="text-xs font-bold uppercase tracking-widest text-primary block mb-2">Ringkasan Proyek</span>
                        <p class="text-base sm:text-lg text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                            {{ $portfolio->short_description }}
                        </p>
                    </div>
                @endif

                @if($portfolio->images->count() > 0)
                    @php
                        $slides = $portfolio->images->map(fn ($img) => [
                            'url' => $img->image_url,
                            'caption' => $img->caption ?? $portfolio->title,
                        ])->values();
                    @endphp
                    <div class="mb-12"
                         x-data="{
                             slides: @js($slides),
                             current: 0,
                             touchStartX: 0,
                             imgModal: false,
                             next() { this.current = (this.current + 1) % this.slides.length },
                             prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length },
                             onTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX },
                             onTouchEnd(e) {
                                 const diff = e.changedTouches[0].screenX - this.touchStartX;
                                 if (Math.abs(diff) > 40) { diff < 0 ? this.next() : this.prev(); }
                             }
                         }"
                         @keydown.window.arrow-right="next()"
                         @keydown.window.arrow-left="prev()">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-slate-900 dark:text-white">Hasil Project &amp; Screenshot Halaman</h2>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Geser atau klik panah untuk melihat tampilan setiap halaman.</p>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-slate-100 dark:bg-gray-800 px-3.5 py-1 text-xs font-bold text-slate-700 dark:text-slate-200"
                                  x-text="(current + 1) + ' / ' + slides.length"></span>
                        </div>

                        {{-- Main Interactive Slider --}}
                        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-gray-800 bg-slate-100 dark:bg-gray-900 shadow-lg select-none"
                             @touchstart="onTouchStart($event)"
                             @touchend="onTouchEnd($event)">
                            <div class="flex transition-transform duration-500 ease-out"
                                 :style="'transform: translateX(-' + (current * 100) + '%)'">
                                <template x-for="(slide, idx) in slides" :key="idx">
                                    <div class="w-full flex-shrink-0 relative group cursor-pointer" @click="imgModal = true">
                                        <img :src="slide.url" :alt="slide.caption" class="w-full aspect-[16/10] object-cover">
                                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/85 via-slate-950/40 to-transparent p-5 sm:p-6">
                                            <p class="text-white font-semibold text-sm sm:text-base" x-text="slide.caption"></p>
                                        </div>
                                        <div class="absolute top-4 right-4 bg-black/50 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-1.5">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                            Perbesar
                                        </div>
                                    </div>
                                </template>
                            </div>

                            {{-- Prev / Next Buttons --}}
                            <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 dark:bg-gray-900/90 text-slate-800 dark:text-white shadow-lg hover:bg-primary hover:text-white transition flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" aria-label="Slide berikutnya"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 dark:bg-gray-900/90 text-slate-800 dark:text-white shadow-lg hover:bg-primary hover:text-white transition flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>

                        {{-- Thumbnail Strip --}}
                        <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                            <template x-for="(slide, idx) in slides" :key="idx">
                                <button type="button" @click="current = idx"
                                        class="flex-shrink-0 w-24 sm:w-28 rounded-xl overflow-hidden border-2 transition-all"
                                        :class="current === idx ? 'border-primary ring-2 ring-primary/30 scale-[1.02]' : 'border-transparent opacity-60 hover:opacity-100'">
                                    <img :src="slide.url" :alt="slide.caption" class="w-full aspect-[16/10] object-cover">
                                </button>
                            </template>
                        </div>

                        {{-- Lightbox Modal --}}
                        <div x-show="imgModal" x-transition.opacity.duration.300ms style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4">
                            <button type="button" @click="imgModal = false" class="absolute top-6 right-6 text-white/70 hover:text-white">
                                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <div class="max-w-5xl w-full flex flex-col items-center" @click.away="imgModal = false">
                                <img :src="slides[current]?.url" class="max-h-[80vh] rounded-lg shadow-2xl object-contain">
                                <p x-text="slides[current]?.caption" class="text-white mt-4 text-center text-lg"></p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($portfolio->full_description)
                    <h3 class="text-2xl font-heading font-bold mb-4 text-slate-900 dark:text-white">Detail Pengembangan</h3>
                    <div class="prose prose-lg prose-slate dark:prose-invert max-w-none mb-12">
                        {!! $portfolio->full_description !!}
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div>
                <div class="bg-surface-alt dark:bg-gray-900 rounded-2xl p-8 border border-slate-100 dark:border-gray-800 sticky top-28">
                    <h3 class="text-xl font-heading font-bold mb-6 text-slate-900 dark:text-white border-b border-border dark:border-gray-800 pb-4">Informasi Proyek</h3>
                    
                    <div class="space-y-6">
                        @if($portfolio->client_name)
                        <div>
                            <span class="text-sm text-neutral-500 dark:text-slate-400 block mb-1">Klien</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $portfolio->client_name }}</span>
                        </div>
                        @endif
                        
                        <div>
                            <span class="text-sm text-neutral-500 dark:text-slate-400 block mb-1">Kategori</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $portfolio->category->name }}</span>
                        </div>
                        
                        @if($portfolio->project_date)
                        <div>
                            <span class="text-sm text-neutral-500 dark:text-slate-400 block mb-1">Tanggal Selesai</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $portfolio->project_date->format('d F Y') }}</span>
                        </div>
                        @endif
                        
                        @if($portfolio->project_url)
                        <div class="pt-4 border-t border-border dark:border-gray-800 mt-6">
                            <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-full border-2 border-primary text-primary dark:text-slate-200 hover:bg-primary hover:text-white dark:hover:text-white transition-colors py-3 rounded-xl font-semibold">
                                Kunjungi Website
                                <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($relatedPortfolios->count() > 0)
<!-- Related Projects -->
<section class="py-20 bg-surface-alt dark:bg-gray-950/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-3xl font-heading font-bold mb-10 text-center text-slate-900 dark:text-white">Proyek Serupa</h3>
        <div class="flex flex-wrap justify-center gap-8">
            @foreach($relatedPortfolios as $related)
                <div class="w-full max-w-[380px] sm:max-w-none sm:w-[calc(50%-1rem)] md:w-[calc(33.333%-1.35rem)] group bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-slate-100 dark:border-gray-800 overflow-hidden hover:shadow-md transition-all">
                    <div class="relative overflow-hidden aspect-[4/3]">
                        <img src="{{ $related->thumbnail_url ?: 'https://placehold.co/800x600/e2e8f0/475569?text=Portfolio' }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <span class="bg-primary/10 text-primary text-xs font-medium px-3 py-1 rounded-full mb-3 inline-block">
                            {{ $related->category->name }}
                        </span>
                        <h4 class="text-xl font-heading font-bold mb-2 text-slate-900 dark:text-white group-hover:text-primary transition-colors">
                            <a href="{{ route('portfolio.detail', $related->slug) }}">{{ $related->title }}</a>
                        </h4>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
