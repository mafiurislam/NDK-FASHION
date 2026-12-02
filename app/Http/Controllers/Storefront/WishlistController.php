<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $query = Wishlist::query()->with('product.brand');

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $items = $query->latest()->get()->filter(fn ($w) => $w->product !== null);

        return view('storefront.wishlist', ['items' => $items]);
    }

    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $attributes = Auth::check()
            ? ['user_id' => Auth::id(), 'product_id' => $product->id]
            : ['session_id' => session()->getId(), 'product_id' => $product->id];

        $existing = Wishlist::query()->where($attributes)->first();

        if ($existing) {
            $existing->delete();
            $added = false;
        } else {
            Wishlist::query()->create($attributes);
            $added = true;
        }

        $count = Wishlist::query()
            ->when(Auth::check(), fn ($q) => $q->where('user_id', Auth::id()), fn ($q) => $q->where('session_id', session()->getId()))
            ->count();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'added' => $added,
                'wishlist_count' => $count,
                'message' => $added ? 'Saved to your Wishlist' : 'Removed from Wishlist',
            ]);
        }

        return back()->with('success', $added ? 'Added to wishlist!' : 'Removed from wishlist.');
    }
}
