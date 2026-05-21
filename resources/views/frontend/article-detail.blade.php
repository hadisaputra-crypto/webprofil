@extends('layouts.app')

@section('title', ($article->meta_title ?? $article->title) . ' - NasMedia Publishing')
@section('meta_description', $article->meta_description ?? '')
@section('meta_keywords', $article->meta_keywords ?? '')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header metadata -->
        <div class="space-y-4 mb-12 text-left">
            <a href="{{ route('articles') }}" class="inline-flex items-center space-x-2 text-xs font-bold text-primary-600 dark:text-primary-400 hover:underline">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Blog</span>
            </a>
            <span class="block bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 text-xs font-bold px-3 py-1.5 rounded-full w-max">
                {{ $article->category->name ?? 'Kategori' }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white leading-tight">
                {{ $article->title }}
            </h1>
            <div class="flex items-center space-x-3 text-xs font-semibold text-slate-400">
                <span>Oleh: <strong class="text-slate-600 dark:text-slate-200">{{ $article->user->name ?? 'Administrator' }}</strong></span>
                <span>•</span>
                <span>{{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}</span>
                <span>•</span>
                <span>{{ $article->views }} Kali Dibaca</span>
            </div>
        </div>

        <!-- Main Card Content -->
        <div class="bg-white dark:bg-dark-900 rounded-3xl p-8 md:p-12 border border-slate-100 dark:border-dark-800 shadow-premium space-y-8">
            @if($article->featured_image)
                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-96 object-cover rounded-2xl shadow-soft">
            @endif
            
            <div class="prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 leading-relaxed space-y-6">
                {!! $article->content !!}
            </div>
        </div>

        <!-- Related articles section -->
        @if($relatedArticles->count() > 0)
        <div class="space-y-8 pt-16 mt-16 border-t border-slate-200 dark:border-dark-900">
            <h2 class="text-2xl font-extrabold font-outfit text-slate-900 dark:text-white text-left">Artikel Terkait Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($relatedArticles as $related)
                <article class="group bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 overflow-hidden shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 flex flex-col h-full">
                    <div class="aspect-[16/10] bg-slate-50 dark:bg-dark-950 relative overflow-hidden flex items-center justify-center">
                        @if($related->featured_image)
                            <img src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-primary-600 to-indigo-700 p-6 flex flex-col justify-between text-white relative">
                                <i class="fa-solid fa-newspaper text-4xl text-white/20 absolute bottom-4 right-4"></i>
                                <span class="text-xs bg-white/10 border border-white/20 px-3 py-1 rounded-full w-max text-slate-200 font-bold">
                                    {{ $related->category->name ?? 'Tips' }}
                                </span>
                                <div class="font-extrabold font-outfit text-xs leading-snug line-clamp-2">{{ $related->title }}</div>
                            </div>
                        @endif
                    </div>
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <h3 class="font-bold font-outfit text-slate-900 dark:text-white text-sm leading-snug group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2">
                            <a href="{{ route('article.show', $related->slug) }}">{{ $related->title }}</a>
                        </h3>
                        <a href="{{ route('article.show', $related->slug) }}" class="inline-flex items-center space-x-2 text-xs font-bold text-primary-600 dark:text-primary-400">
                            <span>Baca Artikel</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
        @endif
        
    </div>
</section>
@endsection
