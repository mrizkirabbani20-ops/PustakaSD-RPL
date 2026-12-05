<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $siswas = Siswa::with('kelas')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->input('q'));
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('id_kelas'), function ($query) use ($request) {
                $query->where('id_kelas', $request->integer('id_kelas'));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        $editSiswa = $request->filled('edit')
            ? Siswa::find($request->integer('edit'))
            : null;

        return view('admin.siswa', compact('siswas', 'kelasList', 'editSiswa'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:50', 'unique:siswas,nis'],
            'nisn' => ['required', 'string', 'max:50', 'unique:siswas,nisn'],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tanggal_lahir' => ['required', 'date'],
            'id_kelas' => ['required', 'exists:kelas,id'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'alamat' => ['required', 'string'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah digunakan oleh siswa lain.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah digunakan oleh siswa lain.',
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        Siswa::create($validated);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:50', Rule::unique('siswas', 'nis')->ignore($siswa->id)],
            'nisn' => ['required', 'string', 'max:50', Rule::unique('siswas', 'nisn')->ignore($siswa->id)],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tanggal_lahir' => ['required', 'date'],
            'id_kelas' => ['required', 'exists:kelas,id'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'alamat' => ['required', 'string'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah digunakan oleh siswa lain.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah digunakan oleh siswa lain.',
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        $siswa->update($validated);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', "Data siswa {$siswa->nama} berhasil diperbarui.");
    }

    public function toggleStatus(Siswa $siswa): RedirectResponse
    {
        $newStatus = $siswa->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $siswa->update(['status' => $newStatus]);

        return back()->with('success', "Status siswa {$siswa->nama} berhasil diubah menjadi {$newStatus}.");
    }
}
