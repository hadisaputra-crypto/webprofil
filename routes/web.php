<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', [FrontendController::class, 'home'])->name('home');

// Profil / About
Route::get('/profil', [FrontendController::class, 'profile'])->name('profile');

// Static Pages
Route::get('/halaman/{page:slug}', [FrontendController::class, 'page'])->name('page.show');

// Cara Pemesanan
Route::get('/cara-pemesanan', [FrontendController::class, 'caraPemesanan'])->name('cara-pemesanan');

// Layanan
Route::get('/layanan', [FrontendController::class, 'services'])->name('services');
Route::get('/layanan/{service:slug}', [FrontendController::class, 'serviceDetail'])->name('service.show');

// Produk Buku
Route::get('/produk', [FrontendController::class, 'products'])->name('products');
Route::get('/produk/{product:slug}', [FrontendController::class, 'productDetail'])->name('product.show');

// Artikel
Route::get('/artikel', [FrontendController::class, 'articles'])->name('articles');
Route::get('/artikel/{article:slug}', [FrontendController::class, 'articleDetail'])->name('article.show');

// Promo
Route::get('/promo', [FrontendController::class, 'promos'])->name('promos');
Route::get('/promo/{promo:slug}', [FrontendController::class, 'promoDetail'])->name('promo.show');

// Testimoni
Route::get('/testimoni', [FrontendController::class, 'testimonials'])->name('testimonials');

// Kontak
Route::get('/kontak', [FrontendController::class, 'contact'])->name('contact');

// Link Aplikasi
Route::get('/aplikasi', [FrontendController::class, 'applications'])->name('applications');

// Dynamic Sitemap XML
Route::get('/sitemap.xml', function() {
    $sitemap = Spatie\Sitemap\Sitemap::create();
    
    // Add static links
    $sitemap->add(Spatie\Sitemap\Tags\Url::create('/')->setPriority(1.0))
            ->add(Spatie\Sitemap\Tags\Url::create('/profil')->setPriority(0.8))
            ->add(Spatie\Sitemap\Tags\Url::create('/cara-pemesanan')->setPriority(0.8))
            ->add(Spatie\Sitemap\Tags\Url::create('/layanan')->setPriority(0.8))
            ->add(Spatie\Sitemap\Tags\Url::create('/produk')->setPriority(0.9))
            ->add(Spatie\Sitemap\Tags\Url::create('/artikel')->setPriority(0.9))
            ->add(Spatie\Sitemap\Tags\Url::create('/promo')->setPriority(0.8))
            ->add(Spatie\Sitemap\Tags\Url::create('/testimoni')->setPriority(0.7))
            ->add(Spatie\Sitemap\Tags\Url::create('/kontak')->setPriority(0.7))
            ->add(Spatie\Sitemap\Tags\Url::create('/aplikasi')->setPriority(0.7));

    // Dynamic Pages
    \App\Models\Page::active()->get()->each(function (\App\Models\Page $page) use ($sitemap) {
        $sitemap->add(Spatie\Sitemap\Tags\Url::create(route('page.show', $page->slug))->setPriority(0.8));
    });

    // Dynamic Services
    \App\Models\Service::active()->get()->each(function (\App\Models\Service $service) use ($sitemap) {
        $sitemap->add(Spatie\Sitemap\Tags\Url::create(route('service.show', $service->slug))->setPriority(0.8));
    });

    // Dynamic Products
    \App\Models\Product::active()->get()->each(function (\App\Models\Product $product) use ($sitemap) {
        $sitemap->add(Spatie\Sitemap\Tags\Url::create(route('product.show', $product->slug))->setPriority(0.8));
    });

    // Dynamic Articles
    \App\Models\Article::published()->get()->each(function (\App\Models\Article $article) use ($sitemap) {
        $sitemap->add(Spatie\Sitemap\Tags\Url::create(route('article.show', $article->slug))->setPriority(0.8));
    });

    // Dynamic Promos
    \App\Models\Promo::active()->get()->each(function (\App\Models\Promo $promo) use ($sitemap) {
        $sitemap->add(Spatie\Sitemap\Tags\Url::create(route('promo.show', $promo->slug))->setPriority(0.8));
    });

    return $sitemap->toResponse(request());
});

