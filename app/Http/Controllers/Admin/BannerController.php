<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public const PLACEMENTS = [
        'hero' => 'Hero Carousel Slides',
        'story_strip' => 'Category Story Strip',
        'lookbook_grid' => '2x2 Editorial Lookbook Grid',
        'standout_looks' => "Season's Standout Looks",
        'trending_styles' => 'Trending Styles (4-Col)',
        'instagram_gram' => 'Inspirations From The Gram',
        'video_campaign' => 'Brand Campaign Video Banner',
        'plp_promo' => 'PLP Inline Promo Card',
    ];

    public function __construct(private readonly ImageUploadService $uploader) {}

    public function index(Request $request): View
    {
        $placement = $request->string('placement')->toString();
        $banners = Banner::query()
            ->when($placement !== '', fn ($q) => $q->where('placement', $placement))
            ->orderBy('placement')
            ->orderBy('sort_order')
            ->paginate(20)
            ->withQueryString();

        return view('admin.banners.index', [
            'banners' => $banners,
            'placements' => self::PLACEMENTS,
            'activePlacement' => $placement,
        ]);
    }

    public function create(): View
    {
        return view('admin.banners.form', [
            'banner' => new Banner(['placement' => 'hero', 'link_url' => '/shop', 'is_active' => true, 'sort_order' => 1]),
            'placements' => self::PLACEMENTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Banner::query()->create($this->validatedData($request));

        return redirect()->route('admin.banners.index')->with('success', 'Banner / Homepage section item created!');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', [
            'banner' => $banner,
            'placements' => self::PLACEMENTS,
        ]);
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->validatedData($request, $banner));

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully!');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Banner $banner = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'badge_text' => ['nullable', 'string', 'max:80'],
            'cta_text' => ['nullable', 'string', 'max:80'],
            'link_url' => ['required', 'string', 'max:400'],
            'placement' => ['required', 'in:'.implode(',', array_keys(self::PLACEMENTS))],
            'meta' => ['nullable', 'string', 'max:500'],
            'image_desktop_url' => ['nullable', 'string', 'max:600'],
            'image_desktop_file' => ['nullable', 'image', 'max:5120'],
            'image_mobile_url' => ['nullable', 'string', 'max:600'],
            'image_mobile_file' => ['nullable', 'image', 'max:5120'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $desktop = $banner?->image_desktop ?? 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Hero_Banner_1796006722672.jpg?w=1920&format=auto';
        if ($request->hasFile('image_desktop_file')) {
            $desktop = $this->uploader->upload($request->file('image_desktop_file'), 'banners');
        } elseif (! empty($validated['image_desktop_url'])) {
            $desktop = trim($validated['image_desktop_url']);
        }

        $mobile = $banner?->image_mobile;
        if ($request->hasFile('image_mobile_file')) {
            $mobile = $this->uploader->upload($request->file('image_mobile_file'), 'banners');
        } elseif (! empty($validated['image_mobile_url'])) {
            $mobile = trim($validated['image_mobile_url']);
        }

        return [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'cta_text' => $validated['cta_text'] ?? null,
            'link_url' => $validated['link_url'],
            'placement' => $validated['placement'],
            'meta' => $validated['meta'] ?? null,
            'image_desktop' => $desktop,
            'image_mobile' => $mobile ?: $desktop,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
