<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::query()
            ->with(['brand', 'category.parent', 'reviews' => fn ($q) => $q->where('is_approved', true)->latest()])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $similarProducts = Product::query()
            ->with('brand')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product): void {
                $q->where('category_id', $product->category_id)
                    ->orWhere('gender', $product->gender);
            })
            ->take(10)
            ->get();

        $moreFromBrand = Product::query()
            ->with('brand')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->brand_id, fn ($q) => $q->where('brand_id', $product->brand_id))
            ->take(10)
            ->get();

        $coupons = Coupon::query()
            ->where('is_active', true)
            ->orderByDesc('discount_value')
            ->get();

        return view('storefront.product', [
            'product' => $product,
            'similarProducts' => $similarProducts,
            'moreFromBrand' => $moreFromBrand,
            'coupons' => $coupons,
        ]);
    }

    public function storeReview(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'reviewer_name' => ['required', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:120'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        Review::query()->create([
            'product_id' => $product->id,
            'reviewer_name' => $validated['reviewer_name'],
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'],
            'is_verified' => true,
            'is_approved' => true,
        ]);

        $avg = $product->reviews()->where('is_approved', true)->avg('rating');
        $count = $product->reviews()->where('is_approved', true)->count();
        $product->update([
            'rating' => round((float) $avg, 1),
            'reviews_count' => $count,
        ]);

        return back()->with('success', 'Thank you! Your review has been published.');
    }
}
