<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ImageUploadService $uploader) {}

    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'brand'])
            ->when($request->filled('q'), function ($q) use ($request): void {
                $term = trim($request->string('q')->toString());
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('color', 'like', "%{$term}%");
            })
            ->when($request->filled('gender'), fn ($q) => $q->where('gender', $request->string('gender')->toString()))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', ['products' => $products]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'stock' => 25, 'color_hex' => '#111111', 'is_active' => true, 'is_just_in' => true]),
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['sku'] = $data['sku'] ?: 'PTL-'.strtoupper(Str::random(7));

        Product::query()->create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedData($request, $product);
        if ($product->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'sku' => ['nullable', 'string', 'max:60', 'unique:products,sku,'.($product?->id ?? 'NULL')],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'gender' => ['required', 'string', 'max:30'],
            'badge' => ['nullable', 'string', 'max:60'],
            'price' => ['required', 'numeric', 'min:0'],
            'mrp' => ['required', 'numeric', 'min:0'],
            'color' => ['required', 'string', 'max:60'],
            'color_hex' => ['nullable', 'string', 'max:20'],
            'sizes_csv' => ['nullable', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'material' => ['nullable', 'string', 'max:120'],
            'fit' => ['nullable', 'string', 'max:120'],
            'occasion' => ['nullable', 'string', 'max:80'],
            'pattern' => ['nullable', 'string', 'max:80'],
            'neck' => ['nullable', 'string', 'max:80'],
            'sleeve' => ['nullable', 'string', 'max:80'],
            'wash_care' => ['nullable', 'string', 'max:120'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'manufacturing_details' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:600'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'gallery_urls' => ['nullable', 'string'],
        ]);

        $imagePath = $product?->image ?? 'https://imagescdn.pantaloons.com/img/app/product/1/1280470-33001857.jpg?auto=format&w=640';
        if ($request->hasFile('image_file')) {
            $imagePath = $this->uploader->upload($request->file('image_file'), 'products');
        } elseif (! empty($validated['image_url'])) {
            $imagePath = trim($validated['image_url']);
        }

        $sizes = array_values(array_filter(array_map('trim', explode(',', $validated['sizes_csv'] ?? 'XS,S,M,L,XL'))));
        $gallery = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $validated['gallery_urls'] ?? ''))));
        if (empty($gallery)) {
            $gallery = [$imagePath];
        }

        $price = (float) $validated['price'];
        $mrp = max($price, (float) $validated['mrp']);
        $discount = $mrp > 0 ? (int) round((($mrp - $price) / $mrp) * 100) : 0;

        return [
            'name' => $validated['name'],
            'sku' => $validated['sku'] ?? ($product?->sku ?: ''),
            'category_id' => $validated['category_id'],
            'brand_id' => $validated['brand_id'] ?? null,
            'gender' => $validated['gender'],
            'badge' => ($validated['badge'] ?? null) ?: null,
            'price' => $price,
            'mrp' => $mrp,
            'discount_percent' => $discount,
            'color' => $validated['color'],
            'color_hex' => ($validated['color_hex'] ?? null) ?: '#111111',
            'sizes' => $sizes,
            'stock' => $validated['stock'],
            'material' => $validated['material'] ?? null,
            'fit' => $validated['fit'] ?? null,
            'occasion' => $validated['occasion'] ?? null,
            'pattern' => $validated['pattern'] ?? null,
            'neck' => $validated['neck'] ?? null,
            'sleeve' => $validated['sleeve'] ?? null,
            'wash_care' => $validated['wash_care'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'manufacturing_details' => $validated['manufacturing_details'] ?? null,
            'image' => $imagePath,
            'gallery' => $gallery,
            'is_just_in' => $request->boolean('is_just_in'),
            'is_fresh_find' => $request->boolean('is_fresh_find'),
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;
        while (Product::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
