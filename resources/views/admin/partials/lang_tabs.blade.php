@php
    $locales = supported_locales();
    $tabPrefix = $tabPrefix ?? 'lang_' . uniqid();
    $resolvedPrefix = $namePrefix ?? 'translations';
@endphp

<div class="js-lang-tabs-scope" data-translate-prefix="{{ $resolvedPrefix }}">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom mb-3">
        <ul class="nav nav-tabs border-bottom-0 mb-0" role="tablist">
            @foreach($locales as $locCode => $locMeta)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                            id="{{ $tabPrefix }}-{{ $locCode }}-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#{{ $tabPrefix }}-{{ $locCode }}"
                            type="button"
                            role="tab">
                        <strong>{{ $locMeta['short'] }}</strong> <span class="text-muted small">({{ $locMeta['native'] }})</span>
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="btn-group btn-group-sm mb-1">
            <button type="button"
                    class="btn btn-soft-info d-inline-flex align-items-center gap-1 js-auto-translate-form"
                    data-force="0"
                    title="Tự động dịch từ Tiếng Việt (VI) sang EN, ZH, KO, JA">
                <i class="ri-translate-2"></i>
                <span>Dịch tự động từ VI</span>
            </button>
            <button type="button"
                    class="btn btn-soft-info dropdown-toggle dropdown-toggle-split"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    title="Tùy chọn dịch">
                <span class="visually-hidden">Tùy chọn dịch</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li>
                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 js-auto-translate-form" data-force="0">
                        <i class="ri-magic-line text-info"></i>
                        <span>Dịch bù các ô còn trống</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 js-auto-translate-form" data-force="1">
                        <i class="ri-refresh-line text-warning"></i>
                        <span>Dịch lại &amp; ghi đè tất cả từ VI</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content">
        @foreach($locales as $locCode => $locMeta)
            @php
                $trans = isset($model) && $model && $model->exists ? $model->translate($locCode) : null;
            @endphp
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                 id="{{ $tabPrefix }}-{{ $locCode }}"
                 role="tabpanel">
                <div class="row g-3">
                @foreach($fields as $field)
                    @php
                        $fname = $field['name'];
                        $flabel = $field['label'] ?? ucfirst($fname);
                        $ftype = $field['type'] ?? 'text';
                        $fcol = $field['col'] ?? 'col-12';
                        $fval = old("{$resolvedPrefix}.{$locCode}.{$fname}", $trans?->{$fname} ?? '');
                        $inputName = "{$resolvedPrefix}[{$locCode}][{$fname}]";
                        $inputId = "{$tabPrefix}_{$locCode}_{$fname}";
                    @endphp
                    <div class="{{ $fcol }}">
                        <label for="{{ $inputId }}" class="form-label fw-semibold">
                            {{ $flabel }} <span class="badge bg-light text-dark border">{{ $locMeta['short'] }}</span>
                        </label>
                        @if($ftype === 'textarea')
                            <textarea id="{{ $inputId }}"
                                      name="{{ $inputName }}"
                                      class="form-control {{ $field['class'] ?? '' }}"
                                      rows="{{ $field['rows'] ?? 4 }}">{{ $fval }}</textarea>
                        @else
                            <input id="{{ $inputId }}"
                                   type="text"
                                   name="{{ $inputName }}"
                                   value="{{ $fval }}"
                                   class="form-control {{ $field['class'] ?? '' }}">
                        @endif
                    </div>
                @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
