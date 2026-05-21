@extends('layouts.app')

@section('title', 'Layanan Penerbitan Kami - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-20">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                Layanan Kami
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Solusi Profesional untuk Setiap Naskah Buku Anda
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
            <div class="group bg-white dark:bg-dark-900 p-8 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-primary-100 dark:bg-primary-950/60 text-primary-600 dark:text-primary-400 flex items-center justify-center mb-6 group-hover:bg-primary-600 group-hover:text-white transition-all duration-300 shadow-sm">
                        @if($service->icon === 'book-open')
                            <i class="fa-solid fa-book-open text-xl"></i>
                        @elseif($service->icon === 'pencil-square')
                            <i class="fa-solid fa-pen-to-square text-xl"></i>
                        @elseif($service->icon === 'document-check')
                            <i class="fa-solid fa-file-shield text-xl"></i>
                        @elseif($service->icon === 'paint-brush')
                            <i class="fa-solid fa-palette text-xl"></i>
                        @elseif($service->icon === 'globe-alt')
                            <i class="fa-solid fa-globe text-xl"></i>
                        @else
                            <i class="fa-solid fa-laptop-code text-xl"></i>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold font-outfit text-slate-900 dark:text-white mb-3 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
                        {{ $service->title }}
                    </h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed mb-6">
                        {{ $service->excerpt }}
                    </p>
                </div>
                <a href="{{ route('service.show', $service->slug) }}" class="inline-flex items-center space-x-2 text-sm font-bold text-primary-600 dark:text-primary-400 group-hover:translate-x-1.5 transition-transform duration-300">
                    <span>Selengkapnya</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
            @endforeach
        </div>

    </div>
</section>
@endsection
