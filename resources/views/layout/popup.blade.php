<div class="hotline-phone-ring-wrap form-ring-wrap">
    <div class="hotline-phone-ring ">
        <div class="hotline-phone-ring-circle"></div>
        <div class="hotline-phone-ring-circle-fill"></div>
        <div class="hotline-phone-ring-img-circle click_popup">
            <a href="javascript:void(0)" class="pps-btn-img">
                <img src="assets/img/icon/dowload.png" alt="Gọi điện thoại" width="50">
            </a>
        </div>
        <div class="hotline-bar click_popup">
            <a href="javascript:void(0)">
                <span class="text-hotline">{{ __('site.price_list') }}</span>
            </a>
        </div>
    </div>
</div>

<!-- <div class="hotline-phone-ring-wrap zalo-ring-wrap">
    <div class="hotline-phone-ring">
        <div class="hotline-phone-ring-circle"></div>
        <div class="hotline-phone-ring-circle-fill"></div>
        <div class="hotline-phone-ring-img-circle">
        <a target="_blank" href="https://zalo.me/{{$setting->zalo}}" class="pps-btn-img">
            <img src="assets/img/icon/zalo.png" alt="Gọi điện thoại" width="50">
        </a>
        </div>
    
    <div class="hotline-bar">
        <a target="_blank" href="https://zalo.me/{{$setting->zalo}}">
            <span class="text-hotline">Chat Zalo</span>
        </a>
    </div>
    </div>
</div> -->

<!-- <div class="hotline-phone-ring-wrap hotline-ring-wrap">
    <div class="hotline-phone-ring">
        <div class="hotline-phone-ring-circle"></div>
        <div class="hotline-phone-ring-circle-fill"></div>
        <div class="hotline-phone-ring-img-circle">
        <a href="tel:{{$setting->hotline}}" class="pps-btn-img">
            <img src="assets/img/icon/icon-call-nh.png" alt="Gọi điện thoại" width="50">
        </a>
        </div>
    
    <div class="hotline-bar">
        <a href="tel:{{$setting->hotline}}">
            <span class="text-hotline">Gọi ngay</span>
        </a>
    </div>
    </div>
</div> -->


<div id="popup-banggia" class="popup-overlay">
    <div class="popup-content">
        <div class="popup-header">
            <span class="close-popup" aria-label="Close">&times;</span>
            <div class="popup-brand">INDOCHINE REAL ESTATE</div>
            <h3>{{ __('site.get_price_list') }}</h3>
        </div>
        <div class="popup-body">
            <form id="validateForm" method="post" action="{{ locale_url('question') }}">
                @csrf
                <input type="hidden" id="current-url" name="url" value="">
                <div class="popup-field">
                    <span class="popup-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <input type="text" name="name" placeholder="{{ __('site.full_name_required') }}">
                </div>
                <div class="popup-field">
                    <span class="popup-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </span>
                    <input type="text" name="phone" placeholder="{{ __('site.phone_required') }}">
                </div>
                <div class="popup-field">
                    <span class="popup-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    </span>
                    <input type="text" name="email" placeholder="{{ __('site.email_address') }}">
                </div>
                <div class="popup-field">
                    <span class="popup-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg>
                    </span>
                    <input type="text" name="content" placeholder="{{ __('site.interested_project') }}">
                </div>
                <p class="sub">{{ __('site.privacy_agree_prefix') }} <a target="_blank" href="https://indochinerealestate.vn/tin-noi-bo/chinh-sach-bao-mat-thong-tin-indochine-real-estate">{{ __('site.privacy_policy') }}</a> {{ __('site.privacy_agree_suffix') }}</p>
                <button class="btn popup-submit-btn" type="submit">{{ __('site.submit_quote') }}</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const urlInput = document.getElementById("current-url");
        if (urlInput) {
            urlInput.value = window.location.href;
        }
    });
</script>

<style>
    .zalo-chat-widget {
        right: 75px !important;
        bottom: 52px !important;
    }
</style>

@if(strlen($setting->zalo ?? '') > 12)
<div class="zalo-chat-widget" data-oaid="{{$setting->zalo}}" data-welcome-message="Rất vui khi được hỗ trợ bạn!" data-autopopup="0" data-width="300" data-height="500"></div>
<script src="https://sp.zalo.me/plugins/sdk.js"></script>
@else
@if($setting->zalo)
<div class="custom-zalo-widget-wrap">
    <div style="position: absolute; width: 100px; height: 100px; top: -20px; left: -20px; border-radius: 50%; border: 2px solid #0068ff; animation: phonering-alo-circle-anim 1.2s infinite ease-in-out; opacity: 0.5;"></div>
    <div style="position: absolute; width: 80px; height: 80px; top: -10px; left: -10px; border-radius: 50%; background-color: rgba(0, 104, 255, 0.4); animation: phonering-alo-circle-fill-anim 2.3s infinite ease-in-out;"></div>
    <a href="https://zalo.me/{{$setting->zalo}}" target="_blank" class="custom-zalo-btn" style="position: absolute; width: 60px; height: 60px; background-color: #fff; border-radius: 50%; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; animation: phonering-alo-circle-img-anim 1s infinite ease-in-out; top: 0; left: 0;">
        <img src="assets/img/icon/zalo.png" style="width: 35px; height: 35px; border-radius: 50%;" alt="Zalo Chat">
        <span style="color: #0068ff; font-size: 10px; font-weight: bold; margin-top: -2px;">Zalo</span>
    </a>
</div>
@endif
@endif

