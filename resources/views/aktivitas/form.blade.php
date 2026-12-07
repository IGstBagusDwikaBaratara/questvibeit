@extends('layouts.plain')

@section('title', $item ? 'Ubah Aktivitas' : 'Tambah Aktivitas')

@section('back', route('aktivitas.index'))

@section('content')
<section class="sheet sheet--narrow">
    <h1 class="sheet__title">{{ $item ? 'UBAH AKTIVITAS' : 'TAMBAH AKTIVITAS' }}</h1>

    {{-- enctype multipart WAJIB supaya gambar bisa terkirim --}}
    <form method="POST" action="{{ $item ? route('aktivitas.update', $item) : route('aktivitas.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($item) @method('PUT') @endif

        <div class="form-field">
            <label for="tanggal">Date</label>
            <input class="input @error('tanggal') input--error @enderror" type="date" id="tanggal" name="tanggal"
                   value="{{ old('tanggal', $item?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
            @error('tanggal') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        @include('partials.field-area', ['nilai' => $item?->area])

        @include('partials.field-kategori', ['kategoriNilai' => $item?->kategori_utama, 'subNilai' => $item?->subkategori])

        <div class="form-field">
            <label for="deskripsi">Description</label>
            <textarea class="input input--area @error('deskripsi') input--error @enderror" id="deskripsi" name="deskripsi" rows="3" maxlength="2000" placeholder="Jelaskan aktivitas yang dikerjakan" required>{{ old('deskripsi', $item?->deskripsi) }}</textarea>
            @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        @if ($item)
            @include('partials.field-status', ['item' => $item, 'daftar' => \App\Models\Aktivitas::STATUS])
        @endif

        @include('partials.field-gambar', ['gambarUrl' => $item?->gambar_url])

        <button type="submit" class="btn-save">{{ $item ? 'PERBARUI' : 'SIMPAN' }}</button>
    </form>
</section>
@endsection