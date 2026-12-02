@extends('layouts.storefront')

@section('title', $pageTitle . ' — Pantaloons Online')

@section('content')
<div class="ptl-plp-container">
    {{-- Mobile Video-Exact Sticky Action Bar + Breadcrumb + Centered Title (Video 01:03-01:14) --}}
    <div class="ptl-mobile-plp-chrome">
        <nav class="ptl-mobile-plp-crumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}">Collections</a>
            <span>/</span>
            <span>{{ $pageTitle }}</span>
        </nav>

        <div class="ptl-mobile-plp-bar">
            <button type="button" class="ptl-mobile-plp-btn" onclick="ptlOpenMobileFilter('gender')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
                <span>GENDER</span>
            </button>
            <button type="button" class="ptl-mobile-plp-btn" onclick="ptlOpenModal('ptlMobileSortSheet')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="15" y2="12"/><line x1="3" y1="18" x2="9" y2="18"/></svg>
                <span>SORT</span>
                <span class="ptl-bar-dot"></span>
            </button>
            <button type="button" class="ptl-mobile-plp-btn" onclick="ptlOpenMobileFilter()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><circle cx="9" cy="6" r="2" fill="#fff"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="15" cy="12" r="2" fill="#fff"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="11" cy="18" r="2" fill="#fff"/></svg>
                <span>FILTER</span>
                @if(!empty($activeFilters))
                    <span class="ptl-bar-dot"></span>
                @endif
            </button>
        </div>

        <h2 class="ptl-mobile-plp-heading">{{ $pageTitle }}</h2>
    </div>

    {{-- Top Row: Exact Pantaloons Collections Header + Rectangular Sort By Box (Desktop) --}}
    <div class="ptl-plp-top-row">
        <div>
            <div style="display:flex;align-items:baseline;gap:10px;flex-wrap:wrap;">
                <h1 style="font-size:17px;font-weight:700;margin:0;color:#111111;">{{ $pageTitle }}</h1>
                <span style="font-size:11.5px;color:#666666;">{{ $products->total() }} Products</span>
            </div>
            <nav class="ptl-breadcrumb" style="margin:8px 0 0;font-size:12.5px;color:#333;">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('shop.index') }}">Collections</a>
                <span>/</span>
                <span style="color:#111;">{{ $pageTitle }}</span>
            </nav>
        </div>

        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <button type="button" class="ptl-btn-pill ptl-btn-outline" style="padding:7px 16px;font-size:11.5px;display:none;" id="ptlMobileFilterOpenBtn"
                    onclick="document.getElementById('ptlFilterSidebar').classList.add('mobile-open')">
                FILTER BY
            </button>
            <form method="GET" action="{{ url()->current() }}">
                @foreach(request()->except(['sort', 'orderby', 'page']) as $k => $v)
                    @if(is_array($v))
                        @foreach($v as $sub)
                            <input type="hidden" name="{{ $k }}[]" value="{{ $sub }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endif
                @endforeach
                <div class="ptl-plp-sort-pill">
                    <span style="display:inline-flex;align-items:center;gap:6px;color:#4a4a4a;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#00b0b5" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="15" y2="12"/><line x1="3" y1="18" x2="9" y2="18"/></svg>
                        <span>Sort by:</span>
                    </span>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="popular" @selected($sort === 'popular')>Popular</option>
                        <option value="bestselling" @selected($sort === 'bestselling')>Best Selling</option>
                        <option value="latest" @selected($sort === 'latest')>Latest</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price - High to Low</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price - Low to High</option>
                        <option value="discount" @selected($sort === 'discount')>Discount</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <hr style="border:none;border-top:1px solid #eeeeee;margin:16px 0 22px;">

    <div class="ptl-plp-layout">
        {{-- EXACT Pantaloons Left FILTER BY Sidebar (All 10 Accordions Collapsed By Default) --}}
        <aside class="ptl-filter-sidebar" id="ptlFilterSidebar">
            <div class="ptl-filter-head">
                <span>FILTER BY</span>
                <div style="display:flex;gap:12px;align-items:center;">
                    <a href="{{ url()->current() }}" style="font-size:12px;color:#01afb5;font-weight:700;letter-spacing:1.06px;">CLEAR ALL</a>
                    <button type="button" onclick="document.getElementById('ptlFilterSidebar').classList.remove('mobile-open')"
                            style="background:none;border:none;font-size:22px;cursor:pointer;display:none;" class="js-mobile-filter-close">&times;</button>
                </div>
            </div>

            <form method="GET" action="{{ url()->current() }}" id="ptlFilterForm">
                @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                @foreach((array) request('fp', []) as $fpVal)
                    <input type="hidden" name="fp[]" value="{{ $fpVal }}">
                @endforeach

                {{-- 1. BRAND --}}
                <details class="ptl-filter-group">
                    <summary><span>BRAND</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <input type="text" id="ptlBrandSearchInput" placeholder="Search Brand"
                               style="width:100%;border:1px solid #e0e0e0;border-radius:4px;padding:6px 10px;font-size:12px;margin-bottom:8px;outline:none;">
                        <div class="ptl-filter-options" style="margin-top:4px;">
                            @foreach($allBrands as $b)
                                <label class="ptl-filter-check" data-brand-option="{{ $b->name }}">
                                    <input type="checkbox" name="brand[]" value="{{ $b->slug }}"
                                           @checked(in_array($b->slug, (array) request('brand', []), true))
                                           onchange="this.form.submit()">
                                    <span>{{ $b->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </details>

                {{-- 2. CATEGORY --}}
                <details class="ptl-filter-group">
                    <summary><span>CATEGORY</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <div class="ptl-filter-options" style="margin-top:0;">
                            @foreach($filterCategories as $fc)
                                <label class="ptl-filter-check">
                                    <input type="checkbox" name="cat[]" value="{{ $fc->slug }}"
                                           @checked(in_array($fc->slug, (array) request('cat', []), true))
                                           onchange="this.form.submit()">
                                    <span>{{ $fc->name }} ({{ $fc->products_count }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </details>

                {{-- 3. PRICE (Exact Light-Grey Box + Slider + Inputs + Black APPLY) --}}
                <details class="ptl-filter-group">
                    <summary><span>PRICE</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <div class="ptl-price-box">
                            <div style="display:flex;justify-content:space-between;font-size:11.5px;font-weight:700;margin-bottom:8px;">
                                <span>₹ 249</span>
                                <span>₹ 6499</span>
                            </div>
                            <input type="range" min="249" max="6499" value="{{ request('price_max', 6499) }}"
                                   oninput="document.getElementById('ptlPriceMaxInput').value=this.value"
                                   style="width:100%;accent-color:#111111;margin-bottom:10px;">
                            <div style="display:flex;align-items:center;gap:6px;">
                                <input type="number" name="price_min" value="{{ request('price_min', 249) }}" placeholder="₹ 249"
                                       style="width:100%;border:1px solid #d5d5d5;border-radius:6px;padding:6px 8px;font-size:12px;background:#fff;">
                                <span style="font-size:11.5px;color:#666;">to</span>
                                <input type="number" id="ptlPriceMaxInput" name="price_max" value="{{ request('price_max', 6499) }}" placeholder="₹ 6499"
                                       style="width:100%;border:1px solid #d5d5d5;border-radius:6px;padding:6px 8px;font-size:12px;background:#fff;">
                            </div>
                            <button type="submit" class="ptl-price-apply-btn">APPLY</button>
                        </div>
                    </div>
                </details>

                {{-- 4. GENDER --}}
                <details class="ptl-filter-group" id="ptlFilterGenderGroup">
                    <summary><span>GENDER</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <div class="ptl-filter-options" style="margin-top:0;">
                            @foreach($availableGenders as $g)
                                <label class="ptl-filter-check">
                                    <input type="checkbox" name="gender[]" value="{{ $g->gender }}"
                                           @checked(in_array($g->gender, (array) request('gender', []), true))
                                           onchange="this.form.submit()">
                                    <span>{{ $g->gender }} ({{ $g->total }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </details>

                {{-- 5. SIZES --}}
                <details class="ptl-filter-group">
                    <summary><span>SIZES</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <div class="ptl-size-pills" style="margin-top:0;">
                            @foreach(['XS', 'S', 'M', 'L', 'XL', '2XL', 'Onesize', '28', '30', '32', '34'] as $sz)
                                @php $checked = in_array($sz, (array) request('size', []), true); @endphp
                                <label class="ptl-size-pill-label {{ $checked ? 'checked' : '' }}">
                                    <input type="checkbox" name="size[]" value="{{ $sz }}" @checked($checked) onchange="this.form.submit()" style="display:none;">
                                    {{ $sz }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </details>

                {{-- 6. DISCOUNT --}}
                <details class="ptl-filter-group">
                    <summary><span>DISCOUNT</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <div class="ptl-filter-options" style="margin-top:0;">
                            @foreach([10 => '10% & above', 20 => '20% & above', 30 => '30% & above', 50 => '50% & above'] as $d => $label)
                                <label class="ptl-filter-check">
                                    <input type="radio" name="discount" value="{{ $d }}"
                                           @checked((int) request('discount') === $d)
                                           onchange="this.form.submit()">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </details>

                {{-- 7. OCCASION --}}
                <details class="ptl-filter-group">
                    <summary><span>OCCASION</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <div class="ptl-filter-options" style="margin-top:0;">
                            @foreach($availableOccasions as $occ)
                                <label class="ptl-filter-check">
                                    <input type="checkbox" name="occasion[]" value="{{ $occ }}"
                                           @checked(in_array($occ, (array) request('occasion', []), true))
                                           onchange="this.form.submit()">
                                    <span>{{ $occ }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </details>

                {{-- 8. COLOR --}}
                <details class="ptl-filter-group">
                    <summary><span>COLOR</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <div class="ptl-filter-options" style="margin-top:0;">
                            @foreach($availableColors as $c)
                                <label class="ptl-filter-check" style="justify-content:space-between;">
                                    <span style="display:inline-flex;align-items:center;gap:8px;">
                                        <input type="checkbox" name="color[]" value="{{ $c->color }}"
                                               @checked(in_array($c->color, (array) request('color', []), true))
                                               onchange="this.form.submit()">
                                        <span class="ptl-color-dot" style="background:{{ $c->color_hex ?: '#333' }};"></span>
                                        <span>{{ $c->color }}</span>
                                    </span>
                                    <span style="font-size:11.5px;color:#888;">{{ $c->total }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </details>

                {{-- 9. DELIVERY TIME --}}
                <details class="ptl-filter-group">
                    <summary><span>DELIVERY TIME</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body">
                        <label class="ptl-filter-check"><input type="checkbox" disabled><span>Express Delivery (24–48 hrs)</span></label>
                        <label class="ptl-filter-check" style="margin-top:6px;"><input type="checkbox" disabled><span>Store Pickup Available</span></label>
                    </div>
                </details>

                {{-- 10. MORE FILTERS (Exact Official Pantaloons Behavior) --}}
                <details class="ptl-filter-group ptl-more-filters-group">
                    <summary><span>MORE FILTERS</span><span class="ptl-chev">⌄</span></summary>
                    <div class="ptl-filter-body" style="text-align:center;padding:14px 8px;">
                        @if($multipleCategoriesSelected ?? false)
                            <div style="font-size:11.5px;color:#555;line-height:1.5;margin-bottom:10px;">
                                <strong>There are more than one categories</strong><br>
                                Select only one category to view More filter(s)
                            </div>
                            <a href="{{ route('category.show', 'women-tops') }}"
                               style="display:inline-block;border:1px solid var(--ptl-teal);color:var(--ptl-teal);border-radius:999px;padding:5px 12px;font-size:10.5px;font-weight:700;letter-spacing:0.6px;">
                                SELECT ONLY ONE CATEGORY
                            </a>
                        @else
                            <div style="text-align:left;display:flex;flex-direction:column;gap:8px;font-size:12.5px;">
                                <label class="ptl-filter-check"><input type="checkbox" name="badge" value="Just In" @checked(request('badge') === 'Just In') onchange="this.form.submit()"><span>Just In Styles</span></label>
                                <label class="ptl-filter-check"><input type="checkbox" name="badge" value="Best Seller" @checked(request('badge') === 'Best Seller') onchange="this.form.submit()"><span>Best Sellers Only</span></label>
                            </div>
                        @endif
                    </div>
                </details>
            </form>
        </aside>

        {{-- Right Main Grid Area --}}
        <div>
            {{-- Active Filters (N) Pills Bar --}}
            @if(!empty($activeFilters))
                <div class="ptl-active-filters-bar">
                    <div class="ptl-active-filters-title">Active Filters ({{ count($activeFilters) }})</div>
                    <ul class="ptl-active-chips">
                        @foreach($activeFilters as $af)
                            <li class="ptl-active-chip">
                                <span>{{ $af['label'] }}</span>
                                <a href="{{ $af['remove_url'] }}" title="Remove filter">&times;</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($products->isEmpty())
                <div style="text-align:center;padding:64px 20px;background:#fafafa;border-radius:14px;">
                    <h3 style="font-family:var(--font-serif);font-size:24px;margin:0 0 8px;">No matching styles found</h3>
                    <p style="color:#666;margin:0 0 20px;">Try clearing a few filters or exploring our latest arrivals.</p>
                    <a href="{{ route('shop.index') }}" class="ptl-btn-pill">EXPLORE ALL STYLES</a>
                </div>
            @else
                <div class="ptl-product-grid" id="ptlPlpProductGrid" data-total-count="{{ $products->total() }}" data-page-title="{{ $pageTitle }}">
                    @foreach($products as $idx => $product)
                        @if($idx === 11 && $plpPromo)
                            <a href="{{ url($plpPromo->link_url) }}" class="ptl-plp-promo-card">
                                <img src="{{ $plpPromo->desktop_image_url }}" alt="{{ $plpPromo->title }}">
                                <div class="ptl-plp-promo-body">
                                    <div style="font-size:11px;letter-spacing:1.6px;color:var(--ptl-yellow);font-weight:700;">WINTER STORE</div>
                                    <h3 style="font-family:var(--font-serif);font-size:21px;margin:4px 0 6px;font-weight:500;">{{ $plpPromo->title }}</h3>
                                    <span class="ptl-btn-pill" style="padding:7px 16px;font-size:11px;">{{ $plpPromo->cta_text ?: 'SHOP NOW' }}</span>
                                </div>
                            </a>
                        @endif
                        @include('storefront.partials.product-card', ['product' => $product, 'showQuickView' => true])
                    @endforeach
                </div>

                @if($products->hasPages())
                    <div style="margin-top:38px;display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="ptl-btn-pill ptl-btn-outline" style="min-width:170px;">LOAD MORE</a>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

{{-- Mobile Floating Scroll Counter / Back-to-Top Pill (Video 01:06 & 01:10) --}}
<button type="button" class="ptl-mobile-scroll-pill" id="ptlMobileScrollPill" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="Scroll to top">
    <span class="ptl-scroll-pill-title">{{ $pageTitle }}</span>
    <span class="ptl-scroll-pill-sep">|</span>
    <span id="ptlMobileScrollCount">1/{{ $products->total() }}</span>
    <span>↑</span>
</button>

{{-- Mobile Slide-Up Sort Sheet --}}
<div class="ptl-modal-backdrop ptl-sheet-backdrop" id="ptlMobileSortSheet">
    <div class="ptl-bottom-sheet">
        <div class="ptl-sheet-head">
            <span>SORT BY</span>
            <button type="button" data-close-modal="ptlMobileSortSheet" aria-label="Close">&times;</button>
        </div>
        <form method="GET" action="{{ url()->current() }}" class="ptl-sheet-options">
            @foreach(request()->except(['sort', 'orderby', 'page']) as $k => $v)
                @if(is_array($v))
                    @foreach($v as $sub)
                        <input type="hidden" name="{{ $k }}[]" value="{{ $sub }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endif
            @endforeach
            @foreach([
                'popular' => 'Popular',
                'bestselling' => 'Best Selling',
                'latest' => 'Latest Arrivals',
                'price_desc' => 'Price - High to Low',
                'price_asc' => 'Price - Low to High',
                'discount' => 'Highest Discount',
            ] as $val => $label)
                <button type="submit" name="sort" value="{{ $val }}" class="ptl-sheet-option {{ $sort === $val ? 'active' : '' }}">
                    <span>{{ $label }}</span>
                    <span class="ptl-sheet-radio"></span>
                </button>
            @endforeach
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function ptlOpenMobileFilter(section) {
    const sidebar = document.getElementById('ptlFilterSidebar');
    if (!sidebar) return;
    sidebar.classList.add('mobile-open');
    if (section === 'gender') {
        const g = document.getElementById('ptlFilterGenderGroup');
        if (g) {
            g.open = true;
            g.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}
</script>
@endpush

@push('styles')
<style>
@media (max-width: 1024px) {
    #ptlMobileFilterOpenBtn { display: inline-flex !important; }
    .js-mobile-filter-close { display: inline-block !important; }
}
</style>
@endpush
