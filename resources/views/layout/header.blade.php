@hasSection('gh_layout')
@php
    $curLoc = current_locale();
    $locales = supported_locales();
    $ssoLoggedIn = session()->has('sso_employee_code') || request()->hasCookie('sso_remember') || Auth::check();
    $headerAvatar = $ssoLoggedIn
        ? app(\App\Services\SsoAuthService::class)->getHeaderAvatar($hccUser ?? null, $hccEmployee ?? null, $localUser ?? null)
        : ['primary' => null, 'fallback' => null];
    $hotlineRaw = $setting->hotline ?? '';
    $hotlineClean = preg_replace('/[^0-9+]/', '', $hotlineRaw);
    $hotlineFmt = strlen($hotlineClean) === 10
        ? substr($hotlineClean, 0, 4) . '.' . substr($hotlineClean, 4, 3) . '.' . substr($hotlineClean, 7)
        : $hotlineRaw;
    $topMenu = $menu->where('parent', 0)->filter(function ($item) {
        return strtolower(trim((string) $item->slug)) !== 'logo'
            && strtolower(trim((string) $item->name)) !== 'logo';
    });
@endphp
<header class="gh-nav" id="ghNav">
    <a class="gh-nav-logo" href="{{ locale_url('/') }}" aria-label="{{ $setting->name ?? 'Indochine Real Estate' }}">
        <span class="gh-nav-logo-box">
            <img src="data/images/{{ $setting->img }}" alt="{{ $setting->name ?? 'INDOCHINE' }}">
        </span>
    </a>

    <ul class="gh-nav-menu">
        <li class="active">
            <a href="{{ locale_url('/') }}">{{ __('site.home') }}</a>
        </li>
        @foreach($topMenu as $val)
            @php $subs = $menu->where('parent', $val->id); @endphp
            <li>
                <a href="{{ locale_url($val->slug) }}">
                    <span>{{ $val->name }}</span>
                    @if($subs->count() > 0)
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    @endif
                </a>
                @if($subs->count() > 0)
                    <ul class="gh-nav-dropdown">
                        @foreach($subs as $sub)
                            <li><a href="{{ locale_url($sub->slug) }}">{{ $sub->name }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>

    <div class="gh-nav-actions">
        <a href="#gh-explorer" class="gh-nav-icon-btn" title="{{ __('site.search') }}" aria-label="{{ __('site.search') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </a>

        @if($ssoLoggedIn)
            <a href="{{ route('sso.apps') }}" class="gh-nav-icon-btn" title="{{ __('site.sso_choose_app') }}">
                @if(!empty($headerAvatar['primary']))
                    <img src="{{ $headerAvatar['primary'] }}"
                         alt="user"
                         class="header-sso-avatar"
                         @if(!empty($headerAvatar['fallback'])) data-fallback="{{ $headerAvatar['fallback'] }}" @endif
                         onerror="if(this.dataset.fallback){const fb=this.dataset.fallback;this.dataset.fallback='';this.src=fb;return;}this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                    <span class="cms-avatar-badge d-none">SSO</span>
                @else
                    <span class="cms-avatar-badge">SSO</span>
                @endif
            </a>
        @else
            <a href="{{ route('sso.login') }}" class="gh-nav-icon-btn" title="{{ __('site.sso_login') }}" aria-label="{{ __('site.sso_login') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </a>
        @endif

        <div class="dropdown lang-switcher">
            <a href="#" class="lang-toggle dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" aria-label="Language">
                <svg class="lang-globe" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="2" y1="12" x2="22" y2="12"></line>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
                <span class="lang-current">{{ $locales[$curLoc]['short'] ?? strtoupper($curLoc) }}</span>
                <svg class="lang-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </a>
            <ul class="dropdown-menu dropdown-menu-end lang-dropdown-menu">
                @foreach($locales as $locCode => $locMeta)
                    <li>
                        <a class="dropdown-item lang-item {{ $curLoc === $locCode ? 'active' : '' }}"
                           href="{{ switch_locale_url($locCode, $post ?? null, $data ?? null) }}">
                            <span class="lang-item-left">
                                <span class="lang-code">{{ $locMeta['short'] }}</span>
                                <span class="lang-name">{{ $locMeta['native'] }}</span>
                            </span>
                            @if($curLoc === $locCode)
                                <svg class="lang-check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        @if($hotlineClean)
            <a href="tel:{{ $hotlineClean }}" class="gh-nav-tel">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>{{ $hotlineFmt }}</span>
            </a>
        @endif

        <button type="button" class="gh-nav-mobile-toggle" id="ghMobileOpen" aria-label="Menu">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            <span>Menu</span>
        </button>
    </div>
</header>

<div class="gh-drawer-backdrop" id="ghDrawerBackdrop"></div>
<aside class="gh-drawer" id="ghDrawer" aria-hidden="true">
    <div class="gh-drawer-head">
        <span class="gh-nav-logo-box"><img src="data/images/{{ $setting->img }}" alt="{{ $setting->name ?? 'INDOCHINE' }}"></span>
        <button type="button" class="gh-drawer-close" id="ghMobileClose" aria-label="Close">&times;</button>
    </div>
    <ul class="gh-drawer-list">
        <li><a href="{{ locale_url('/') }}">{{ __('site.home') }}</a></li>
        @foreach($topMenu as $val)
            @php $subs = $menu->where('parent', $val->id); @endphp
            <li>
                <a href="{{ locale_url($val->slug) }}">{{ $val->name }}</a>
                @if($subs->count() > 0)
                    <ul class="gh-drawer-sub">
                        @foreach($subs as $sub)
                            <li><a href="{{ locale_url($sub->slug) }}">{{ $sub->name }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
    @if($hotlineClean)
        <a href="tel:{{ $hotlineClean }}" class="gh-btn gh-btn-gold w-100 mt-auto">{{ $hotlineFmt }}</a>
    @endif
</aside>
@else
<!------------------- NAVIGATOR ------------------->
<header class="navhome" id="header">
    <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Ninth navbar example">
        <div class="container">
          
          <div class="toggle-menu" data-bs-toggle="button">
                <button class="navbar-toggler ico-menu" id="navbarToggler">
                    <div>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>
            </div>
    
          <div class="navbar-collapse flex-grow-1" id="navbarsExample07XL">
            <ul class="collapse navbar-nav mb-lg-0">
                <li class="nav-item active">
                    <a class="nav-link" href="{{ locale_url('/') }}">{{ __('site.home') }}</a>
                </li>
                @foreach($menu as $key => $val)
                    @if($val->parent == 0)
                        @if($key==2)
                        <li class="logo">
                            <a class="navbar-brand" href="{{ locale_url('/') }}"><img src="data/images/{{$setting->img}}" alt="" class="mw-100"></a>
                        </li>
                        @else
                            @if(count($menu->where('parent', $val->id)) == 0)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ locale_url($val->slug) }}">{{$val->name}}</a>
                            </li>
                            @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="{{ locale_url($val->slug) }}" data-bs-toggle="dropdown" onclick="myFunctLink(this)">{{$val->name}}</a>
                                <a class="expand dropdown-toggle d-lg-none" href="#" data-bs-toggle="dropdown"></a>
                                <div class="dropdown-menu">
                                    <ul>
                                        @foreach($menu->where('parent', $val->id) as $sub)
                                        <li><a href="{{ locale_url($sub->slug) }}" class="submenu-link"><i class="icon-next me-2"></i>{{$sub->name}}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                            @endif
                        @endif
                    @endif
                @endforeach
                <li class="nav-item nav-item-tools">
                    <div class="icon-header">
                        <a target="_blank" href="{{$setting->facebook}}" aria-label="Facebook"><img src="assets/images/facebook-logo-icon.png" alt="Facebook"></a>
                        <a target="_blank" href="{{$setting->youtube}}" aria-label="YouTube"><img src="assets/images/youtube-logo-icon.png" alt="YouTube"></a>
                        
                        @php
                            $curLoc = current_locale();
                            $locales = supported_locales();
                            $ssoLoggedIn = session()->has('sso_employee_code') || request()->hasCookie('sso_remember') || Auth::check();
                            $headerAvatar = $ssoLoggedIn
                                ? app(\App\Services\SsoAuthService::class)->getHeaderAvatar($hccUser ?? null, $hccEmployee ?? null, $localUser ?? null)
                                : ['primary' => null, 'fallback' => null];
                        @endphp
                        @if($ssoLoggedIn)
                        <a href="{{ route('sso.apps') }}" title="Chọn phần mềm làm việc">
                            @if(!empty($headerAvatar['primary']))
                                <img src="{{ $headerAvatar['primary'] }}"
                                     alt="user"
                                     class="header-sso-avatar"
                                     @if(!empty($headerAvatar['fallback'])) data-fallback="{{ $headerAvatar['fallback'] }}" @endif
                                     onerror="if(this.dataset.fallback){const fb=this.dataset.fallback;this.dataset.fallback='';this.src=fb;return;}this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                                <span class="cms-avatar-badge d-none">SSO</span>
                            @else
                                <span class="cms-avatar-badge">SSO</span>
                            @endif
                        </a>
                        @else
                        <a href="{{ route('sso.login') }}" title="Đăng nhập tập trung">
                            <img src="{{ asset('assets/images/user-icon.png') }}" alt="user">
                        </a>
                        @endif

                        <div class="dropdown lang-switcher">
                            <a href="#" class="lang-toggle dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" aria-label="Language">
                                <svg class="lang-globe" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="2" y1="12" x2="22" y2="12"></line>
                                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                </svg>
                                <span class="lang-current">{{ $locales[$curLoc]['short'] ?? strtoupper($curLoc) }}</span>
                                <svg class="lang-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end lang-dropdown-menu">
                                @foreach($locales as $locCode => $locMeta)
                                    <li>
                                        <a class="dropdown-item lang-item {{ $curLoc === $locCode ? 'active' : '' }}"
                                           href="{{ switch_locale_url($locCode, $post ?? null, $data ?? null) }}">
                                            <span class="lang-item-left">
                                                <span class="lang-code">{{ $locMeta['short'] }}</span>
                                                <span class="lang-name">{{ $locMeta['native'] }}</span>
                                            </span>
                                            @if($curLoc === $locCode)
                                                <svg class="lang-check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </li>
                <!-- <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="news.htm" data-bs-toggle="dropdown" onclick="myFunctLink(this)">Tin tức</a>
                    <a class="expand dropdown-toggle d-lg-none" href="#" data-bs-toggle="dropdown"></a>
                    <div class="dropdown-menu">
                        <ul>
                            <li><a href="#" class="submenu-link"><i class="icon-next me-2"></i>Tin phong thủy</a></li>
                            <li><a href="#" class="submenu-link"><i class="icon-next me-2"></i>Thẩm định giá</a></li>
                            <li><a href="#" class="submenu-link"><i class="icon-next me-2"></i>Dịch vụ công chứng</a></li>
                            <li><a href="#" class="submenu-link"><i class="icon-next me-2"></i>Quy hoạch đô thị</a></li>
                        </ul>
                    </div>
                </li> -->
                
            </ul>
            
          </div>
        </div>
      </nav>
</header>
<!------------------- END NAVIGATOR ------------------->
@endif