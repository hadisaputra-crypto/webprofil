<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $services = Service::active()->orderBy('order')->take(6)->get();
        $products = Product::active()->featured()->with('category')->orderBy('order')->take(8)->get();
        $articles = Article::published()->with('category')->latest('published_at')->take(3)->get();
        $testimonials = Testimonial::active()->orderBy('order')->get();
        $promos = Promo::active()->orderBy('order')->take(3)->get();

        return view('frontend.home', compact('services', 'products', 'articles', 'testimonials', 'promos'));
    }

    public function profile()
    {
        $page = Page::where('slug', 'tentang-kami')->first();
        return view('frontend.profile', compact('page'));
    }

    public function page($slug)
    {
        $page = Page::where('slug', $slug)->active()->firstOrFail();
        return view('frontend.page', compact('page'));
    }

    public function caraPemesanan()
    {
        $page = Page::where('slug', 'cara-pemesanan')->first();
        return view('frontend.cara-pemesanan', compact('page'));
    }

    public function services()
    {
        $services = Service::active()->orderBy('order')->get();
        return view('frontend.services', compact('services'));
    }

    public function serviceDetail(Service $service)
    {
        return view('frontend.service-detail', compact('service'));
    }

    public function products(Request $request)
    {
        $query = Product::active()->with('category');

        if ($request->has('kategori') && $request->kategori) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        if ($request->has('cari') && $request->cari) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->cari}%")
                  ->orWhere('author', 'like', "%{$request->cari}%");
            });
        }

        $products = $query->orderBy('order')->paginate(12);
        $categories = Category::active()->product()->orderBy('order')->get();

        return view('frontend.products', compact('products', 'categories'));
    }

    public function productDetail(Product $product)
    {
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)->get();

        return view('frontend.product-detail', compact('product', 'relatedProducts'));
    }

    public function articles(Request $request)
    {
        $query = Article::published()->with('category', 'user');

        if ($request->has('kategori') && $request->kategori) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        if ($request->has('cari') && $request->cari) {
            $query->where('title', 'like', "%{$request->cari}%");
        }

        $articles = $query->latest('published_at')->paginate(9);
        $categories = Category::active()->article()->orderBy('order')->get();

        return view('frontend.articles', compact('articles', 'categories'));
    }

    public function articleDetail(Article $article)
    {
        $article->incrementViews();
        $relatedArticles = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->take(3)->get();

        return view('frontend.article-detail', compact('article', 'relatedArticles'));
    }

    public function promos()
    {
        $promos = Promo::active()->orderBy('order')->get();
        return view('frontend.promos', compact('promos'));
    }

    public function promoDetail(Promo $promo)
    {
        return view('frontend.promo-detail', compact('promo'));
    }

    public function testimonials()
    {
        $testimonials = Testimonial::active()->orderBy('order')->get();
        return view('frontend.testimonials', compact('testimonials'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function applications()
    {
        return view('frontend.applications');
    }
}
