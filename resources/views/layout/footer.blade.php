
@hasSection('gh_layout')
@php
    $ftHotlineRaw = $setting->hotline ?? '';
    $ftHotlineClean = preg_replace('/[^0-9+]/', '', $ftHotlineRaw);
    $ftHotlineFmt = strlen($ftHotlineClean) === 10
        ? substr($ftHotlineClean, 0, 4) . '.' . substr($ftHotlineClean, 4, 3) . '.' . substr($ftHotlineClean, 7)
        : $ftHotlineRaw;
@endphp
<footer class="gh-footer">
    <div class="gh-container">
        <div class="gh-footer-grid">
            <div>
                <div class="mb-3">
                    <img src="data/images/logo_-02.png" alt="Indochine Real Estate" style="height: 52px; width: auto;">
                </div>
                <p>
                    Công ty Cổ phần Bất động sản Indochine — đơn vị phát triển kinh doanh và phân phối dự án căn hộ, biệt thự, nhà phố và bất động sản nghỉ dưỡng trên khắp ba miền Bắc – Trung – Nam.
                </p>
                <p class="mb-0"><strong style="color:#f3eee5;">{{ __('site.headquarters') }}:</strong> {{ __('site.headquarters_address') }}</p>
            </div>

            <div>
                <h5>Văn phòng</h5>
                <p>{{ $setting->address }}</p>
                <p>08:30 – 17:30, Thứ Hai đến Thứ Bảy</p>
                <a href="{{ locale_url('lien-he') }}" class="gh-link-underline mt-2" style="font-size:14px;">Xem đường đi trên bản đồ →</a>
            </div>

            <div>
                <h5>Liên hệ</h5>
                <ul class="gh-footer-links">
                    @if($ftHotlineClean)
                        <li><a href="tel:{{ $ftHotlineClean }}" class="gh-num">Hotline &amp; Zalo: <strong>{{ $ftHotlineFmt }}</strong></a></li>
                    @endif
                    @if(!empty($setting->email))
                        <li><a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></li>
                    @endif
                    @if(!empty($setting->facebook))
                        <li><a href="{{ $setting->facebook }}" target="_blank" rel="noopener">Facebook Indochine</a></li>
                    @endif
                    @if(!empty($setting->youtube))
                        <li><a href="{{ $setting->youtube }}" target="_blank" rel="noopener">YouTube Indochine</a></li>
                    @endif
                </ul>
            </div>

            <div>
                <h5>Khám phá</h5>
                <ul class="gh-footer-links">
                    <li><a href="{{ locale_url('du-an') }}">Dự án đang mở bán</a></li>
                    <li><a href="{{ locale_url('gioi-thieu') }}">Giới thiệu</a></li>
                    <li><a href="{{ locale_url('tin-tuc') }}">{{ __('site.news_title') }}</a></li>
                    <li><a href="{{ locale_url('lien-he') }}">Liên hệ</a></li>
                </ul>
            </div>
        </div>

        <div class="gh-footer-bottom">
            <span>Copyright © {{ date('Y') }} INDOCHINE Real Estate. All Rights Reserved.</span>
            <span>{{ $setting->title ?? 'Công ty Cổ Phần Bất Động Sản INDOCHINE' }}</span>
        </div>
    </div>
</footer>

<div class="gh-float-bar" id="ghFloatBar">
    @if($ftHotlineClean)
        <a href="tel:{{ $ftHotlineClean }}">Gọi</a>
    @endif
    @if(!empty($setting->zalo))
        <a href="https://zalo.me/{{ $setting->zalo }}" target="_blank" rel="noopener">Zalo</a>
    @endif
    <a href="#gh-contact" class="gh-float-gold">{{ __('site.get_price_list') }}</a>
    <button type="button" class="gh-float-top" id="ghScrollTop" aria-label="Scroll to top">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
    </button>
</div>
@else
<!------------------- FOOTER ------------------->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 ft-contact-wrap">
                <div class="ft-contact">
                    <div class="ft-contact-item">
                        <div class="ft-contact-item-text">
                            <h6>{{ __('site.hotline_consulting') }}</h6>
                            <span><a href="tel:{{$setting->hotline}}">{{$setting->hotline}}</a></span>
                        </div>
                        <span class="ft-contact-item-ico"><i class="icon-phone-filled"></i></span>
                    </div>
                    <div class="ft-contact-item">
                        <div class="ft-contact-item-text">
                            <h6>{{ __('site.headquarters') }}</h6>
                            <span>{{ __('site.headquarters_address') }}</span>
                        </div>
                        <span class="ft-contact-item-ico"><i class="icon-building-filled"></i></span>
                    </div>
                    <div class="ft-contact-item">
                        <div class="ft-contact-item-text">
                            <h6>{{ __('site.office_address') }}</h6>
                            <span>{{$setting->address}}</span>
                        </div>
                        <span class="ft-contact-item-ico"><i class="icon-building-filled"></i></span>
                    </div>
                </div>
                <div class="ft-social">
                    <ul class="social">
                        <li><a href="{{$setting->facebook}}"><i class="icon-facebook"></i></a></li>
                        <li><a href="{{$setting->youtube}}"><i class="icon-youtube"></i></a></li>
                        <!-- <li><a class=""><i class="icon-zalo"></i></a></li> -->
                    </ul>
                </div>
            </div>
            <div class="col-md-8 ft-main">
                <div class="row">
                    <div class="col-md-6 ft-info">
                        <img src="data/images/logo_-02.png" alt="">
                    </div>
                    
                    <div class="col-md-6">
                        <div class="ft-link">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15676.90695339032!2d106.6893047!3d10.7939386!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317528cdeb13ffff%3A0x8db7b80bb49f4899!2zQ8O0bmcgVHkgQ-G7lSBQaOG6p24gQuG6pXQgxJDhu5luZyBT4bqjbiBJbmRvY2hpbmU!5e0!3m2!1svi!2s!4v1718358591174!5m2!1svi!2s" style="border:0; width: 100%; height: 300px" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>

                
                <div class="row ft-register-subscribe mb-4">
                    <div class="col-lg-6 align-self-center"><span class="line-b">{{ __('site.subscribe_title') }}</span></div>
                    <div class="col-lg-6">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="{{ __('site.enter_email') }}" aria-label="{{ __('site.enter_email') }}" aria-describedby="button-addon2">
                            <button class="btn btn-outline-secondary" type="button" id="button-addon2"><i class="icon-send"></i></button>
                        </div>
                    </div>
                </div>
                <p class="ft-copyright text-end">Copyright © 2024 INDOCHINE, All Rights Reserved</p>
            </div>
        </div>
    </div>
</footer>
<!------------------- END: FOOTER ------------------->


<!------------------- JS core------------------->
<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script src="http://code.jquery.com/jquery-latest.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/simpleLightbox.min.js"></script>
<script src="assets/js/custom.js?v=30"></script>
<script src="assets/js/popup.js?v=30"></script>

<script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.9/jquery.validate.min.js" type="text/javascript"></script>
<script src="assets/js/validate.js"></script>

@include('admin.partials.alert')

{!! $setting->footer !!}
@endif