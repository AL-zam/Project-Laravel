
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>{{ $pageTitle }}</h1>
        <p>{{ $description }}</p>
    </div>

    <a href="{{ $backUrl }}" class="button button-quiet">Kembali</a>
</div>

<div class="notice">
    Form ini masih berupa tampilan preview dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>{{ $formTitle }}</h2>
            <p>{{ $formDescription }}</p>
        </div>
    </div>

    <form onsubmit="return false;">
        <div class="form-grid" style="padding: 20px;">
            @foreach ($fields as $field)
                @php
                    $value = old($field['name'], $values[$field['name']] ?? '');
                @endphp

                <div class="form-group">
                    <label for="{{ $field['name'] }}">
                        {{ $field['label'] }}
                    </label>

                    @if (($field['type'] ?? 'text') === 'textarea')
                        <textarea
                            id="{{ $field['name'] }}"
                            rows="4"
                            class="form-control"
                            placeholder="{{ $field['placeholder'] ?? '' }}"
                        >{{ $value }}</textarea>

                    @elseif (($field['type'] ?? 'text') === 'select')
                        <select id="{{ $field['name'] }}" class="form-control">
                            <option value="">Pilih {{ strtolower($field['label']) }}</option>
                            @foreach ($field['options'] as $key => $label)
                                <option value="{{ $key }}" @selected($value == $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                    @else
                        <input
                            id="{{ $field['name'] }}"
                            type="text"
                            class="form-control"
                            value="{{ $value }}"
                            placeholder="{{ $field['placeholder'] ?? '' }}"
                        >
                    @endif
                </div>
            @endforeach
        </div>

        <div class="form-actions" style="padding: 0 20px 20px;">
            <button type="button" class="button button-primary">
                {{ $submitLabel }}
            </button>

            <a href="{{ $backUrl }}" class="button button-quiet">
                Batal
            </a>
        </div>
    </form>
</section>
