<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $bannersByPlacement = Banner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('placement');

        $justInProducts = Product::query()
            ->with(['brand', 'category'])
            ->where('is_active', true)
            ->where('is_just_in', true)
            ->latest()
            ->take(16)
            ->get();

        $freshFinds = Product::query()
            ->with(['brand', 'category'])
            ->where('is_active', true)
            ->where('is_fresh_find', true)
            ->latest()
            ->take(10)
            ->get();

        $bestSellers = Product::query()
            ->with(['brand', 'category'])
            ->where('is_active', true)
            ->where('is_best_seller', true)
            ->latest()
            ->take(10)
            ->get();

        $featuredBrands = Brand::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        return view('storefront.home', [
            'heroBanners' => $bannersByPlacement->get('hero', collect()),
            'storyBanners' => $bannersByPlacement->get('story_strip', collect()),
            'lookbookBanners' => $bannersByPlacement->get('lookbook_grid', collect()),
            'standoutBanners' => $bannersByPlacement->get('standout_looks', collect()),
            'trendingBanners' => $bannersByPlacement->get('trending_styles', collect()),
            'instagramBanners' => $bannersByPlacement->get('instagram_gram', collect()),
            'videoBanner' => $bannersByPlacement->get('video_campaign', collect())->first(),
            'justInProducts' => $justInProducts,
            'freshFinds' => $freshFinds,
            'bestSellers' => $bestSellers,
            'featuredBrands' => $featuredBrands,
        ]);
    }
}
