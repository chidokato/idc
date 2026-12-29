@extends('layout.index')

@section('body_class', 'home-gh')
@section('gh_layout', '1')

@section('title'){{ $setting->title ? $setting->title : $setting->name }}@endsection
@section('description') {{ $setting->description }} @endsection
@section('robots'){{ 'index, follow' }}@endsection
@section('url'){{ asset('') }}@endsection
@section('img'){{ asset('data/images/logo_-01.png') }}@endsection

@section('css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&display=swap" rel="stylesheet">
<link href="assets/css/home-gh.css?v=14" rel="stylesheet">
@endsection

@php
    $imgExists = function (?string $file): bool {
        return !empty($file) && file_exists(public_path('data/images/' . $file));
    };
    $imgSrc = function (?string $file) use ($imgExists): string {
        return $imgExists($file) ? 'data/images/' . $file : 'data/no_image.jpg';
    };
    $formatPrice = function ($p): string {
        $price = is_numeric($p->price) ? (float) $p->price : 0;
        $priceMax = is_numeric($p->price_max) ? (float) $p->price_max : 0;
        if ($price <= 0) {
            return __('site.contact_price');
        }
        $fmt = function (float $val): string {
            if ($val >= 1000000000) {
                return rtrim(rtrim(number_format($val / 1000000000, 2, '.', ''), '0'), '.') . ' ' . __('site.billion');
            }
            return rtrim(rtrim(number_format($val / 1000000, 1, '.', ''), '0'), '.') . ' ' . __('site.million') . '/m²';
        };
        $out = $fmt($price);
        if ($priceMax > $price) {
            $out .= ' – ' . ($priceMax >= 1000000000
                ? rtrim(rtrim(number_format($priceMax / 1000000000, 2, '.', ''), '0'), '.') . ' ' . __('site.billion')
                : rtrim(rtrim(number_format($priceMax / 1000000, 1, '.', ''), '0'), '.') . ' ' . __('site.million'));
        }
        return $out;
    };

    $northSlugs = ['thanh-pho-ha-noi', 'bac-ninh', 'thai-nguyen', 'thanh-pho-hai-phong', 'hung-yen', 'quang-ninh', 'phu-tho', 'ninh-binh', 'hai-duong', 'vinh-phuc', 'bac-giang', 'lao-cai', 'hoa-binh', 'nam-dinh', 'thai-binh', 'lang-son', 'tuyen-quang', 'cao-bang', 'dien-bien', 'lai-chau', 'son-la', 'ha-giang', 'bac-kan', 'yen-bai', 'ha-nam'];
    $centralSlugs = ['thanh-pho-da-nang', 'khanh-hoa', 'quang-tri', 'thua-thien-hue', 'thanh-pho-hue', 'quang-nam', 'quang-ngai', 'binh-dinh', 'phu-yen', 'nghe-an', 'ha-tinh', 'thanh-hoa', 'quang-binh', 'ninh-thuan', 'binh-thuan', 'gia-lai', 'dak-lak', 'dak-nong', 'kon-tum', 'lam-dong'];

    $getRegion = function (?string $provSlug) use ($northSlugs, $centralSlugs): string {
        if (!$provSlug) return 'north';
        if (in_array($provSlug, $northSlugs, true)) return 'north';
        if (in_array($provSlug, $centralSlugs, true)) return 'central';
        return 'south';
    };

    $hotlineRaw = $setting->hotline ?? '';
    $hotlineClean = preg_replace('/[^0-9+]/', '', $hotlineRaw);
    $hotlineFmt = strlen($hotlineClean) === 10
        ? substr($hotlineClean, 0, 4) . '.' . substr($hotlineClean, 4, 3) . '.' . substr($hotlineClean, 7)
        : $hotlineRaw;

    // Build Hero slides prioritizing clean full-bleed project renders
    $heroSlides = collect();
    foreach ($product->filter(fn($p) => $imgExists($p->img))->take(6) as $p) {
        $heroSlides->push([
            'badge' => $p->monopoly ? __('site.monopoly') : ($p->new_product ? __('site.new_launch') : ($p->Category?->name ?? 'Dự án nổi bật')),
            'loc' => trim($p->Province?->name ?? 'Việt Nam'),
            'title' => $p->name ?: 'Indochine Real Estate',
            'desc' => \Illuminate\Support\Str::limit(trim(strip_tags((string) $p->detail)), 130) ?: __('site.featured_projects_desc'),
            'img' => $imgSrc($p->img),
            'url' => locale_url(($p->Category?->slug ?? 'du-an') . '/' . $p->slug),
            'price' => $formatPrice($p),
        ]);
    }
    foreach ($allProjects->filter(fn($p) => $imgExists($p->img) && !$product->pluck('id')->contains($p->id))->take(3) as $p) {
        if ($heroSlides->count() >= 7) break;
        $heroSlides->push([
            'badge' => $p->monopoly ? __('site.monopoly') : ($p->new_product ? __('site.new_launch') : ($p->Category?->name ?? 'Dự án nổi bật')),
            'loc' => trim($p->Province?->name ?? 'Việt Nam'),
            'title' => $p->name ?: 'Indochine Real Estate',
            'desc' => \Illuminate\Support\Str::limit(trim(strip_tags((string) $p->detail)), 130) ?: __('site.featured_projects_desc'),
            'img' => $imgSrc($p->img),
            'url' => locale_url(($p->Category?->slug ?? 'du-an') . '/' . $p->slug),
            'price' => $formatPrice($p),
        ]);
    }
    if ($heroSlides->isEmpty()) {
        $heroSlides->push([
            'badge' => 'INDOCHINE',
            'loc' => 'Việt Nam',
            'title' => 'Indochine Real Estate',
            'desc' => __('site.featured_projects_desc'),
            'img' => 'assets/images/cover.jpg',
            'url' => locale_url('du-an'),
            'price' => '',
        ]);
    }

    // Build structured project payload for interactive Vietnam Explorer
    $explorerProjects = $allProjects->map(function ($p) use ($imgExists, $imgSrc, $formatPrice, $getRegion) {
        $provSlug = $p->Province?->getRawOriginal('slug') ?: ($p->Province?->slug ?? '');
        $provName = $p->Province?->name ?? '';
        $shortProv = preg_replace('/^(Thành phố|Tỉnh)\s+/u', '', $provName);
        return [
            'id' => $p->id,
            'name' => (string) ($p->name ?? ''),
            'loc' => $shortProv ?: 'Việt Nam',
            'provId' => (int) ($p->province_id ?? 0),
            'provName' => $shortProv,
            'region' => $getRegion($provSlug),
            'catId' => (int) ($p->category_id ?? 0),
            'catName' => (string) ($p->Category?->name ?? 'Dự án'),
            'price' => $formatPrice($p),
            'url' => locale_url(($p->Category?->slug ?? 'du-an') . '/' . $p->slug),
            'img' => $imgSrc($p->img),
            'hasImg' => $imgExists($p->img),
            'monopoly' => (int) ($p->monopoly ?? 0) === 1,
            'newLaunch' => (int) ($p->new_product ?? 0) === 1,
            'hot' => $p->hot === 'true',
        ];
    })->filter(fn($x) => $x['name'] !== '')->values();

    $regionCounts = [
        'all' => $explorerProjects->count(),
        'north' => $explorerProjects->where('region', 'north')->count(),
        'central' => $explorerProjects->where('region', 'central')->count(),
        'south' => $explorerProjects->where('region', 'south')->count(),
    ];

    $explorerProvinces = $explorerProjects
        ->filter(fn($x) => $x['provId'] > 0 && $x['provName'] !== '')
        ->groupBy('provId')
        ->map(function ($items, $provId) {
            $first = $items->first();
            return [
                'id' => (int) $provId,
                'name' => $first['provName'],
                'region' => $first['region'],
                'count' => $items->count(),
            ];
        })
        ->sortByDesc('count')
        ->values();

    $bentoProjects = $allProjects
        ->filter(fn($p) => $imgExists($p->img) && filled($p->name))
        ->take(7)
        ->values();

    $spotProvinces = $provinces
        ->filter(fn($pr) => $imgExists($pr->img))
        ->take(4)
        ->values();

    $aboutBg = $imgSrc(optional($bentoProjects->get(1))->img ?: optional($spotProvinces->get(0))->img);
    $contactBg = $imgSrc(optional($bentoProjects->get(2))->img ?: optional($spotProvinces->get(1))->img);

    $marqueeProjects = $allProjects->filter(fn($p) => filled($p->name))->take(28)->values();
@endphp

@section('content')
@include('layout.popup')

{{-- ================= SECTION 1: HERO CAROUSEL ================= --}}
<section class="gh-hero" id="ghHero">
    <div class="gh-hero-slides" id="ghHeroSlides">
        @foreach($heroSlides as $idx => $slide)
            <div class="gh-hero-slide {{ $idx === 0 ? 'active' : '' }}" data-idx="{{ $idx }}">
                <div class="gh-hero-slide-bg" style="background-image: url('{{ $slide['img'] }}');"></div>
            </div>
        @endforeach
    </div>

    <div class="gh-hero-inner">
        <div class="gh-hero-content">
            <div class="gh-hero-badge" id="ghHeroBadge">{{ $heroSlides[0]['badge'] }}</div>
            <div class="gh-hero-loc" id="ghHeroLoc">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>{{ $heroSlides[0]['loc'] }}</span>
            </div>
            <h1 class="gh-hero-title" id="ghHeroTitle">{{ $heroSlides[0]['title'] }}</h1>
            <p class="gh-hero-desc" id="ghHeroDesc">{{ $heroSlides[0]['desc'] }}</p>
            <div class="gh-hero-cta">
                <a href="{{ $heroSlides[0]['url'] }}" class="gh-btn gh-btn-gold" id="ghHeroLink">
                    <span>Khám phá dự án</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
                <a href="#gh-contact" class="gh-btn gh-btn-glass" id="ghHeroQuoteBtn" data-project="{{ $heroSlides[0]['title'] }}">
                    {{ __('site.get_price_list') }}
                </a>
            </div>
        </div>

        <div class="gh-hero-bottom">
            <div class="gh-hero-controls">
                <div class="gh-hero-counter">
                    <span class="cur" id="ghHeroCur">01</span>
                    <span class="sep"></span>
                    <span class="tot">{{ str_pad((string) $heroSlides->count(), 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="gh-hero-btns">
                    <button type="button" class="gh-circle-btn" id="ghHeroPrev" aria-label="Previous slide">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    </button>
                    <button type="button" class="gh-circle-btn" id="ghHeroNext" aria-label="Next slide">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                    <button type="button" class="gh-circle-btn" id="ghHeroPause" aria-label="Pause or play autoplay">
                        <svg id="ghIconPause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"></rect><rect x="14" y="4" width="4" height="16" rx="1"></rect></svg>
                        <svg id="ghIconPlay" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="display:none;"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    </button>
                </div>
            </div>

            <div class="gh-hero-thumbs" id="ghHeroThumbs">
                @foreach($heroSlides as $idx => $slide)
                    <button type="button" class="gh-hero-thumb {{ $idx === 0 ? 'active' : '' }}" data-idx="{{ $idx }}">
                        <div class="gh-hero-thumb-img">
                            <img src="{{ $slide['img'] }}" alt="{{ $slide['title'] }}" loading="{{ $idx < 3 ? 'eager' : 'lazy' }}">
                            <span class="gh-hero-thumb-progress"></span>
                        </div>
                        <span class="gh-hero-thumb-label">{{ $slide['title'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ================= SECTION 2: PROJECT TICKER MARQUEE ================= --}}
<div class="gh-marquee" aria-label="Danh sách dự án Indochine">
    <div class="gh-marquee-track">
        @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
            @foreach($marqueeProjects as $mp)
                <div class="gh-marquee-item">
                    <a href="{{ locale_url(($mp->Category?->slug ?? 'du-an') . '/' . $mp->slug) }}">{{ $mp->name }}</a>
                    <span class="gh-marquee-diamond" aria-hidden="true"></span>
                </div>
            @endforeach
        @endfor
    </div>
</div>

{{-- ================= SECTION 3: INTERACTIVE VIETNAM MAP & EXPLORER ================= --}}
<section class="gh-explorer gh-pattern-section" id="gh-explorer">
    <div class="gh-container">
        <div class="gh-sec-head">
            <div>
                <h2 class="gh-sec-title">Toàn bộ dự án<br><em class="gh-em">trên khắp Việt Nam</em></h2>
                <p class="gh-sec-sub">Chọn một miền trên bản đồ hoặc lọc theo tỉnh thành, loại hình để khám phá {{ $totalProjects }} dự án đang phân phối bởi Indochine.</p>
            </div>
            <div class="gh-region-tabs" id="ghRegionTabs">
                <button type="button" class="gh-region-tab active" data-region="all">Cả nước <span class="cnt">{{ $regionCounts['all'] }}</span></button>
                <button type="button" class="gh-region-tab" data-region="north">Miền Bắc <span class="cnt">{{ $regionCounts['north'] }}</span></button>
                <button type="button" class="gh-region-tab" data-region="central">Miền Trung <span class="cnt">{{ $regionCounts['central'] }}</span></button>
                <button type="button" class="gh-region-tab" data-region="south">Miền Nam <span class="cnt">{{ $regionCounts['south'] }}</span></button>
            </div>
        </div>

        <div class="gh-explorer-grid">
            {{-- Left Sticky Creative Interactive Vietnam SVG Map (transparent on site bg) --}}
            <div class="gh-map-card" id="ghMapCard">
                <div class="gh-map-stage">
                    <div class="vn-map-wrap" id="vnMapWrap">
                        @include('pages.partials.vietnam_map_svg')

                        <button type="button" class="gh-map-pin vn-badge-pill vn-badge-north" data-region="north" aria-label="Miền Bắc - {{ $regionCounts['north'] }} dự án">
                            <span class="gh-map-pin-num">{{ $regionCounts['north'] }}</span>
                            <span class="gh-map-pin-text">Miền Bắc</span>
                        </button>

                        <button type="button" class="gh-map-pin vn-badge-pill vn-badge-central" data-region="central" aria-label="Miền Trung - {{ $regionCounts['central'] }} dự án">
                            <span class="gh-map-pin-num">{{ $regionCounts['central'] }}</span>
                            <span class="gh-map-pin-text">Miền Trung</span>
                        </button>

                        <button type="button" class="gh-map-pin vn-badge-pill vn-badge-south" data-region="south" aria-label="Miền Nam - {{ $regionCounts['south'] }} dự án">
                            <span class="gh-map-pin-num">{{ $regionCounts['south'] }}</span>
                            <span class="gh-map-pin-text">Miền Nam</span>
                        </button>

                        <div class="vn-hub-tooltip" id="vnHubTooltip" role="status" aria-live="polite"></div>
                    </div>
                </div>
            </div>

            {{-- Right Interactive Panel --}}
            <div class="gh-panel">
                <div class="gh-search-row">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" class="gh-search-input" id="ghSearchInput" placeholder="Gõ tên dự án hoặc tỉnh thành...">
                </div>

                <div class="gh-prov-pills" id="ghProvPills"></div>

                <div class="gh-filter-bar">
                    <div class="gh-filter-count" id="ghFilterCount">{{ $regionCounts['all'] }} dự án</div>
                    <div class="gh-filter-controls">
                        <button type="button" class="gh-filter-chip" id="ghChipMonopoly">{{ __('site.monopoly') }}</button>
                        <select class="gh-filter-select" id="ghCatSelect" aria-label="Loại hình dự án">
                            <option value="0">Mọi loại hình</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="gh-proj-grid" id="ghProjGrid"></div>

                <div class="gh-panel-foot">
                    <button type="button" class="gh-btn gh-btn-gold" id="ghLoadMore">Xem thêm dự án</button>
                    <a href="{{ locale_url('du-an') }}" class="gh-link-underline">Trang tất cả dự án →</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= SECTION 4: WARM CREAM BENTO SHOWCASE ================= --}}
@if($bentoProjects->count() > 0)
<section class="gh-featured" id="gh-featured">
    <div class="gh-container">
        <div class="gh-sec-head">
            <div>
                <h2 class="gh-sec-title">{{ __('site.featured_projects') }},<br><em class="gh-em">dấu ấn riêng của Indochine</em></h2>
            </div>
            <div style="max-width: 420px;">
                <p class="gh-sec-sub mt-0 mb-3">{{ __('site.featured_projects_desc') }}</p>
                <a href="{{ locale_url('du-an') }}" class="gh-link-underline">{{ __('site.view_all') }} dự án →</a>
            </div>
        </div>

        <div class="gh-bento-top">
            @foreach($bentoProjects->take(3) as $idx => $bp)
                <a href="{{ locale_url(($bp->Category?->slug ?? 'du-an') . '/' . $bp->slug) }}" class="gh-bento-card {{ $idx === 0 ? 'big' : '' }}">
                    <img src="{{ $imgSrc($bp->img) }}" alt="{{ $bp->name }}" loading="lazy">
                    <span class="gh-bento-pill">{{ $bp->Province?->name ? preg_replace('/^(Thành phố|Tỉnh)\s+/u', '', $bp->Province->name) : ($bp->Category?->name ?? 'Indochine') }}</span>
                    <div class="gh-bento-overlay">
                        <h3 class="gh-bento-title">{{ $bp->name }}</h3>
                        @if($idx === 0)
                            <p class="gh-bento-desc">{{ \Illuminate\Support\Str::limit(trim(strip_tags((string) $bp->detail)), 140) ?: 'Dự án được phân phối trọng điểm bởi Indochine Real Estate.' }}</p>
                        @endif
                        <div class="gh-bento-meta">
                            <span class="gh-bento-price">{{ $formatPrice($bp) }}</span>
                            @if($idx === 0)
                                <span class="gh-btn gh-btn-gold" style="padding:10px 20px; font-size:14px;">Khám phá dự án</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        @if($bentoProjects->count() > 3)
            <div class="gh-bento-mini-kicker">
                <h3>Dự án đang phân phối</h3>
                <a href="{{ locale_url('du-an') }}" class="gh-link-underline">Xem toàn bộ {{ $totalProjects }} dự án</a>
            </div>
            <div class="gh-bento-subrow">
                @foreach($bentoProjects->slice(3, 4) as $bp)
                    <a href="{{ locale_url(($bp->Category?->slug ?? 'du-an') . '/' . $bp->slug) }}" class="gh-bento-card gh-bento-mini">
                        <img src="{{ $imgSrc($bp->img) }}" alt="{{ $bp->name }}" loading="lazy">
                        <span class="gh-bento-pill">{{ $bp->Province?->name ? preg_replace('/^(Thành phố|Tỉnh)\s+/u', '', $bp->Province->name) : 'Việt Nam' }}</span>
                        <div class="gh-bento-overlay">
                            <h3 class="gh-bento-title">{{ $bp->name }}</h3>
                            <span class="gh-bento-price">{{ $formatPrice($bp) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endif

{{-- ================= SECTION 5: ATMOSPHERIC PROVINCE SPOTLIGHT ================= --}}
@if($spotProvinces->count() > 0)
<section class="gh-spotlight" id="ghSpotlight">
    <div class="gh-spot-bgs">
        @foreach($spotProvinces as $idx => $pr)
            <div class="gh-spot-bg {{ $idx === 0 ? 'active' : '' }}" data-idx="{{ $idx }}" style="background-image: url('{{ $imgSrc($pr->img) }}');"></div>
        @endforeach
    </div>

    <div class="gh-container gh-spot-inner">
        <div class="gh-spot-copy">
            <div class="gh-spot-eyebrow">Điểm nóng bất động sản</div>
            <h2 class="gh-spot-title" id="ghSpotTitle">{{ $spotProvinces[0]->name }}</h2>
            <p class="gh-spot-desc" id="ghSpotDesc">Khám phá {{ $spotProvinces[0]->Post->count() }} dự án tiềm năng đang được phân phối và cập nhật giỏ hàng mới nhất tại {{ $spotProvinces[0]->name }}.</p>
            <a href="{{ locale_url('location/' . $spotProvinces[0]->slug) }}" class="gh-btn gh-btn-gold" id="ghSpotLink">Xem dự án tại khu vực</a>
        </div>

        <div class="gh-spot-tabs" id="ghSpotTabs">
            @foreach($spotProvinces as $idx => $pr)
                @php $cleanProv = preg_replace('/^(Thành phố|Tỉnh)\s+/u', '', $pr->name); @endphp
                <button type="button" class="gh-spot-tab {{ $idx === 0 ? 'active' : '' }}"
                        data-idx="{{ $idx }}"
                        data-title="{{ $pr->name }}"
                        data-desc="Khám phá {{ $pr->Post->count() }} dự án tiềm năng đang được phân phối và cập nhật giỏ hàng mới nhất tại {{ $pr->name }}."
                        data-url="{{ locale_url('location/' . $pr->slug) }}">
                    <span class="gh-spot-tab-title">{{ $cleanProv }}</span>
                    <span class="gh-spot-tab-sub gh-num">{{ $pr->Post->count() }} {{ __('site.products_count') }}</span>
                </button>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= SECTION 5B: INDOCHINE BRAND VALUES / ECOSYSTEM ================= --}}
<section class="gh-values gh-pattern-section" id="gh-values">
    <div class="gh-container">
        <div class="gh-sec-head">
            <div>
                <div class="gh-eyebrow">INDOCHINE · ECOSYSTEM</div>
                <h2 class="gh-sec-title">Hệ sinh thái giá trị <em class="gh-em">bền vững</em></h2>
            </div>
            <p class="gh-sec-sub">Từ nghiên cứu thị trường, phân phối độc quyền đến tư vấn đầu tư và quản lý tài sản — kiến tạo chuẩn mực dịch vụ bất động sản cao cấp theo bản sắc Đông Dương.</p>
        </div>

        <div class="gh-values-grid">
            <article class="gh-value-card">
                <div class="gh-value-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/><path d="M9 10h.01"/><path d="M15 10h.01"/></svg>
                </div>
                <span class="gh-value-num">01</span>
                <h3>Phân phối độc quyền</h3>
                <p>Hợp tác chiến lược cùng các chủ đầu tư hàng đầu, mang đến quỹ căn đẹp nhất cùng chính sách và bảng giá gốc minh bạch.</p>
            </article>

            <article class="gh-value-card">
                <div class="gh-value-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </div>
                <span class="gh-value-num">02</span>
                <h3>Tư vấn đa ngôn ngữ</h3>
                <p>Đội ngũ chuyên viên phục vụ khách hàng trong nước và nhà đầu tư quốc tế bằng 5 ngôn ngữ: Việt, Anh, Trung, Hàn và Nhật.</p>
            </article>

            <article class="gh-value-card">
                <div class="gh-value-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                </div>
                <span class="gh-value-num">03</span>
                <h3>Pháp lý chuẩn chỉnh</h3>
                <p>Thẩm định hồ sơ dự án rõ ràng, hỗ trợ trọn gói thủ tục đặt cọc, hợp đồng mua bán, vay vốn và sở hữu cho người nước ngoài.</p>
            </article>

            <article class="gh-value-card">
                <div class="gh-value-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </div>
                <span class="gh-value-num">04</span>
                <h3>Đồng hành sau bàn giao</h3>
                <p>Kết nối giải pháp nội thất, khai thác cho thuê, quản lý tài sản và chuyển nhượng nhằm tối ưu biên độ tăng trưởng dài hạn.</p>
            </article>
        </div>
    </div>
</section>

{{-- ================= SECTION 6: ABOUT & KEY METRICS ================= --}}
<section class="gh-about" id="gh-about">
    <div class="gh-about-bg" style="background-image: url('{{ $aboutBg }}');"></div>
    <div class="gh-container gh-about-inner">
        <div class="gh-about-top">
            <h2>Một đầu mối cho <em class="gh-em">cả hành trình sở hữu</em></h2>
            <p>Phát triển, phân phối, quản lý và tư vấn đầu tư bất động sản trên khắp ba miền Bắc – Trung – Nam. Đội ngũ chuyên viên Indochine đồng hành cùng khách hàng trong nước và quốc tế bằng 5 ngôn ngữ.</p>
            <a href="{{ locale_url('gioi-thieu') }}" class="gh-btn gh-btn-gold">Tìm hiểu về Indochine</a>
        </div>

        <div class="gh-stats-row">
            <div class="gh-stat">
                <div class="gh-stat-num">10+</div>
                <div class="gh-stat-label">năm kinh nghiệm thị trường</div>
            </div>
            <div class="gh-stat">
                <div class="gh-stat-num">20+</div>
                <div class="gh-stat-label">chi nhánh &amp; văn phòng</div>
            </div>
            <div class="gh-stat">
                <div class="gh-stat-num">200+</div>
                <div class="gh-stat-label">chuyên viên tư vấn</div>
            </div>
            <div class="gh-stat">
                <div class="gh-stat-num">{{ $totalProjects }}+</div>
                <div class="gh-stat-label">dự án đang phân phối</div>
            </div>
            <div class="gh-stat">
                <div class="gh-stat-num">5</div>
                <div class="gh-stat-label">ngôn ngữ hỗ trợ</div>
            </div>
        </div>

        <div class="gh-pillars">
            <div class="gh-pillar">
                <h4>Bảng giá &amp; chính sách cập nhật</h4>
                <p>Giá niêm yết và giỏ hàng mới nhất theo từng đợt mở bán trực tiếp từ chủ đầu tư.</p>
            </div>
            <div class="gh-pillar">
                <h4>Pháp lý minh bạch</h4>
                <p>Hồ sơ dự án rõ ràng, hỗ trợ thủ tục trọn gói cho khách hàng Việt Nam và người nước ngoài.</p>
            </div>
            <div class="gh-pillar">
                <h4>Đồng hành sau bàn giao</h4>
                <p>Tư vấn khai thác cho thuê, quản lý tài sản và chuyển nhượng lâu dài.</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= SECTION 7: EDITORIAL NEWS BENTO GRID ================= --}}
@if($news->count() > 0)
<section class="gh-news gh-pattern-section" id="gh-news">
    <div class="gh-container">
        <div class="gh-sec-head">
            <div>
                <h2 class="gh-sec-title">Tin thị trường <em class="gh-em">mới nhất</em></h2>
                <p class="gh-sec-sub">{{ __('site.news_desc') }}</p>
            </div>
            <a href="{{ locale_url('tin-tuc') }}" class="gh-link-underline">Tất cả tin tức →</a>
        </div>

        <div class="gh-news-grid">
            @foreach($news as $idx => $n)
                @php
                    $isFeat = $idx === 0;
                    $isWide = ($idx === $news->count() - 1) && $news->count() >= 6;
                    $nDate = $n->updated_at ? $n->updated_at->format('d/m/Y') : ($n->created_at ? $n->created_at->format('d/m/Y') : '');
                @endphp
                <a href="{{ locale_url(($n->Category?->slug ?? 'tin-tuc') . '/' . $n->slug) }}"
                   class="gh-news-card {{ $isFeat ? 'featured' : ($isWide ? 'wide' : '') }}">
                    <div class="gh-news-card-media">
                        <img src="{{ $imgSrc($n->img) }}" alt="{{ $n->name }}" loading="lazy">
                    </div>
                    <div class="gh-news-card-body">
                        @if($nDate)
                            <div class="gh-news-date">{{ $nDate }}</div>
                        @endif
                        <h3 class="gh-news-title">{{ $n->name }}</h3>
                        @if($isFeat || $isWide)
                            <p class="gh-news-excerpt">{{ \Illuminate\Support\Str::limit(trim(strip_tags((string) $n->detail)), 140) }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= SECTION 8: CONTACT / PRICE LIST CTA ================= --}}
<section class="gh-contact" id="gh-contact">
    <div class="gh-contact-bg" style="background-image: url('{{ $contactBg }}');"></div>
    <div class="gh-container">
        <div class="gh-contact-grid">
            <div class="gh-contact-info">
                <h2>Nhận bảng giá và<br><em class="gh-em">giỏ hàng mới nhất</em></h2>
                <p>Chuyên viên Indochine sẽ liên hệ lại trong giờ làm việc để gửi bảng giá gốc, chính sách ưu đãi và danh sách căn còn trống phù hợp nhất với nhu cầu của anh chị.</p>
                @if($hotlineClean)
                    <a href="tel:{{ $hotlineClean }}" class="gh-contact-phone">{{ $hotlineFmt }}</a>
                @endif
                <div class="gh-contact-hours">Zalo cùng số. Giờ làm việc 08:30 – 17:30, Thứ Hai đến Thứ Bảy.</div>
            </div>

            <div class="gh-form-card">
                <form method="post" action="{{ locale_url('question') }}" id="ghContactForm">
                    @csrf
                    <input type="hidden" name="url" id="ghContactUrl" value="">
                    <div class="gh-field">
                        <label for="ghName">Họ và tên *</label>
                        <input type="text" id="ghName" name="name" class="gh-input" placeholder="Nguyễn Văn A" required>
                    </div>
                    <div class="gh-field">
                        <label for="ghPhone">Số điện thoại *</label>
                        <input type="tel" id="ghPhone" name="phone" class="gh-input" placeholder="09xx xxx xxx" required>
                    </div>
                    <div class="gh-field">
                        <label for="ghEmail">Email</label>
                        <input type="email" id="ghEmail" name="email" class="gh-input" placeholder="ten@gmail.com">
                    </div>
                    <div class="gh-field">
                        <label for="ghProject">Dự án quan tâm</label>
                        <select id="ghProject" name="content" class="gh-select">
                            <option value="Cần tư vấn dự án">Chưa chọn, cần tư vấn</option>
                            @foreach($allProjects->filter(fn($p) => filled($p->name))->take(30) as $op)
                                <option value="{{ $op->name }}">{{ $op->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="gh-btn gh-btn-gold w-100 mt-2">Gửi yêu cầu nhận bảng giá</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
<script>
(function () {
    const heroSlidesData = @json($heroSlides->values());
    const projectsData = @json($explorerProjects->values());
    const provincesData = @json($explorerProvinces->values());

    // 1. Navbar scroll state & Floating Action Bar
    const nav = document.getElementById('ghNav');
    const floatBar = document.getElementById('ghFloatBar');
    const onScroll = () => {
        const y = window.scrollY || 0;
        if (nav) nav.classList.toggle('scrolled', y > 40);
        if (floatBar) floatBar.classList.toggle('visible', y > 520);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const scrollTopBtn = document.getElementById('ghScrollTop');
    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // 2. Mobile drawer
    const drawer = document.getElementById('ghDrawer');
    const backdrop = document.getElementById('ghDrawerBackdrop');
    const openBtn = document.getElementById('ghMobileOpen');
    const closeBtn = document.getElementById('ghMobileClose');
    const toggleDrawer = (open) => {
        if (!drawer || !backdrop) return;
        drawer.classList.toggle('open', open);
        backdrop.classList.toggle('open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        document.body.style.overflow = open ? 'hidden' : '';
    };
    if (openBtn) openBtn.addEventListener('click', () => toggleDrawer(true));
    if (closeBtn) closeBtn.addEventListener('click', () => toggleDrawer(false));
    if (backdrop) backdrop.addEventListener('click', () => toggleDrawer(false));

    // 3. Hero Carousel
    const heroEl = document.getElementById('ghHero');
    const thumbsWrap = document.getElementById('ghHeroThumbs');
    const slideEls = Array.from(document.querySelectorAll('.gh-hero-slide'));
    const thumbEls = Array.from(document.querySelectorAll('.gh-hero-thumb'));
    const badgeEl = document.getElementById('ghHeroBadge');
    const locEl = document.querySelector('#ghHeroLoc span');
    const titleEl = document.getElementById('ghHeroTitle');
    const descEl = document.getElementById('ghHeroDesc');
    const linkEl = document.getElementById('ghHeroLink');
    const quoteBtn = document.getElementById('ghHeroQuoteBtn');
    const curEl = document.getElementById('ghHeroCur');
    const prevBtn = document.getElementById('ghHeroPrev');
    const nextBtn = document.getElementById('ghHeroNext');
    const pauseBtn = document.getElementById('ghHeroPause');
    const iconPause = document.getElementById('ghIconPause');
    const iconPlay = document.getElementById('ghIconPlay');

    let curSlide = 0;
    let paused = false;
    let timer = null;

    function goSlide(idx) {
        if (!heroSlidesData.length) return;
        curSlide = (idx + heroSlidesData.length) % heroSlidesData.length;
        const data = heroSlidesData[curSlide];

        slideEls.forEach((el, i) => el.classList.toggle('active', i === curSlide));
        thumbEls.forEach((el, i) => {
            el.classList.remove('active');
            if (i === curSlide) {
                void el.offsetWidth;
                el.classList.add('active');
                if (thumbsWrap) {
                    const targetLeft = el.offsetLeft - thumbsWrap.clientWidth / 2 + el.clientWidth / 2;
                    thumbsWrap.scrollTo({ left: Math.max(0, targetLeft), behavior: 'smooth' });
                }
            }
        });

        if (badgeEl) badgeEl.textContent = data.badge;
        if (locEl) locEl.textContent = data.loc;
        if (titleEl) titleEl.textContent = data.title;
        if (descEl) descEl.textContent = data.desc;
        if (linkEl) linkEl.href = data.url;
        if (quoteBtn) quoteBtn.dataset.project = data.title;
        if (curEl) curEl.textContent = String(curSlide + 1).padStart(2, '0');
    }

    function startAuto() {
        stopAuto();
        if (paused || heroSlidesData.length < 2) return;
        timer = setInterval(() => goSlide(curSlide + 1), 6000);
    }

    function stopAuto() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { goSlide(curSlide - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { goSlide(curSlide + 1); startAuto(); });
    if (pauseBtn) {
        pauseBtn.addEventListener('click', () => {
            paused = !paused;
            if (heroEl) heroEl.classList.toggle('paused', paused);
            if (iconPause) iconPause.style.display = paused ? 'none' : 'block';
            if (iconPlay) iconPlay.style.display = paused ? 'block' : 'none';
            if (paused) stopAuto(); else startAuto();
        });
    }
    thumbEls.forEach((btn, i) => {
        btn.addEventListener('click', () => { goSlide(i); startAuto(); });
    });

    const projSelect = document.getElementById('ghProject');
    if (quoteBtn && projSelect) {
        quoteBtn.addEventListener('click', () => {
            const pName = (quoteBtn.dataset.project || '').trim();
            if (!pName) return;
            for (const opt of projSelect.options) {
                if (opt.value.toLowerCase() === pName.toLowerCase()) {
                    projSelect.value = opt.value;
                    break;
                }
            }
        });
    }

    startAuto();

    // 4. Interactive Vietnam Map & Project Explorer
    let state = {
        region: 'all',
        provId: 0,
        catId: 0,
        monopoly: false,
        query: '',
        limit: 6,
    };

    const regionTabs = Array.from(document.querySelectorAll('.gh-region-tab'));
    const mapPins = Array.from(document.querySelectorAll('.gh-map-pin'));
    const provPillsEl = document.getElementById('ghProvPills');
    const gridEl = document.getElementById('ghProjGrid');
    const countEl = document.getElementById('ghFilterCount');
    const loadMoreBtn = document.getElementById('ghLoadMore');
    const searchInput = document.getElementById('ghSearchInput');
    const catSelect = document.getElementById('ghCatSelect');
    const monopolyChip = document.getElementById('ghChipMonopoly');

    function esc(str) {
        return String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[m]));
    }

    function renderProvinces() {
        if (!provPillsEl) return;
        const list = state.region === 'all'
            ? provincesData
            : provincesData.filter(p => p.region === state.region);
        provPillsEl.innerHTML = list.map(p =>
            `<button type="button" class="gh-prov-pill ${state.provId === p.id ? 'active' : ''}" data-prov="${p.id}">${esc(p.name)} <span>${p.count}</span></button>`
        ).join('');
        provPillsEl.querySelectorAll('.gh-prov-pill').forEach(btn => {
            btn.addEventListener('click', () => {
                const pid = parseInt(btn.dataset.prov, 10);
                state.provId = state.provId === pid ? 0 : pid;
                state.limit = 6;
                renderExplorer();
            });
        });
    }

    function renderExplorer() {
        regionTabs.forEach(t => t.classList.toggle('active', t.dataset.region === state.region));
        mapPins.forEach(p => p.classList.toggle('active', p.dataset.region === state.region));
        if (monopolyChip) monopolyChip.classList.toggle('active', state.monopoly);

        renderProvinces();

        const q = state.query.trim().toLowerCase();
        const filtered = projectsData.filter(item => {
            if (state.region !== 'all' && item.region !== state.region) return false;
            if (state.provId > 0 && item.provId !== state.provId) return false;
            if (state.catId > 0 && item.catId !== state.catId) return false;
            if (state.monopoly && !item.monopoly) return false;
            if (q && !item.name.toLowerCase().includes(q) && !item.loc.toLowerCase().includes(q) && !item.catName.toLowerCase().includes(q)) return false;
            return true;
        });

        filtered.sort((a, b) => (b.hasImg - a.hasImg) || (b.hot - a.hot));

        if (countEl) {
            const labelMap = { all: 'Cả nước', north: 'Miền Bắc', central: 'Miền Trung', south: 'Miền Nam' };
            countEl.textContent = `${labelMap[state.region] || 'Cả nước'}, ${filtered.length} dự án`;
        }

        if (gridEl) {
            if (!filtered.length) {
                gridEl.innerHTML = `<div class="gh-empty-state">Chưa tìm thấy dự án phù hợp bộ lọc hiện tại.</div>`;
            } else {
                const slice = filtered.slice(0, state.limit);
                gridEl.innerHTML = slice.map(item => `
                    <a href="${esc(item.url)}" class="gh-proj-card">
                        <img src="${esc(item.img)}" alt="${esc(item.name)}" loading="lazy" onerror="this.src='data/no_image.jpg'">
                        <div class="gh-proj-card-tags">
                            ${item.monopoly ? '<span class="gh-tag gh-tag-gold">Độc quyền</span>' : ''}
                            ${item.newLaunch ? '<span class="gh-tag">Mới ra mắt</span>' : ''}
                        </div>
                        <div class="gh-proj-card-overlay">
                            <div class="gh-proj-loc">${esc(item.loc)}</div>
                            <h3 class="gh-proj-title">${esc(item.name)}</h3>
                            <div class="gh-proj-meta">
                                <span class="gh-proj-cat">${esc(item.catName)}</span>
                                <span class="gh-proj-price">${esc(item.price)}</span>
                            </div>
                        </div>
                    </a>
                `).join('');
            }
        }

        if (loadMoreBtn) {
            const remain = filtered.length - state.limit;
            if (remain > 0) {
                loadMoreBtn.style.display = 'inline-flex';
                loadMoreBtn.textContent = `Xem thêm ${remain} dự án`;
            } else {
                loadMoreBtn.style.display = 'none';
            }
        }
    }

    regionTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            state.region = tab.dataset.region;
            state.provId = 0;
            state.limit = 6;
            renderExplorer();
        });
    });

    mapPins.forEach(pin => {
        pin.addEventListener('click', () => {
            state.region = state.region === pin.dataset.region ? 'all' : pin.dataset.region;
            state.provId = 0;
            state.limit = 6;
            renderExplorer();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            state.query = searchInput.value;
            state.limit = 6;
            renderExplorer();
        });
    }

    if (catSelect) {
        catSelect.addEventListener('change', () => {
            state.catId = parseInt(catSelect.value, 10) || 0;
            state.limit = 6;
            renderExplorer();
        });
    }

    if (monopolyChip) {
        monopolyChip.addEventListener('click', () => {
            state.monopoly = !state.monopoly;
            state.limit = 6;
            renderExplorer();
        });
    }

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', () => {
            state.limit += 6;
            renderExplorer();
        });
    }

    // Interactive city hub dots tooltip & click-to-filter
    const hubTooltip = document.getElementById('vnHubTooltip');
    const vnMapWrap = document.getElementById('vnMapWrap');
    const hubEls = Array.from(document.querySelectorAll('.vn-hub'));
    hubEls.forEach(hub => {
        const pid = parseInt(hub.dataset.provId, 10) || 0;
        const pInfo = provincesData.find(p => p.id === pid);
        const labelName = pInfo ? pInfo.name : (hub.dataset.provName || '');
        const labelCount = pInfo ? pInfo.count : 0;

        hub.addEventListener('mouseenter', () => {
            if (!hubTooltip || !vnMapWrap) return;
            hubTooltip.innerHTML = `<strong>${esc(labelName)}</strong> · ${labelCount} dự án`;
            const rect = vnMapWrap.getBoundingClientRect();
            const hRect = hub.getBoundingClientRect();
            hubTooltip.style.left = `${hRect.left - rect.left + hRect.width / 2}px`;
            hubTooltip.style.top = `${hRect.top - rect.top - 12}px`;
            hubTooltip.classList.add('show');
        });
        hub.addEventListener('mouseleave', () => {
            if (hubTooltip) hubTooltip.classList.remove('show');
        });
        hub.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!pid) return;
            state.region = pInfo ? pInfo.region : 'all';
            state.provId = state.provId === pid ? 0 : pid;
            state.limit = 6;
            renderExplorer();
        });
    });

    renderExplorer();

    // 5. Spotlight Province Stage
    const spotBgs = Array.from(document.querySelectorAll('.gh-spot-bg'));
    const spotTabs = Array.from(document.querySelectorAll('.gh-spot-tab'));
    const spotTitle = document.getElementById('ghSpotTitle');
    const spotDesc = document.getElementById('ghSpotDesc');
    const spotLink = document.getElementById('ghSpotLink');

    if (spotTabs.length) {
        let spotIdx = 0;
        const setSpot = (i) => {
            spotIdx = i;
            spotBgs.forEach((bg, idx) => bg.classList.toggle('active', idx === i));
            spotTabs.forEach((tab, idx) => tab.classList.toggle('active', idx === i));
            const t = spotTabs[i];
            if (spotTitle) spotTitle.textContent = t.dataset.title;
            if (spotDesc) spotDesc.textContent = t.dataset.desc;
            if (spotLink) spotLink.href = t.dataset.url;
        };
        spotTabs.forEach((tab, i) => tab.addEventListener('click', () => setSpot(i)));
        setInterval(() => setSpot((spotIdx + 1) % spotTabs.length), 6500);
    }

    // 6. Populate contact form URL
    const contactUrlInput = document.getElementById('ghContactUrl');
    if (contactUrlInput) contactUrlInput.value = window.location.href;
})();
</script>
@endsection
