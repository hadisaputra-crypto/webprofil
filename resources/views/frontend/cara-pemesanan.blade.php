@extends('layouts.app')

@section('title', 'Cara Pemesanan Buku - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center space-y-4 mb-16">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                Cara Pemesanan
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Langkah Mudah Memesan Buku Kami
            </p>
        </div>

        <!-- Main Card Content -->
        <div class="bg-white dark:bg-dark-900 rounded-3xl p-8 md:p-12 border border-slate-100 dark:border-dark-800 shadow-premium">
            @if($page)
                <div class="prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 leading-relaxed space-y-6">
                    {!! $page->content !!}
                </div>
            @else
                <div class="space-y-8">
                    <p class="text-center text-slate-500">Panduan pemesanan sedang disiapkan.</p>
                </div>
            @endif
        </div>
        
    </div>
</section>
@endsection
