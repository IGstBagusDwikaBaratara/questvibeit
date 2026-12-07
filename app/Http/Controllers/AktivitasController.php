<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\User;
use App\Notifications\DataBaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AktivitasController extends Controller
{
    // Tabel semua aktivitas, terbaru di atas
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $items = Aktivitas::query()
            ->with('user')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('area', 'like', "%{$q}%")
                      ->orWhere('kategori_utama', 'like', "%{$q}%")
                      ->orWhere('subkategori', 'like', "%{$q}%")
                      ->orWhere('deskripsi', 'like', "%{$q}%")
                      ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('aktivitas.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('aktivitas.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('tiket', 'public');
        }

        // Petugas = akun yang sedang login. Aktivitas baru selalu "Dalam Proses".
        $data['user_id']         = $request->user()->id;
        $data['status']          = 'proses';
        $data['tanggal_selesai'] = null;

        $aktivitas = Aktivitas::create($data);

        // Beritahu semua akun lain (admin dan staf) lewat lonceng
        Notification::send(
            User::where('id', '!=', $request->user()->id)->get(),
            new DataBaru(
                $request->user()->name,
                'menambahkan aktivitas baru: ' . $aktivitas->kategori_utama . ' - ' . $aktivitas->subkategori . ' di ' . $aktivitas->area . '.',
                route('aktivitas.index', [], false),
                'aktivitas'
            )
        );

        return redirect()->route('aktivitas.index')->with('status', 'Activity successfully added.');
    }

    public function edit(Aktivitas $aktivitas)
    {
        return view('aktivitas.form', ['item' => $aktivitas]);
    }

    public function update(Request $request, Aktivitas $aktivitas)
    {
        $data = $this->validated($request);

        // Gambar baru menggantikan yang lama; kalau kosong, gambar lama dibiarkan
        if ($request->hasFile('gambar')) {
            if ($aktivitas->gambar) {
                Storage::disk('public')->delete($aktivitas->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('tiket', 'public');
        }

        $aktivitas->update($data);

        return redirect()->route('aktivitas.index')->with('status', 'Aktivitas berhasil diperbarui.');
    }

    // Ubah status lewat pilihan di tabel. "Selesai" wajib punya tanggal selesai.
    public function status(Request $request, Aktivitas $aktivitas)
    {
        $data = $request->validate([
            'status'          => ['required', Rule::in(array_keys(Aktivitas::STATUS))],
            'tanggal_selesai' => [
                'required_if:status,selesai', 'nullable', 'date',
                'after_or_equal:' . $aktivitas->tanggal->format('Y-m-d'),
                'before_or_equal:today',
            ],
        ], [
            'status.in'                       => 'Invalid status.',
            'tanggal_selesai.required_if'     => 'Fill in the completion date first.',
            'tanggal_selesai.date'            => 'The end date format is invalid.',
            'tanggal_selesai.after_or_equal'  => 'The end date cannot be earlier than the activity date.',
            'tanggal_selesai.before_or_equal' => 'The completion date cannot be later than today.',
        ]);

        if ($data['status'] !== 'selesai') {
            $data['tanggal_selesai'] = null;
        }

        $aktivitas->update($data);

        return back()->with('status', 'Activity status updated.');
    }

    public function destroy(Aktivitas $aktivitas)
    {
        if ($aktivitas->gambar) {
            Storage::disk('public')->delete($aktivitas->gambar);
        }
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')->with('status', 'Activity Already Deleted.');
    }

    // Aturan isian form, dipakai bersama oleh store() dan update()
    private function validated(Request $request): array
    {
        $kategori = config('kategori');
        $kat      = $request->input('kategori_utama');
        $subList  = is_string($kat) ? ($kategori[$kat] ?? []) : [];

        $data = $request->validate([
            'tanggal'         => ['required', 'date'],
            'area'            => ['required', 'string', 'max:100'],
            'kategori_utama'  => ['required', Rule::in(array_keys($kategori))],
            'subkategori'     => ['required', Rule::in($subList)],
            'deskripsi'       => ['required', 'string', 'max:2000'],
            'status'          => ['sometimes', 'required', Rule::in(array_keys(Aktivitas::STATUS))],
            'tanggal_selesai' => ['required_if:status,selesai', 'nullable', 'date', 'after_or_equal:tanggal', 'before_or_equal:today'],
            'gambar'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'tanggal.required'                => 'Tanggal wajib diisi.',
            'tanggal.date'                    => 'Format tanggal tidak valid.',
            'area.required'                   => 'Area wajib diisi.',
            'area.max'                        => 'Area maksimal 100 karakter.',
            'kategori_utama.required'         => 'Pilih kategori utama.',
            'kategori_utama.in'               => 'Kategori utama tidak ada dalam daftar.',
            'subkategori.required'            => 'Pilih subkategori.',
            'subkategori.in'                  => 'Subkategori tidak sesuai dengan kategori utama.',
            'deskripsi.required'              => 'Deskripsi wajib diisi.',
            'deskripsi.max'                   => 'Deskripsi maksimal 2000 karakter.',
            'status.in'                       => 'Status tidak valid.',
            'tanggal_selesai.required_if'     => 'Isi tanggal selesai.',
            'tanggal_selesai.after_or_equal'  => 'Tanggal selesai tidak boleh sebelum tanggal aktivitas.',
            'tanggal_selesai.before_or_equal' => 'Tanggal selesai tidak boleh lebih dari hari ini.',
            'gambar.image'                    => 'File harus berupa gambar.',
            'gambar.mimes'                    => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'gambar.max'                      => 'Ukuran gambar maksimal 2 MB.',
        ]);

        unset($data['gambar']); // file diproses terpisah

        if (($data['status'] ?? 'proses') !== 'selesai') {
            $data['tanggal_selesai'] = null;
        }

        return $data;
    }
}