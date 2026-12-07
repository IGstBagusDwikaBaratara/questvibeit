{{-- Isian Area. Pakai: @include('partials.field-area', ['nilai' => ...]) --}}
<div class="form-field">
    <label for="area">Area</label>
    <input class="input @error('area') input--error @enderror" type="text" id="area" name="area"
           list="daftarArea" value="{{ old('area', $nilai ?? null) }}"
           maxlength="100" autocomplete="off" placeholder="Contoh: Front Office" required>
    <datalist id="daftarArea">
        <option value="Front Office">
        <option value="Lobby">
        <option value="Restaurant">
        <option value="Room">
        <option value="Housekeeping">
        <option value="Back Office">
        <option value="Server Room">
        <option value="Pool">
        <option value="Parkir">
    </datalist>
    @error('area') <p class="form-error">{{ $message }}</p> @enderror
</div>