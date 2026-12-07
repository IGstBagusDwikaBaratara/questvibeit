@extends('layouts.plain')

@section('title', $item ? 'Ubah Kendala' : 'Tambah Kendala')

@section('back', route('kendala.index'))

@section('content')
<section class="sheet sheet--narrow">
    <h1 class="sheet__title">{{ $item ? 'UBAH KENDALA' : 'TAMBAH KENDALA' }}</h1>

    <form method="POST" action="{{ $item ? route('kendala.update', $item) : route('kendala.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($item) @method('PUT') @endif

        <div class="form-field">
            <label for="tanggal">Date</label>
            <input class="input @error('tanggal') input--error @enderror" type="date" id="tanggal" name="tanggal"
                   value="{{ old('tanggal', $item?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
            @error('tanggal') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="nama_pelapor">Name Complainant</label>
            <input class="input @error('nama_pelapor') input--error @enderror" type="text" id="nama_pelapor" name="nama_pelapor"
                   value="{{ old('nama_pelapor', $item?->nama_pelapor) }}" maxlength="100" autocomplete="off"
                   placeholder="Nama orang yang melaporkan" required>
            @error('nama_pelapor') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        @include('partials.field-area', ['nilai' => $item?->area])

        @include('partials.field-kategori', ['kategoriNilai' => $item?->kategori_utama, 'subNilai' => $item?->subkategori])

        <div class="form-field">
            <label for="kendala">Constraint</label>
            <textarea class="input input--area @error('kendala') input--error @enderror" id="kendala" name="kendala" rows="3" maxlength="2000" placeholder="Jelaskan kendala yang terjadi" required>{{ old('kendala', $item?->kendala) }}</textarea>
            @error('kendala') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="petugas_id">Officer</label>
            <div class="select-wrap">
                <select class="input input--select @error('petugas_id') input--error @enderror" id="petugas_id" name="petugas_id">
                    <option value="">Belum ada petugas</option>
                    @foreach ($petugas as $u)
                        <option value="{{ $u->id }}" @selected((string) old('petugas_id', $item ? $item->petugas_id : auth()->id()) === (string) $u->id)>{{ $u->username }}</option>
                    @endforeach
                </select>
                <svg class="select-wrap__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10l5 5 5-5z"/></svg>
            </div>
            @error('petugas_id') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="solusi">Solution (opsional)</label>
            <textarea class="input input--area @error('solusi') input--error @enderror" id="solusi" name="solusi" rows="3" maxlength="2000" placeholder="Cara kendala ini diatasi">{{ old('solusi', $item?->solusi) }}</textarea>
            @error('solusi') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        @if ($item)
            @include('partials.field-status', ['item' => $item, 'daftar' => \App\Models\Kendala::STATUS])
        @endif

        @include('partials.field-gambar', ['gambarUrl' => $item?->gambar_url])

        <button type="submit" class="btn-save">{{ $item ? 'PERBARUI' : 'SIMPAN' }}</button>
    </form>
</section>
@endsection