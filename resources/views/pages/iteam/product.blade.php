    <div class="card card-s card-s4 ">
        <a href="{{ locale_url(($val->category?->slug ?? '') . '/' . $val->slug) }}">
            <span><img src="assets/images/space-3.gif" class="card-img-top" style="background-image: url('data/images/{{$val->img?$val->img:'no_image.jpg'}}');" alt="..."></span>
            <span class="cat">
                {!! $val->monopoly ? '<span class="room-status bg-red">' . e(__('site.monopoly')) . '</span>' : '' !!}
                {!! $val->new_product ? '<span class="room-status">' . e(__('site.new_launch')) . '</span>' : '' !!}
            </span>
            <div class="product-status">
                <span> {!! $val->acreage ? '<i class="icon-acreage me-1"></i>'.$val->acreage.($val->acreage_max ? ' - '.$val->acreage_max : '').' m<sup>2</sup>' : '' !!}</span>
                <span> {!! $val->bedroom ? '<i class="icon-bed me-1"></i>'.$val->bedroom.($val->bedroom_max ? ' - '.$val->bedroom_max : '').' '.__('site.bedroom_short') : '' !!}</span>
                <span> {!! $val->wc ? '<i class="icon-bathroom me-1"></i>'.$val->wc.($val->wc_max ? ' - '.$val->wc_max : '').' '.__('site.bathroom_short') : '' !!}</span>
            </div>
        </a>
        <div class="card-body">
            <div class="card-body-wrap">
                <h5 class="card-title"><a href="{{ locale_url(($val->category?->slug ?? '') . '/' . $val->slug) }}" class="text-truncate">{{$val->name}}</a></h5>
                @php
                    $wardLabel = $val->ward_id && $val->Ward ? trim(($val->Ward->prefix ? $val->Ward->prefix . ' ' : '') . $val->Ward->name) : null;
                    $cardAddress = collect([
                        $val->address,
                        $val->street_id ? $val->Street?->name : null,
                        $wardLabel,
                        $val->district_id ? $val->District?->name : null,
                        $val->province_id ? $val->Province?->name : null,
                    ])->filter(fn($v) => filled($v))->implode(', ');
                @endphp
                <div class="card-info" title="{{ $cardAddress }}">
                    <span class="text-truncate-set text-truncate-set-1">
                        {{ $cardAddress }}
                    </span>
                </div>
            </div>
            <div class="d-flex card-body-price">
                <div class="card-price">
                    {{ __('site.price') }}: <span class="current-price">
                        {{$val->price >= 1000000000?$val->price/1000000000 . ' ' . __('site.billion'): ($val->price? $val->price/1000000 . ' ' . __('site.million'):__('site.contact_price')) }}
                        {{$val->price_max >= 1000000000? ' - ' . $val->price_max/1000000000 . ' ' . __('site.billion'):($val->price_max?' - ' . $val->price_max/1000000 . ' ' . __('site.million'):'')}}
                    </span>
                </div>  
                <div>{{ $val->total_product? __('site.total_units').': '.$val->total_product:'' }}</div>
            </div>
        </div>
    </div>
