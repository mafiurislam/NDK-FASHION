<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private readonly ImageUploadService $uploader) {}

    public function index(Request $request): View
    {
        $categories = Category::query()
            ->with('parent')
            ->withCount('products')
            ->when($request->filled('q'), function ($q) use ($request): void {
                $term = trim($request->string('q')->toString());
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%");
            })
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->paginate(25)
            ->withQueryString();

        return view('admin.categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(['is_active' => true, 'sort_order' => 0]),
            'parents' => Category::query()->whereNull('parent_id')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        Category::query()->create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully!');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'parents' => Category::query()->whereNull('parent_id')->where('id', '!=', $category->id)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validatedData($request, $category);
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Category $category = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:categories,slug,'.($category?->id ?? 'NULL')],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'section_group' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:600'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'banner_url' => ['nullable', 'string', 'max:600'],
            'banner_file' => ['nullable', 'image', 'max:4096'],
            'story_label' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $imagePath = $category?->image;
        if ($request->hasFile('image_file')) {
            $imagePath = $this->uploader->upload($request->file('image_file'), 'categories');
        } elseif (! empty($validated['image_url'])) {
            $imagePath = trim($validated['image_url']);
        }

        $bannerPath = $category?->banner_image;
        if ($request->hasFile('banner_file')) {
            $bannerPath = $this->uploader->upload($request->file('banner_file'), 'categories');
        } elseif (! empty($validated['banner_url'])) {
            $bannerPath = trim($validated['banner_url']);
        }

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : $this->uniqueSlug($validated['name'], $category?->id);

        return [
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => $validated['parent_id'] ?? null,
            'section_group' => $validated['section_group'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'banner_image' => $bannerPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'show_in_nav' => $request->boolean('show_in_nav'),
            'show_in_story' => $request->boolean('show_in_story'),
            'story_label' => $validated['story_label'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $i = 1;
        while (Category::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
