@extends('layouts.app')

@section('title', 'Data Kendala')

@section('topbar_center')
    <form method="GET" action="{{ route('kendala.index') }}" class="search" role="search">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari kendala" aria-label="Cari kendala">
    </form>
@endsection

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Constraint Data</h1>
            <p class="page-subtitle">List of reported IT issues</p>
        </div>
        <a href="{{ route('kendala.create') }}" class="btn-add">+ Add Data</a>
    </div>

    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice notice--error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="table-card">
        <div class="table-scroll">
            <table class="tbl tbl--data tbl--kendala">
                <thead>
                    <tr>
                        <th class="kol-no">No</th>
                        <th class="kol-tgl">Date</th>
                        <th class="kol-orang">Name Complainant</th>
                        <th class="kol-area">Area</th>
                        <th class="kol-kat">Main Category</th>
                        <th class="kol-sub">Sub Categori</th>
                        <th>Constraint</th>
                        <th class="kol-gambar">Image</th>
                        <th class="kol-status">Status</th>
                        <th class="kol-orang">Officer</th>
                        <th>Solution</th>
                        <th class="kol-aksi">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $k)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $k->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $k->nama_pelapor }}</td>
                            <td>{{ $k->area ?: '-' }}</td>
                            <td>{{ $k->kategori_utama }}</td>
                            <td>{{ $k->subkategori }}</td>
                            <td class="tbl__text">{{ $k->kendala }}</td>
                            <td>
                                @if ($k->gambar_url)
                                    <a href="{{ $k->gambar_url }}" target="_blank" rel="noopener">
                                        <img class="thumb" src="{{ $k->gambar_url }}" alt="Gambar kendala">
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @include('partials.status-form', [
                                    'item'   => $k,
                                    'aksi'   => route('kendala.status', $k),
                                    'daftar' => \App\Models\Kendala::STATUS,
                                ])
                            </td>
                            <td>{{ $k->petugas->username ?? '-' }}</td>
                            <td class="tbl__text">{{ $k->solusi ?: '-' }}</td>
                            <td class="tbl__act">
                                <a href="{{ route('kendala.edit', $k) }}" class="act" aria-label="Ubah kendala" title="Ubah">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('kendala.destroy', $k) }}" data-confirm>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="act act--del" aria-label="Hapus kendala" title="Hapus">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="tbl__empty">
                                @if ($q !== '')
                                    There are no obstacles that match “{{ $q }}”.
                                @else
                                    No data on issues yet. Press the + Add Data button to add an entry.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    @include('partials.status-js')
@endpush