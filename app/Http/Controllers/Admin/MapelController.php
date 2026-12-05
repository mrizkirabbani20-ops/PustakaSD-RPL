<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MapelController extends Controller
{
    public function index(Request $request): View
    {
        $mapels = MataPelajaran::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->input('q'));
                $query->where(function ($sub) use ($search) {
                    $sub->where('kode_mapel', 'like', "%{$search}%")
                        ->orWhere('nama_mapel', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status') && in_array($request->input('status'), ['Aktif', 'Nonaktif'], true), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->orderBy('nama_mapel')
            ->paginate(10)
            ->withQueryString();

        $editMapel = $request->filled('edit')
            ? MataPelajaran::find($request->integer('edit'))
            : null;

        return view('admin.mapel', compact('mapels', 'editMapel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'kode_mapel' => strtoupper(trim((string) $request->input('kode_mapel'))),
        ]);

        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', 'unique:mata_pelajarans,kode_mapel'],
            'nama_mapel' => ['required', 'string', 'max:255'],
            'is_pjok' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
        ]);

        MataPelajaran::create([
            'kode_mapel' => $validated['kode_mapel'],
            'nama_mapel' => $validated['nama_mapel'],
            'is_pjok' => $request->boolean('is_pjok'),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.mapel.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, MataPelajaran $mapel): RedirectResponse
    {
        $request->merge([
            'kode_mapel' => strtoupper(trim((string) $request->input('kode_mapel'))),
        ]);

        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', Rule::unique('mata_pelajarans', 'kode_mapel')->ignore($mapel->id)],
            'nama_mapel' => ['required', 'string', 'max:255'],
            'is_pjok' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
        ]);

        $mapel->update([
            'kode_mapel' => $validated['kode_mapel'],
            'nama_mapel' => $validated['nama_mapel'],
            'is_pjok' => $request->boolean('is_pjok'),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.mapel.index')
            ->with('success', "Mata pelajaran {$mapel->nama_mapel} berhasil diperbarui.");
    }

    public function toggleStatus(MataPelajaran $mapel): RedirectResponse
    {
        $newStatus = $mapel->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $mapel->update(['status' => $newStatus]);

        return back()->with('success', "Status mata pelajaran {$mapel->nama_mapel} berhasil diubah menjadi {$newStatus}.");
    }
}
