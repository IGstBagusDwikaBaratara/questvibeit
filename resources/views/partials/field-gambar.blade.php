{{-- Pilih gambar. Pakai: @include('partials.field-gambar', ['gambarUrl' => ...]) --}}
<div class="form-field">
    <label for="gambar">Image (opsional)</label>
    <input class="input input--file @error('gambar') input--error @enderror" type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp">
    <p class="form-hint">JPG, PNG, or WEBP, Maximum 2 MB.</p>
    @if (! empty($gambarUrl))
        <p class="form-hint">Current image: <a href="{{ $gambarUrl }}" target="_blank" rel="noopener">lihat</a>. Select a new file only if you wish to replace it.</p>
    @endif
    @error('gambar') <p class="form-error">{{ $message }}</p> @enderror
</div>