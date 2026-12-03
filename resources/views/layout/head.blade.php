<!-- seo -->
<base href="{{asset('')}}">
<title>@yield('title')</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<meta name="description" content="@yield('description')"/>
<meta name="keywords" itemprop="keywords" content="@yield('keywords')" />
<meta name="news_keywords" content="@yield('keywords')" />
<meta name="robots" content="@yield('robots')"/>
<link rel="shortcut icon" href="data/images/{{$setting->favicon}}" />
<link rel="canonical" href="@yield('url')"/>
@foreach(supported_locales() as $locCode => $locMeta)
<link rel="alternate" href="{{ switch_locale_url($locCode, $post ?? null, $data ?? null) }}" hreflang="{{ $locMeta['hreflang'] }}" />
@endforeach
<link rel="alternate" href="{{ switch_locale_url('vi', $post ?? null, $data ?? null) }}" hreflang="x-default" />
<!-- and seo -->
<!-- og -->
<meta property="og:locale" content="{{ current_locale() }}" />
<meta property="og:type" content="website" />
<meta property="og:title" content="@yield('title')" />
<meta property="og:description" content="@yield('description')" />
<meta property="og:url" content="@yield('url')"/>
<meta property="og:site_name" content="site_name"/>
<meta property="og:images" content="@yield('img')"/>
<meta property="og:image" content="@yield('img')"/>
<meta property="og:image:alt" content="@yield('title')" />
<!-- and og -->
<!-- twitter -->
<meta name="twitter:card" content="summary" />
<meta name="twitter:title" content="@yield('title')" />
<meta name="twitter:description" content="@yield('description')" />
<!-- and twitter -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0,user-scalable=0"/>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta property="article:author" content="admin" />

<!-- CSS ========================= -->
<!------------------- CSS ------------------->
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/swiper-bundle.min.css" rel="stylesheet">
<link href="assets/css/fonts.css" rel="stylesheet">
<link href="assets/css/common.css" rel="stylesheet">
<link href="assets/css/header.css" rel="stylesheet">
<link href="assets/css/footer.css" rel="stylesheet">
<link href="assets/css/sort.css" rel="stylesheet">
<link href="assets/css/card.css" rel="stylesheet">
<link href="assets/css/form.css" rel="stylesheet">
<link href="assets/css/runglac.css" rel="stylesheet">
<link href="assets/css/simpleLightbox.css" rel="stylesheet">
<link href="assets/css/popup.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">
<style>
  html[lang="zh"] body, html[lang="ko"] body, html[lang="ja"] body {
    font-family: 'Noto Sans SC', 'Noto Sans KR', 'Noto Sans JP', 'PingFang SC', 'Microsoft YaHei', 'Malgun Gothic', 'Hiragino Sans', sans-serif;
  }
</style>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8R10SSS97Z"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-8R10SSS97Z');
</script>

{!! $setting->header !!}