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