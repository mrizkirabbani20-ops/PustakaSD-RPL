<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $kelasList = Kelas::withCount([
            'siswas as siswa_aktif_count' => fn ($query) => $query->where('status', 'Aktif'),
            'siswas',
        ])
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->input('q'));
                $query->where('nama_kelas', 'like', "%{$search}%");
            })
            ->when($request->filled('tingkat'), function ($query) use ($request) {
                $query->where('tingkat', $request->integer('tingkat'));
            })
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        $editKelas = $request->filled('edit')
            ? Kelas::find($request->integer('edit'))
            : null;

        return view('admin.kelas', compact('kelasList', 'editKelas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tingkat' => ['required', 'integer', 'min:1', 'max:6'],
            'nama_kelas' => ['required', 'string', 'max:100', 'unique:kelas,nama_kelas'],
        ], [
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
            'tingkat.min' => 'Tingkat kelas harus antara 1 sampai 6.',
            'tingkat.max' => 'Tingkat kelas harus antara 1 sampai 6.',
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah terdaftar.',
        ]);

        Kelas::create($validated);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Kelas $kela): RedirectResponse
    {
        $validated = $request->validate([
            'tingkat' => ['required', 'integer', 'min:1', 'max:6'],
            'nama_kelas' => ['required', 'string', 'max:100', Rule::unique('kelas', 'nama_kelas')->ignore($kela->id)],
        ], [
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
            'tingkat.min' => 'Tingkat kelas harus antara 1 sampai 6.',
            'tingkat.max' => 'Tingkat kelas harus antara 1 sampai 6.',
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah terdaftar.',
        ]);

        $kela->update($validated);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', "Data kelas {$kela->nama_kelas} berhasil diperbarui.");
    }

    public function destroy(Kelas $kela): RedirectResponse
    {
        if ($kela->siswas()->where('status', 'Aktif')->exists()) {
            return back()->with('error', "Kelas {$kela->nama_kelas} tidak dapat dihapus karena masih memiliki siswa aktif.");
        }

        if ($kela->siswas()->exists() || $kela->penilaians()->exists()) {
            return back()->with('error', "Kelas {$kela->nama_kelas} tidak dapat dihapus karena masih memiliki riwayat data siswa atau penilaian.");
        }

        $nama = $kela->nama_kelas;
        $kela->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', "Data kelas {$nama} berhasil dihapus.");
    }
}
