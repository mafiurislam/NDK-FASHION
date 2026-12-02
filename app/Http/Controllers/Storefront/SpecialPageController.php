<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class SpecialPageController extends Controller
{
    public function winterShop(): View
    {
        $winterProducts = Product::query()
            ->with('brand')
            ->where('is_active', true)
            ->where(function ($q): void {
                $q->where('occasion', 'Winterwear')
                    ->orWhereHas('category', fn ($cq) => $cq->where('slug', 'like', '%winter%')->orWhere('slug', 'like', '%sweatshirt%')->orWhere('slug', 'like', '%jacket%'));
            })
            ->latest()
            ->take(12)
            ->get();

        $mustHaves = [
            ['label' => 'Cosy Knits', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285555-33050609.jpg?auto=format&w=450', 'url' => route('category.show', 'women-winterwear')],
            ['label' => 'Hot Sweats', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1052207-15275590.jpg?auto=format&w=450', 'url' => route('category.show', 'men-sweatshirts')],
            ['label' => 'Cool Jackets', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1272966-32738774.jpg?auto=format&w=450', 'url' => route('category.show', 'men-jackets')],
            ['label' => 'Mini Layers', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280419-33001320.jpg?auto=format&w=450', 'url' => route('category.show', 'character-shop')],
            ['label' => 'Mix & Match', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285557-33050623.jpg?auto=format&w=450', 'url' => route('category.show', 'autumn-winter-collection')],
            ['label' => 'Style Extras', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285915-33052261.jpg?auto=format&w=450', 'url' => route('category.show', 'bags')],
            ['label' => 'Beauty Edit', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1289297-33167964.jpg?auto=format&w=450', 'url' => route('category.show', 'beauty')],
            ['label' => 'Ethnic Flair', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280470-33001857.jpg?auto=format&w=450', 'url' => route('category.show', 'women-kurtas')],
        ];

        return view('storefront.special.winter-shop', [
            'winterProducts' => $winterProducts,
            'mustHaves' => $mustHaves,
        ]);
    }

    public function denimShop(): View
    {
        $denimProducts = Product::query()
            ->with('brand')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('slug', 'denim-fit-check')->orWhere('slug', 'like', '%jeans%'))
            ->latest()
            ->take(12)
            ->get();

        return view('storefront.special.denim-shop', [
            'denimProducts' => $denimProducts,
        ]);
    }

    public function marvel(): View
    {
        $characterProducts = Product::query()
            ->with('brand')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('slug', 'character-shop'))
            ->take(8)
            ->get();

        return view('storefront.special.marvel', [
            'characterProducts' => $characterProducts,
        ]);
    }
}
