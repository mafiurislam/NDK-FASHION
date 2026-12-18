<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function __construct(private readonly ImageUploadService $uploader) {}

    public function index(): View
    {
        $brands = Brand::query()->withCount('products')->orderBy('sort_order')->paginate(15);

        return view('admin.brands.index', ['brands' => $brands]);
    }

    public function create(): View
    {
        return view('admin.brands.form', ['brand' => new Brand(['is_active' => true, 'is_featured' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Brand::query()->create($this->validatedData($request));

        return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully!');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.form', ['brand' => $brand]);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->validatedData($request, $brand));

        return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully!');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Brand $brand = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'banner_url' => ['nullable', 'string', 'max:600'],
            'banner_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $bannerPath = $brand?->banner_image;
        if ($request->hasFile('banner_file')) {
            $bannerPath = $this->uploader->upload($request->file('banner_file'), 'brands');
        } elseif (! empty($validated['banner_url'])) {
            $bannerPath = trim($validated['banner_url']);
        }

        return [
            'name' => $validated['name'],
            'slug' => $brand ? $brand->slug : $this->uniqueSlug($validated['name']),
            'tagline' => $validated['tagline'] ?? null,
            'description' => $validated['description'] ?? null,
            'banner_image' => $bannerPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'brand';
        $slug = $base;
        $i = 1;
        while (Brand::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
