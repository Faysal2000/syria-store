@props(['label', 'name', 'options' => [], 'selected'])

<labelx for="{{ $label }}">{{ $label ?? '' }}</labelx>
<select name="{{ $name }}" id="">
    <option value="">Select</option>
    @foreach ($options as $value => $text)
    @endforeach
    <option value="{{ $value }}" @if ($value = old($name, $selected)) selected @endif>{{ $text }}</option>
</select>
