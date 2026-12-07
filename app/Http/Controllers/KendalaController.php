<?php

namespace App\Http\Controllers;

use App\Models\Kendala;
use App\Models\User;
use App\Notifications\DataBaru;
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KendalaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $items = Kendala::query()
            ->with('petugas')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama_pelapor', 'like', "%{$q}%")
                      ->orWhere('area', 'like', "%{$q}%")
                      ->orWhere('kategori_utama', 'like', "%{$q}%")
                      ->orWhere('subkategori', 'like', "%{$q}%")
                      ->orWhere('kendala', 'like', "%{$q}%")
                      ->orWhere('solusi', 'like', "%{$q}%")
                      ->orWhereHas('petugas', fn ($u) => $u->where('username', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('kendala.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('kendala.form', ['item' => null, 'petugas' => $this->daftarPetugas()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kendala', 'public');
        }

        $data['user_id']         = $request->user()->id;
        $data['status']          = 'proses';
        $data['tanggal_selesai'] = null;

        $kendala = Kendala::create($data);

        // Beritahu semua akun lain (admin dan staf) lewat lonceng
        Notification::send(
            User::where('id', '!=', $request->user()->id)->get(),
            new DataBaru(
                $request->user()->name,
                'mencatat kendala baru dari ' . $kendala->nama_pelapor . ': ' . $kendala->kategori_utama . ' - ' . $kendala->subkategori . ' di ' . $kendala->area . '.',
                route('kendala.index', [], false),
                'kendala'
            )
        );

        return redirect()->route('kendala.index')->with('status', 'Kendala berhasil ditambahkan.');
    }

    public function edit(Kendala $kendala)
    {
        return view('kendala.form', ['item' => $kendala, 'petugas' => $this->daftarPetugas()]);
    }

    public function update(Request $request, Kendala $kendala)
    {
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            if ($kendala->gambar) {
                Storage::disk('public')->delete($kendala->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('kendala', 'public');
        }

        // Ditandai selesai tapi belum ada petugas: akun yang mengubah dicatat sebagai petugas
        if (($data['status'] ?? null) === 'selesai' && empty($data['petugas_id'])) {
            $data['petugas_id'] = $request->user()->id;
        }

        $kendala->update($data);

        return redirect()->route('kendala.index')->with('status', 'Kendala berhasil diperbarui.');
    }

    // Ubah status lewat pilihan di tabel
    public function status(Request $request, Kendala $kendala)
    {
        $data = $request->validate([
            'status'          => ['required', Rule::in(array_keys(Kendala::STATUS))],
            'tanggal_selesai' => [
                'required_if:status,selesai', 'nullable', 'date',
                'after_or_equal:' . $kendala->tanggal->format('Y-m-d'),
                'before_or_equal:today',
            ],
        ], [
            'status.in'                       => 'Status tidak valid.',
            'tanggal_selesai.required_if'     => 'Isi tanggal selesai dulu.',
            'tanggal_selesai.date'            => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal'  => 'Tanggal selesai tidak boleh sebelum tanggal kendala.',
            'tanggal_selesai.before_or_equal' => 'Tanggal selesai tidak boleh lebih dari hari ini.',
        ]);

        if ($data['status'] !== 'selesai') {
            $data['tanggal_selesai'] = null;
        } elseif (! $kendala->petugas_id) {
            $data['petugas_id'] = $request->user()->id;
        }

        $kendala->update($data);

        return back()->with('status', 'Status kendala diperbarui.');
    }

    public function destroy(Kendala $kendala)
    {
        if ($kendala->gambar) {
            Storage::disk('public')->delete($kendala->gambar);
        }
        $kendala->delete();

        return redirect()->route('kendala.index')->with('status', 'Data kendala dihapus.');
    }

    private function daftarPetugas()
    {
        return User::orderBy('username')->get(['id', 'username', 'name']);
    }

    private function validated(Request $request): array
    {
        $kategori = config('kategori');
        $kat      = $request->input('kategori_utama');
        $subList  = is_string($kat) ? ($kategori[$kat] ?? []) : [];

        $data = $request->validate([
            'tanggal'         => ['required', 'date'],
            'nama_pelapor'    => ['required', 'string', 'max:100'],
            'area'            => ['required', 'string', 'max:100'],
            'kategori_utama'  => ['required', Rule::in(array_keys($kategori))],
            'subkategori'     => ['required', Rule::in($subList)],
            'kendala'         => ['required', 'string', 'max:2000'],
            'petugas_id'      => ['nullable', 'exists:users,id'],
            'solusi'          => ['nullable', 'string', 'max:2000'],
            'status'          => ['sometimes', 'required', Rule::in(array_keys(Kendala::STATUS))],
            'tanggal_selesai' => ['required_if:status,selesai', 'nullable', 'date', 'after_or_equal:tanggal', 'before_or_equal:today'],
            'gambar'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'tanggal.required'                => 'Tanggal wajib diisi.',
            'tanggal.date'                    => 'Format tanggal tidak valid.',
            'nama_pelapor.required'           => 'Nama pelapor wajib diisi.',
            'nama_pelapor.max'                => 'Nama pelapor maksimal 100 karakter.',
            'area.required'                   => 'Area wajib diisi.',
            'area.max'                        => 'Area maksimal 100 karakter.',
            'kategori_utama.required'         => 'Pilih kategori utama.',
            'kategori_utama.in'               => 'Kategori utama tidak ada dalam daftar.',
            'subkategori.required'            => 'Pilih subkategori.',
            'subkategori.in'                  => 'Subkategori tidak sesuai dengan kategori utama.',
            'kendala.required'                => 'Kendala wajib diisi.',
            'kendala.max'                     => 'Kendala maksimal 2000 karakter.',
            'petugas_id.exists'               => 'Petugas tidak ditemukan.',
            'solusi.max'                      => 'Solusi maksimal 2000 karakter.',
            'status.in'                       => 'Status tidak valid.',
            'tanggal_selesai.required_if'     => 'Isi tanggal selesai.',
            'tanggal_selesai.after_or_equal'  => 'Tanggal selesai tidak boleh sebelum tanggal kendala.',
            'tanggal_selesai.before_or_equal' => 'Tanggal selesai tidak boleh lebih dari hari ini.',
            'gambar.image'                    => 'File harus berupa gambar.',
            'gambar.mimes'                    => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'gambar.max'                      => 'Ukuran gambar maksimal 2 MB.',
        ]);

        unset($data['gambar']);

        if (($data['status'] ?? 'proses') !== 'selesai') {
            $data['tanggal_selesai'] = null;
        }

        return $data;
    }
}