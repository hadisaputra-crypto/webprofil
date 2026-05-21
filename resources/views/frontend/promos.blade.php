@extends('layouts.app')

@section('title', 'Promo Penerbitan Buku - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-20">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                Promo Bulan Ini
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Promo & Diskon Eksklusif Penerbitan & Cetak Buku
            </p>
        </div>

        <!-- Promo List -->
        <div class="space-y-8 max-w-5xl mx-auto">
            @forelse($promos as $promo)
                <div class="bg-gradient-to-r from-primary-900 via-primary-800 to-indigo-950 rounded-3xl p-8 md:p-12 relative overflow-hidden shadow-2xl border border-primary-800 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="absolute -right-24 -bottom-24 w-96 h-96 bg-secondary-500/10 rounded-full blur-3xl"></div>
                    
                    <div class="space-y-6 relative z-10 text-left max-w-2xl">
                        <span class="inline-block bg-secondary-500 text-slate-900 text-xs font-extrabold px-4 py-2 rounded-full tracking-wider uppercase">
                            PROMO TERBARU
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-extrabold font-outfit text-white leading-tight">
                            {{ $promo->title }}
                        </h3>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            {{ $promo->description }}
                        </p>
                        <div class="flex items-center space-x-4">
                            @if($promo->promo_code)
                                <div class="bg-white/10 border border-white/20 px-4 py-2 flex items-center space-x-2 rounded-xl">
                                    <span class="text-xs text-slate-300 uppercase">Kode:</span>
                                    <span class="text-sm font-extrabold text-secondary-400 tracking-wider">{{ $promo->promo_code }}</span>
                                </div>
                            @endif
                            @if($promo->end_date)
                                <p class="text-xs text-slate-400">Berlaku sampai: <strong class="text-slate-200">{{ $promo->end_date->format('d M Y') }}</strong></p>
                            @endif
                        </div>
                    </div>

                    <div class="relative z-10 flex-shrink-0">
                        <a href="{{ route('promo.show', $promo->slug) }}" 
                           class="px-8 py-4 bg-secondary-500 hover:bg-secondary-600 text-slate-900 font-extrabold rounded-2xl shadow-lg transform hover:-translate-y-0.5 transition-all text-base block text-center">
                            Detail Promo
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-dark-900 p-12 rounded-3xl border border-slate-100 dark:border-dark-800 text-center shadow-soft">
                    <i class="fa-solid fa-megaphone text-4xl text-slate-300 dark:text-slate-700 mb-4 block"></i>
                    <p class="text-slate-500">Belum ada promo aktif saat ini.</p>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection
