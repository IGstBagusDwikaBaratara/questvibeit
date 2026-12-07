{{-- Status + Tanggal Selesai. Pakai: @include('partials.field-status', ['item' => ..., 'daftar' => ...]) --}}
@php $statusNilai = old('status', $item->status); @endphp

<div class="form-field">
    <label for="status">Status</label>
    <div class="select-wrap">
        <select class="input input--select @error('status') input--error @enderror" id="status" name="status" required>
            @foreach ($daftar as $kode => $label)
                <option value="{{ $kode }}" @selected($statusNilai === $kode)>{{ $label }}</option>
            @endforeach
        </select>
        <svg class="select-wrap__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10l5 5 5-5z"/></svg>
    </div>
    @error('status') <p class="form-error">{{ $message }}</p> @enderror
</div>

{{-- Tanggal selesai hanya tampil kalau status "Selesai" --}}
<div class="form-field" id="wrapTglSelesai" @if ($statusNilai !== 'selesai') hidden @endif>
    <label for="tanggal_selesai">Solve Date</label>
    <input class="input @error('tanggal_selesai') input--error @enderror" type="date" id="tanggal_selesai" name="tanggal_selesai"
           value="{{ old('tanggal_selesai', $item->tanggal_selesai?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
           max="{{ now()->format('Y-m-d') }}">
    @error('tanggal_selesai') <p class="form-error">{{ $message }}</p> @enderror
</div>

@push('scripts')
<script>
    (function () {
        const pilih = document.getElementById('status');
        const wrap  = document.getElementById('wrapTglSelesai');
        pilih.addEventListener('change', () => { wrap.hidden = pilih.value !== 'selesai'; });
    })(); 
</script>
@endpush