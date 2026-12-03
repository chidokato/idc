{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
    @foreach(supported_locales() as $locCode => $locMeta)
    <url>
        <loc>{{ locale_url('/', $locCode) }}</loc>
        @foreach(supported_locales() as $altCode => $altMeta)
        <xhtml:link rel="alternate" hreflang="{{ $altMeta['hreflang'] }}" href="{{ locale_url('/', $altCode) }}" />
        @endforeach
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    @endforeach

    @foreach ($category as $val)
        @foreach(supported_locales() as $locCode => $locMeta)
        <url>
            <loc>{{ locale_url($val->translate($locCode, true)->slug ?? $val->slug, $locCode) }}</loc>
            @foreach(supported_locales() as $altCode => $altMeta)
            <xhtml:link rel="alternate" hreflang="{{ $altMeta['hreflang'] }}" href="{{ locale_url($val->translate($altCode, true)->slug ?? $val->slug, $altCode) }}" />
            @endforeach
            <changefreq>daily</changefreq>
            <priority>{{ $val->sort_by == 'Product' ? '0.9' : '0.7' }}</priority>
        </url>
        @endforeach
    @endforeach

    @foreach ($Post as $val)
        @if($val->category)
        @foreach(supported_locales() as $locCode => $locMeta)
        <url>
            <loc>{{ locale_url(($val->category->translate($locCode, true)->slug ?? $val->category->slug) . '/' . ($val->translate($locCode, true)->slug ?? $val->slug), $locCode) }}</loc>
            @foreach(supported_locales() as $altCode => $altMeta)
            <xhtml:link rel="alternate" hreflang="{{ $altMeta['hreflang'] }}" href="{{ locale_url(($val->category->translate($altCode, true)->slug ?? $val->category->slug) . '/' . ($val->translate($altCode, true)->slug ?? $val->slug), $altCode) }}" />
            @endforeach
            <changefreq>weekly</changefreq>
            <priority>{{ $val->sort_by == 'Product' ? '0.9' : '0.7' }}</priority>
        </url>
        @endforeach
        @endif
    @endforeach
</urlset>
