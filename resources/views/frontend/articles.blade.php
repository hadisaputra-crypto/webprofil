@extends('layouts.app')

@section('title', 'Artikel & Kepenulisan - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                Blog & Artikel
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Tips, Info & Berita Penerbitan Buku Terbaru
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Sidebar / Filter Column -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Search Box -->
                <div class="bg-white dark:bg-dark-900 p-6 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft">
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-4 text-sm uppercase tracking-wider">Cari Artikel</h3>
                    <form action="{{ route('articles') }}" method="GET" class="relative">
                        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Judul artikel..." 
                               class="w-full bg-slate-50 dark:bg-dark-950 text-slate-800 dark:text-slate-200 text-xs px-4 py-3 rounded-xl border-none focus:ring-2 focus:ring-primary-500 outline-none">
                        <button type="submit" class="absolute right-3 top-3.5 text-slate-400 hover:text-primary-600">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </button>
                    </form>
                </div>

                <!-- Categories -->
                <div class="bg-white dark:bg-dark-900 p-6 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft">
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-4 text-sm uppercase tracking-wider">Kategori</h3>
                    <div class="space-y-2">
                        <a href="{{ route('articles') }}" 
                           class="block px-3 py-2 rounded-xl text-xs font-semibold {{ !request('kategori') ? 'bg-primary-50 text-primary-600 dark:bg-primary-950/40 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                            Semua Kategori
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('articles', ['kategori' => $cat->slug, 'cari' => request('cari')]) }}" 
                               class="block px-3 py-2 rounded-xl text-xs font-semibold {{ request('kategori') === $cat->slug ? 'bg-primary-50 text-primary-600 dark:bg-primary-950/40 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Articles Grid Column -->
            <div class="lg:col-span-9 space-y-8">
                @if($articles->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($articles as $art)
                        <article class="group bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 overflow-hidden shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 flex flex-col h-full">
                            <!-- Thumbnail -->
                            <div class="aspect-[16/10] bg-slate-50 dark:bg-dark-950 relative overflow-hidden flex items-center justify-center">
                                @if($art->featured_image)
                                    <img src="{{ asset('storage/' . $art->featured_image) }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-primary-600 to-indigo-700 p-6 flex flex-col justify-between text-white relative">
                                        <i class="fa-solid fa-newspaper text-4xl text-white/20 absolute bottom-4 right-4"></i>
                                        <span class="text-xs bg-white/10 border border-white/20 px-3 py-1 rounded-full w-max text-slate-200 font-bold">
                                            {{ $art->category->name ?? 'Tips' }}
                                        </span>
                                        <div class="font-extrabold font-outfit text-sm line-clamp-2 leading-snug">{{ $art->title }}</div>
                                    </div>
                                @endif
                            </div>
                            <!-- Details content -->
                            <div class="p-6 md:p-8 flex-grow flex flex-col justify-between space-y-6">
                                <div class="space-y-3">
                                    <div class="flex items-center space-x-3 text-xs font-semibold text-slate-400">
                                        <span>{{ $art->published_at ? $art->published_at->format('d M Y') : $art->created_at->format('d M Y') }}</span>
                                        <span>•</span>
                                        <span>{{ $art->views }} Views</span>
                                    </div>
                                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white text-base leading-snug group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2">
                                        <a href="{{ route('article.show', $art->slug) }}">{{ $art->title }}</a>
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                        {{ $art->excerpt }}
                                    </p>
                                </div>

                                <a href="{{ route('article.show', $art->slug) }}" class="inline-flex items-center space-x-2 text-sm font-bold text-primary-600 dark:text-primary-400">
                                    <span>Baca Selengkapnya</span>
                                    <i class="fa-solid fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pt-8">
                        {{ $articles->links() }}
                    </div>
                @else
                    <div class="bg-white dark:bg-dark-900 p-12 rounded-3xl border border-slate-100 dark:border-dark-800 text-center shadow-soft">
                        <i class="fa-solid fa-newspaper text-4xl text-slate-300 dark:text-slate-700 mb-4 block"></i>
                        <p class="text-slate-500">Artikel tidak ditemukan.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</section>
@endsection
