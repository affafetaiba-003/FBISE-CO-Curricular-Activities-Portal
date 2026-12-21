{{-- Usage: @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $x, 'required' => true]) --}}
@php
    $type = $type ?? 'text';
    $id = $id ?? 'f_'.str_replace(['[', ']'], '_', $name);
    $val = old($name, $value ?? '');
@endphp
<div class="{{ $wrap ?? 'mb-3' }}">
    <label for="{{ $id }}" class="form-label">{{ $label }} @if($required ?? false)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" class="form-control @error($name) is-invalid @enderror" @if($required ?? false) required @endif>{{ $val }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" class="form-select @error($name) is-invalid @enderror" @if($required ?? false) required @endif>
            <option value="">— Select —</option>
            @foreach ($options as $optValue => $optLabel)
                @php $optValue = is_int($optValue) && ($plain ?? false) ? $optLabel : $optValue; @endphp
                <option value="{{ $optValue }}" @selected((string) $val === (string) $optValue)>{{ $optLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $val }}" class="form-control @error($name) is-invalid @enderror"
               @if($required ?? false) required @endif @isset($attrs) {!! $attrs !!} @endisset>
    @endif
    @isset($help)<div class="form-text">{{ $help }}</div>@endisset
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
