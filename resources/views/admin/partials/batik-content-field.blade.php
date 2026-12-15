<div class="mb-3">
    <label for="{{ $key }}" class="form-label-custom">{{ $label }}</label>
    @if(str_ends_with($key, '_title'))
    <input id="{{ $key }}" type="text" name="{{ $key }}" class="form-control" value="{{ old($key, $content[$key]) }}" maxlength="150" required>
    @else
    <textarea id="{{ $key }}" name="{{ $key }}" class="form-control" rows="3" maxlength="3000">{{ old($key, $content[$key]) }}</textarea>
    @endif
</div>
