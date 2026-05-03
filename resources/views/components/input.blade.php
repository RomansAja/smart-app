<div class="form-group">
    <label>{{ $label }}</label>

    <input 
        type="{{ $type ?? 'text' }}" 
        name="{{ $name }}" 
        placeholder="{{ $placeholder ?? '' }}"
        value="{{ old($name) }}"
        required
    >

    @error($name)
        <div class="error">{{ $message }}</div>
    @enderror
</div>