@php
    $locales = supported_locales();
    $tabPrefix = $tabPrefix ?? 'lang_' . uniqid();
@endphp

<ul class="nav nav-tabs mb-3" role="tablist">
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
                    $prefixName = $namePrefix ?? 'translations';
                    $fval = old("{$prefixName}.{$locCode}.{$fname}", $trans?->{$fname} ?? '');
                    $inputName = "{$prefixName}[{$locCode}][{$fname}]";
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
