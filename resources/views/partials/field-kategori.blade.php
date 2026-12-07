{{-- Kategori Utama + Sub Kategori (bertingkat).
     Pakai: @include('partials.field-kategori', ['kategoriNilai' => ..., 'subNilai' => ...]) --}}
@php
    $kategori        = config('kategori');
    $kategoriDipilih = old('kategori_utama', $kategoriNilai ?? null);
    $subDipilih      = old('subkategori', $subNilai ?? null);
    $subList         = is_string($kategoriDipilih) ? ($kategori[$kategoriDipilih] ?? []) : [];
@endphp

<div class="form-field">
    <label for="kategori_utama">Main Kategori</label>
    <div class="select-wrap">
        <select class="input input--select @error('kategori_utama') input--error @enderror" id="kategori_utama" name="kategori_utama" required>
            <option value="" disabled @selected(! $subList)>Choose Main Category</option>
            @foreach ($kategori as $nama => $subs)
                <option value="{{ $nama }}" @selected($kategoriDipilih === $nama)>{{ $nama }}</option>
            @endforeach
        </select>
        <svg class="select-wrap__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10l5 5 5-5z"/></svg>
    </div>
    @error('kategori_utama') <p class="form-error">{{ $message }}</p> @enderror
</div>

<div class="form-field">
    <label for="subkategori">Sub Categori</label>
    <div class="select-wrap">
        <select class="input input--select @error('subkategori') input--error @enderror" id="subkategori" name="subkategori" required @disabled(! $subList)>
            <option value="" disabled @selected(! in_array($subDipilih, $subList, true))>
                {{ $subList ? 'Choose sub Categori' : 'Select the main category first' }}
            </option>
            @foreach ($subList as $s)
                <option value="{{ $s }}" @selected($subDipilih === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <svg class="select-wrap__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10l5 5 5-5z"/></svg>
    </div>
    @error('subkategori') <p class="form-error">{{ $message }}</p> @enderror
</div>

@push('scripts')
<script>
    (function () {
        const katSel = document.getElementById('kategori_utama');
        const subSel = document.getElementById('subkategori');
        const peta   = @json($kategori); // { "Hardware": ["Printer", ...], ... }

        // Isi ulang Sub Kategori sesuai Kategori Utama yang dipilih
        function isiSub(kat) {
            const daftar = peta[kat] || [];
            subSel.innerHTML = '';

            const awal = new Option(kat ? 'Pilih sub kategori' : 'Pilih kategori utama dulu', '', true, true);
            awal.disabled = true;
            subSel.add(awal);

            daftar.forEach((s) => subSel.add(new Option(s, s)));
            subSel.disabled = daftar.length === 0;
        }

        katSel.addEventListener('change', () => isiSub(katSel.value));
    })();
</script>
@endpush