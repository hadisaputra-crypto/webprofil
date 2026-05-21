@extends('layouts.app')

@section('title', $promo->title . ' - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center space-y-4 mb-16">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white leading-tight">
                {{ $promo->title }}
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Detail Penawaran Khusus
            </p>
        </div>

        <!-- Main Card Content -->
        <div class="bg-white dark:bg-dark-900 rounded-3xl p-8 md:p-12 border border-slate-100 dark:border-dark-800 shadow-premium space-y-8">
            @if($promo->image)
                <img src="{{ asset('storage/' . $promo->image) }}" alt="{{ $promo->title }}" class="w-full h-80 object-cover rounded-2xl shadow-soft">
            @endif

            <div class="flex flex-wrap gap-4 border-b border-slate-100 dark:border-dark-800 pb-6 text-sm">
                @if($promo->promo_code)
                    <div class="bg-slate-50 dark:bg-dark-950 px-4 py-2.5 rounded-xl border border-slate-100 dark:border-dark-800">
                        <span class="text-slate-400">Kode Promo:</span>
                        <strong class="text-primary-600 dark:text-primary-400 ml-1 uppercase tracking-wider">{{ $promo->promo_code }}</strong>
                    </div>
                @endif
                @if($promo->discount_percent)
                    <div class="bg-slate-50 dark:bg-dark-950 px-4 py-2.5 rounded-xl border border-slate-100 dark:border-dark-800">
                        <span class="text-slate-400">Diskon:</span>
                        <strong class="text-secondary-600 ml-1">{{ $promo->discount_percent }}%</strong>
                    </div>
                @endif
                @if($promo->end_date)
                    <div class="bg-slate-50 dark:bg-dark-950 px-4 py-2.5 rounded-xl border border-slate-100 dark:border-dark-800">
                        <span class="text-slate-400">Batas Waktu:</span>
                        <strong class="text-slate-800 dark:text-slate-200 ml-1">{{ $promo->end_date->format('d M Y') }}</strong>
                    </div>
                @endif
            </div>

            <div class="prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 leading-relaxed space-y-6">
                {!! $promo->content !!}
            </div>

            <div class="pt-6 border-t border-slate-200 dark:border-dark-800 flex justify-center">
                <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}?text=Halo%20NasMedia%2C%20saya%20tertarik%20mengambil%20promo%3A%20{{ urlencode($promo->title) }}%20(Kode%3A%20{{ $promo->promo_code }})" 
                   target="_blank" 
                   class="flex items-center space-x-3 px-8 py-4 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-2xl shadow-premium transform hover:-translate-y-0.5 transition-all text-base">
                    <i class="fa-brands fa-whatsapp text-2xl"></i>
                    <span>Klaim Promo via WhatsApp</span>
                </a>
            </div>
        </div>
        
    </div>
</section>
@endsection
