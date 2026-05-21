@extends('layouts.app')

@section('title', 'Testimoni Penulis Kami - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-20">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                Apa Kata Mereka?
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Pengalaman Berharga Penulis dan Pembaca Bersama NasMedia
            </p>
        </div>

        <!-- Grid of testimonials -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testi)
            <div class="bg-white dark:bg-dark-900 p-8 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft flex flex-col justify-between space-y-8">
                <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed italic">
                    "{{ $testi->content }}"
                </p>
                
                <div class="flex items-center space-x-4">
                    @if($testi->avatar)
                        <img src="{{ asset('storage/' . $testi->avatar) }}" alt="{{ $testi->name }}" class="w-12 h-12 rounded-2xl object-cover">
                    @else
                        <div class="w-12 h-12 rounded-2xl bg-primary-100 dark:bg-primary-950 text-primary-600 dark:text-primary-400 flex items-center justify-center font-extrabold">
                            {{ substr($testi->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-sm font-outfit">{{ $testi->name }}</h4>
                        <p class="text-xs text-slate-400 font-semibold">{{ $testi->position }} {{ $testi->company ? 'at ' . $testi->company : '' }}</p>
                        <!-- Stars -->
                        <div class="flex items-center space-x-0.5 mt-1 text-xs text-secondary-500">
                            @for($i = 0; $i < $testi->rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
@endsection
