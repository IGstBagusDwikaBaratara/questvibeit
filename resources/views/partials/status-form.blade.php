{{-- Pilihan status. Memilih "Selesai" memunculkan isian tanggal selesai. --}}
<form method="POST" action="{{ $aksi }}" class="status-form">
    @csrf
    @method('PATCH')

    <select name="status" class="status-select status-select--{{ $item->status }}" aria-label="Status">
        @foreach ($daftar as $kode => $label)
            <option value="{{ $kode }}" @selected($item->status === $kode)>{{ $label }}</option>
        @endforeach
    </select>

    <label class="status-tgl-wrap" @unless ($item->status === 'selesai') hidden @endunless>
        <span>Solve Date</span>
        <input type="date" name="tanggal_selesai" class="status-tgl"
               value="{{ $item->tanggal_selesai?->format('Y-m-d') }}"
               min="{{ $item->tanggal->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}">
    </label>

    <button type="submit" class="status-ok" hidden>SAVE</button>
</form>