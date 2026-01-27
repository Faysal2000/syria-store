@props(['label', 'name', 'options' => [], 'selected'])

<label for="{{ $label }}">{{ $label ?? '' }}</label>
<select class="form-control  mb-2 @error($name)
    is-invaled @enderror " name="{{ $name }}" id="">
    <option value="">Select</option>
    @foreach ($options as $value => $text)
        <option value="{{ $value }}" @if ($value == old($name, $selected)) selected @endif>{{ $text }}
        </option>
    @endforeach
</select>

@error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
@enderror
