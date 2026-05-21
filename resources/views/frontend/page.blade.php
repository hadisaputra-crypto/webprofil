@extends('layouts.app')

@section('title', ($page->meta_title ?? $page->title) . ' - NasMedia Publishing')
@section('meta_description', $page->meta_description ?? '')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center space-y-4 mb-16">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                {{ $page->title }}
            </h1>
        </div>

        <!-- Main Card Content -->
        <div class="bg-white dark:bg-dark-900 rounded-3xl p-8 md:p-12 border border-slate-100 dark:border-dark-800 shadow-premium">
            <div class="prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 leading-relaxed space-y-6">
                {!! $page->content !!}
            </div>
        </div>
        
    </div>
</section>
@endsection
