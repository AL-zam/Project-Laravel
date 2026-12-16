<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>{{ $pageTitle }}</h1>
        <p>{{ $description }}</p>
    </div>

    <a href="{{ $backUrl }}" class="button button-quiet">Kembali</a>
</div>

<x-form-errors />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>{{ $formTitle }}</h2>
            <p>{{ $formDescription }}</p>
        </div>
    </div>

    <form method="POST" action="{{ $action ?? '#' }}">
        @csrf
        @if (isset($method) && strtoupper($method) !== 'POST')
            @method($method)
        @endif

        <div class="form-grid" style="padding: 20px;">
            @foreach ($fields as $field)
                @php
                    $name = $field['name'];
                    $type = $field['type'] ?? 'text';
                    $value = old($name, $values[$name] ?? '');
                @endphp

                <div class="form-group">
                    <label for="{{ $name }}">
                        {{ $field['label'] }}
                        @if (! empty($field['required']))
                            <span class="text-rose-600">*</span>
                        @endif
                    </label>

                    @if ($type === 'textarea')
                        <textarea
                            id="{{ $name }}"
                            name="{{ $name }}"
                            rows="4"
                            class="form-control"
                            placeholder="{{ $field['placeholder'] ?? '' }}"
                            @required(! empty($field['required']))
                        >{{ $value }}</textarea>
                    @elseif ($type === 'select')
                        <select
                            id="{{ $name }}"
                            name="{{ $name }}"
                            class="form-control"
                            @required(! empty($field['required']))
                        >
                            <option value="">Pilih {{ strtolower($field['label']) }}</option>
                            @foreach ($field['options'] as $key => $label)
                                <option value="{{ $key }}" @selected((string) $value === (string) $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input
                            id="{{ $name }}"
                            name="{{ $name }}"
                            type="{{ $type }}"
                            class="form-control"
                            value="{{ $value }}"
                            placeholder="{{ $field['placeholder'] ?? '' }}"
                            @if (isset($field['step'])) step="{{ $field['step'] }}" @endif
                            @if (isset($field['min'])) min="{{ $field['min'] }}" @endif
                            @required(! empty($field['required']))
                        >
                    @endif

                    @error($name)
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="form-actions" style="padding: 0 20px 20px;">
            <button type="submit" class="button button-primary">
                {{ $submitLabel }}
            </button>

            <a href="{{ $backUrl }}" class="button button-quiet">
                Batal
            </a>
        </div>
    </form>
</section>
