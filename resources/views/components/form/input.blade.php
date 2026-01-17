@props(['id', 'type' => 'text', 'label', 'name', 'placeholder' => '', 'value' => ''])
{{-- @if ($label) --}}
<label for="">{{ $label }}</label>
{{-- @endif --}}
<input type="{{ $type ?? 'text' }}" class="form-control 
 @error('name') is-invalid @enderror"
    placeholder="{{ $placeholder }}" class="form-control" name="{{ $name }}" value="{{ old($name, $value) }}">

@error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
@enderror
