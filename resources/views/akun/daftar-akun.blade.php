@extends('layouts.app')

@section('title', 'Kelola Akun')

{{-- Kolom cari di bilah atas: mencari nama, username, divisi, atau peran --}}
@section('topbar_center')
    <form method="GET" action="{{ route('akun.index') }}" class="search" role="search">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari akun" aria-label="Cari akun">
    </form>
@endsection

@section('content')
    <h1 class="page-title">Manage Accounts</h1>
    <p class="page-subtitle">System User Account Management</p>

    {{-- Pesan sukses / gagal --}}
    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="notice notice--error" role="alert">{{ session('error') }}</div>
    @endif
    @error('role')
        <div class="notice notice--error" role="alert">{{ $message }}</div>
    @enderror

    <div class="table-card">
        {{-- table-scroll: kalau layar sempit, tabel bisa digeser ke samping --}}
        <div class="table-scroll">
            <table class="akun-tbl">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Division</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($akun as $a)
                        {{-- $saya = true kalau baris ini adalah akun yang sedang login --}}
                        @php $saya = $a->is(auth()->user()); @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $a->name }}</td>
                            <td>{{ $a->username }}</td>
                            <td>{{ $a->division ?: '-' }}</td>

                            {{-- Peran: dropdown yang langsung menyimpan saat diganti (lihat script di bawah) --}}
                            <td>
                                <form method="POST" action="{{ route('akun.peran', $a) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="select-wrap akun-peran">
                                        <select name="role" class="input input--select js-peran"
                                                aria-label="Peran {{ $a->name }}"
                                                @disabled($saya)
                                                @if ($saya) title="Peran akun sendiri tidak bisa diubah" @endif>
                                            @foreach (\App\Models\User::PERAN as $kode => $label)
                                                <option value="{{ $kode }}" @selected($a->role === $kode)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <svg class="select-wrap__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10l5 5 5-5z"/></svg>
                                    </div>
                                    {{-- Cadangan kalau JavaScript tidak jalan --}}
                                    <noscript><button type="submit" class="btn-add">SAVE</button></noscript>
                                </form>
                            </td>

                            {{-- Aksi: edit (pensil) dan hapus (tong sampah) --}}
                            <td class="akun-aksi">
                                <a href="{{ route('akun.edit', $a) }}" class="act" aria-label="Edit akun {{ $a->name }}" title="Edit">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                </a>

                                {{-- Akun sendiri tidak bisa dihapus, jadi ikonnya tidak ditampilkan.
                                     data-confirm = layar konfirmasi gelap; data-detail = baris tambahan di bawah pertanyaan. --}}
                                @unless ($saya)
                                    <form method="POST" action="{{ route('akun.destroy', $a) }}"
                                          data-confirm
                                          data-detail="This “{{ $a->name }}” Account Cannot login anymore. The tickets he once created still exist.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="act act--del" aria-label="Hapus akun {{ $a->name }}" title="Hapus">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                        </button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="akun-tbl__empty">
                                @if ($q !== '')
                                    No accounts matches with “{{ $q }}”.
                                @else
                                    No Account yet.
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
<script>
    // Mengganti pilihan Peran langsung menyimpan (tanpa tombol).
    // requestSubmit() = mengirim form seperti saat tombol submit ditekan.
    document.querySelectorAll('.js-peran').forEach((pilihan) => {
        pilihan.addEventListener('change', () => pilihan.form.requestSubmit());
    });
</script>
@endpush