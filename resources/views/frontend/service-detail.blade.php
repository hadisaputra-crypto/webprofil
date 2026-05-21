@extends('layouts.app')

@section('title', $service->title . ' - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center space-y-4 mb-16">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                {{ $service->title }}
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Detail Layanan Penerbitan
            </p>
        </div>

        <!-- Main Card Content -->
        <div class="bg-white dark:bg-dark-900 rounded-3xl p-8 md:p-12 border border-slate-100 dark:border-dark-800 shadow-premium space-y-8">
            @if($service->image)
                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-full h-80 object-cover rounded-2xl shadow-soft">
            @endif
            <div class="prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 leading-relaxed space-y-6">
                {!! $service->description !!}
            </div>

            <div class="pt-6 border-t border-slate-200 dark:border-dark-800 flex justify-center">
                <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}?text=Halo%20NasMedia%2C%20saya%20tertarik%20dengan%20layanan%3A%20{{ urlencode($service->title) }}" 
                   target="_blank" 
                   class="flex items-center space-x-3 px-8 py-4 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-2xl shadow-premium transform hover:-translate-y-0.5 transition-all text-base">
                    <i class="fa-brands fa-whatsapp text-2xl"></i>
                    <span>Tanyakan Layanan via WhatsApp</span>
                </a>
            </div>
        </div>
        
    </div>
</section>
@endsection
