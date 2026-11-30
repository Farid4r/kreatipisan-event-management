@props(['name', 'label', 'type' => 'text', 'value' => null, 'autocomplete' => null, 'required' => false])

<div class="field">
    <label class="field-label" for="{{ $name }}">{{ $label }}@if($required)<span aria-hidden="true"> *</span><span class="sr-only"> wajib diisi</span>@endif</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif @required($required) aria-invalid="@error($name) true @else false @enderror" @error($name) aria-describedby="{{ $name }}-error" @enderror {{ $attributes->class(['field-input']) }}>
    @error($name)<p class="field-error" id="{{ $name }}-error">{{ $message }}</p>@enderror
</div>
