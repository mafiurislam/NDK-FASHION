<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request, ?string $categorySlug = null): View
    {
        $slugAliases = [
            'women-bags' => 'bags',
            'women-footwear' => 'footwear',
            'women-beauty' => 'beauty',
        ];
        if ($categorySlug && isset($slugAliases[$categorySlug])) {
            $categorySlug = $slugAliases[$categorySlug];
        }

        // Parse Pantaloons-style fp[] filter tokens (e.g. Gender__fq:Men|Gender__fq:Women|Category__fq:Shirts|...)
        $fpTokens = [];
        $fpGenders = [];
        $fpCategories = [];
        foreach ((array) $request->input('fp', []) as $rawFp) {
            foreach (explode('|', urldecode((string) $rawFp)) as $token) {
                $token = trim($token);
                if ($token === '' || ! str_contains($token, ':')) {
                    continue;
                }
                [$field, $val] = explode(':', $token, 2);
                $field = trim($field);
                $val = trim($val);
                if ($val === '') {
                    continue;
                }
                $fpTokens[] = ['raw' => $field.':'.$val, 'field' => $field, 'value' => $val];
                if ($field === 'Gender__fq') {
                    $fpGenders[] = $val;
                } elseif ($field === 'Category__fq') {
                    $fpCategories[] = $val;
                }
            }
        }

        $query = Product::query()
            ->with(['brand', 'category'])
            ->where('is_active', true);

        $currentCategory = null;
        $currentBrand = null;

        if ($categorySlug && $categorySlug !== 'collections') {
            if ($categorySlug === 'sale') {
                $query->where('discount_percent', '>=', 20);
                $currentCategory = Category::query()->where('slug', 'sale')->first();
            } elseif ($categorySlug === 'brands') {
                $currentCategory = Category::query()->where('slug', 'brands')->first();
            } elseif ($categorySlug === 'autumn-winter-collection') {
                $currentCategory = Category::query()->where('slug', 'autumn-winter-collection')->first();
                $query->where(function ($q): void {
                    $q->where('is_just_in', true)
                        ->orWhere('occasion', 'Winterwear')
                        ->orWhereHas('category', fn ($cq) => $cq->where('slug', 'autumn-winter-collection'));
                });
            } else {
                $currentCategory = Category::query()
                    ->with(['parent', 'activeChildren'])
                    ->where('slug', $categorySlug)
                    ->firstOrFail();

                $childIds = $currentCategory->activeChildren->pluck('id')->all();
                $allCatIds = array_merge([$currentCategory->id], $childIds);

                $query->where(function ($q) use ($allCatIds, $currentCategory): void {
                    $q->whereIn('category_id', $allCatIds);
                    if (in_array(strtolower($currentCategory->slug), ['women', 'men', 'kids'], true)) {
                        if (strtolower($currentCategory->slug) === 'kids') {
                            $q->orWhereIn('gender', ['Boys', 'Girls', 'Baby']);
                        } else {
                            $q->orWhere('gender', ucfirst(strtolower($currentCategory->slug)));
                        }
                    }
                });
            }
        }

        // Apply fp[] Gender / Category filters cleanly
        if (! empty($fpGenders)) {
            $query->whereIn('gender', array_unique($fpGenders));
        }

        if (! empty($fpCategories)) {
            $query->where(function ($q) use ($fpCategories): void {
                foreach ($fpCategories as $catLabel) {
                    $lower = strtolower($catLabel);
                    if (str_contains($lower, 'shirt') || str_contains($lower, 'top')) {
                        $q->orWhere('name', 'like', '%Top%')
                            ->orWhere('name', 'like', '%Shirt%')
                            ->orWhere('name', 'like', '%T-Shirt%')
                            ->orWhereHas('category', fn ($cq) => $cq->whereIn('slug', ['women-tops', 'men-shirts', 'men-casualwear']));
                    } else {
                        $q->orWhere('name', 'like', "%{$catLabel}%")
                            ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$catLabel}%"));
                    }
                }
            });
        }

        if ($request->filled('cat')) {
            $catSlugs = (array) $request->input('cat');
            $catIds = Category::query()->whereIn('slug', $catSlugs)->pluck('id')->all();
            if (! empty($catIds)) {
                $query->whereIn('category_id', $catIds);
            }
        }

        if ($request->filled('brand')) {
            $brandSlugs = (array) $request->input('brand');
            $brandIds = Brand::query()->whereIn('slug', $brandSlugs)->pluck('id')->all();
            if (! empty($brandIds)) {
                $query->whereIn('brand_id', $brandIds);
                if (count($brandSlugs) === 1) {
                    $currentBrand = Brand::query()->where('slug', $brandSlugs[0])->first();
                }
            }
        }

        if ($request->filled('gender')) {
            $query->whereIn('gender', (array) $request->input('gender'));
        }

        if ($request->filled('color')) {
            $query->whereIn('color', (array) $request->input('color'));
        }

        if ($request->filled('occasion')) {
            $query->whereIn('occasion', (array) $request->input('occasion'));
        }

        if ($request->filled('badge')) {
            $query->where('badge', $request->string('badge')->toString());
        }

        if ($request->filled('size')) {
            $sizes = (array) $request->input('size');
            $query->where(function ($q) use ($sizes): void {
                foreach ($sizes as $size) {
                    $q->orWhereJsonContains('sizes', $size);
                }
            });
        }

        if ($request->filled('discount')) {
            $query->where('discount_percent', '>=', (int) $request->input('discount'));
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', (float) $request->input('price_max'));
        }

        if ($request->filled('q')) {
            $term = trim($request->string('q')->toString());
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('color', 'like', "%{$term}%")
                    ->orWhere('occasion', 'like', "%{$term}%")
                    ->orWhere('material', 'like', "%{$term}%")
                    ->orWhereHas('brand', fn ($bq) => $bq->where('name', 'like', "%{$term}%"))
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$term}%"));
            });
        }

        $sort = $request->string('sort', $request->string('orderby', 'popular')->toString())->toString();
        match ($sort) {
            'bestselling' => $query->orderByDesc('is_best_seller')->orderByDesc('reviews_count'),
            'latest' => $query->orderByDesc('is_just_in')->latest(),
            'price_desc' => $query->orderByDesc('price'),
            'price_asc' => $query->orderBy('price'),
            'discount' => $query->orderByDesc('discount_percent'),
            default => $query->orderByDesc('is_featured')->orderByDesc('is_just_in')->orderBy('id'),
        };

        $products = $query->paginate(24)->withQueryString();

        $allBrands = Brand::query()->where('is_active', true)->orderBy('name')->get();
        $filterCategories = Category::query()->whereNotNull('parent_id')->where('is_active', true)->withCount('products')->orderBy('name')->get();
        $availableColors = Product::query()
            ->where('is_active', true)
            ->select('color', 'color_hex')
            ->selectRaw('count(*) as total')
            ->groupBy('color', 'color_hex')
            ->orderByDesc('total')
            ->get();
        $availableOccasions = Product::query()
            ->where('is_active', true)
            ->whereNotNull('occasion')
            ->distinct()
            ->pluck('occasion');
        $availableGenders = Product::query()
            ->where('is_active', true)
            ->select('gender')
            ->selectRaw('count(*) as total')
            ->groupBy('gender')
            ->orderByDesc('total')
            ->get();

        // Build removable Active Filter Chips (including Pantaloons fp[] tokens!)
        $activeFilters = [];
        $allParams = $request->query();

        foreach ($fpTokens as $idx => $tok) {
            $remaining = array_values(array_filter($fpTokens, fn ($t, $i) => $i !== $idx, ARRAY_FILTER_USE_BOTH));
            $next = $allParams;
            unset($next['page']);
            if (empty($remaining)) {
                unset($next['fp']);
            } else {
                $next['fp'] = [implode('|', array_column($remaining, 'raw'))];
            }
            $prettyField = str_replace('__fq', '', $tok['field']);
            $activeFilters[] = [
                'label' => $prettyField.' - '.$tok['value'],
                'remove_url' => url()->current().(empty($next) ? '' : '?'.http_build_query($next)),
            ];
        }

        foreach (['brand' => 'Brand', 'gender' => 'Gender', 'color' => 'Color', 'size' => 'Size', 'occasion' => 'Occasion', 'cat' => 'Category'] as $param => $label) {
            foreach ((array) $request->input($param, []) as $val) {
                $next = $allParams;
                $next[$param] = array_values(array_filter((array) ($next[$param] ?? []), fn ($item) => $item !== $val));
                if (empty($next[$param])) {
                    unset($next[$param]);
                }
                unset($next['page']);
                $activeFilters[] = [
                    'label' => $label.' - '.ucfirst(str_replace('-', ' ', (string) $val)),
                    'remove_url' => url()->current().(empty($next) ? '' : '?'.http_build_query($next)),
                ];
            }
        }
        if ($request->filled('price_min') || $request->filled('price_max')) {
            $next = $allParams;
            unset($next['price_min'], $next['price_max'], $next['page']);
            $activeFilters[] = [
                'label' => 'Price: ₹'.($request->input('price_min') ?: '0').' – ₹'.($request->input('price_max') ?: '10000'),
                'remove_url' => url()->current().(empty($next) ? '' : '?'.http_build_query($next)),
            ];
        }
        if ($request->filled('discount')) {
            $next = $allParams;
            unset($next['discount'], $next['page']);
            $activeFilters[] = [
                'label' => 'Discount - '.$request->input('discount').'% & above',
                'remove_url' => url()->current().(empty($next) ? '' : '?'.http_build_query($next)),
            ];
        }

        $plpPromo = Banner::query()
            ->where('placement', 'plp_promo')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        $pageTitle = $categorySlug === 'collections'
            ? 'Collections'
            : ($currentCategory?->name
                ?? $currentBrand?->name
                ?? ($request->filled('q') ? 'Search: "'.$request->string('q')->toString().'"' : 'Collections'));

        $multipleCategoriesSelected = count($fpCategories) > 1 || count((array) $request->input('cat', [])) > 1;

        return view('storefront.catalog', [
            'products' => $products,
            'currentCategory' => $currentCategory,
            'currentBrand' => $currentBrand,
            'pageTitle' => $pageTitle,
            'allBrands' => $allBrands,
            'filterCategories' => $filterCategories,
            'availableColors' => $availableColors,
            'availableOccasions' => $availableOccasions,
            'availableGenders' => $availableGenders,
            'activeFilters' => $activeFilters,
            'multipleCategoriesSelected' => $multipleCategoriesSelected,
            'plpPromo' => $plpPromo,
            'sort' => $sort,
        ]);
    }

    public function brand(Request $request, string $brandSlug): View
    {
        $request->merge(['brand' => [$brandSlug]]);

        return $this->index($request);
    }

    public function quickView(Product $product): JsonResponse
    {
        $product->load('brand', 'category');

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'brand' => $product->brand?->name ?? 'PANTALOONS',
            'slug' => $product->slug,
            'url' => route('product.show', $product->slug),
            'image' => $product->image_url,
            'images' => $product->all_images,
            'price' => (float) $product->price,
            'mrp' => (float) $product->mrp,
            'discount' => $product->effective_discount,
            'color' => $product->color,
            'material' => $product->material ?: 'Cotton Blend',
            'fit' => $product->fit ?: 'Regular Fit',
            'sizes' => $product->sizes ?: ['XS', 'S', 'M', 'L', 'XL'],
            'description' => $product->short_description ?: $product->description,
        ]);
    }
}
