<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanGuru;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenugasanGuruController extends Controller
{
    public function index(Request $request): View
    {
        $penugasans = PenugasanGuru::with(['guru', 'kelas', 'mataPelajaran'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->input('q'));
                $query->where(function ($sub) use ($search) {
                    $sub->whereHas('guru', fn ($guruQuery) => $guruQuery->where('nama', 'like', "%{$search}%"))
                        ->orWhereHas('mataPelajaran', function ($mapelQuery) use ($search) {
                            $mapelQuery->where('nama_mapel', 'like', "%{$search}%")
                                ->orWhere('kode_mapel', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('id_kelas'), function ($query) use ($request) {
                $query->where('id_kelas', $request->integer('id_kelas'));
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $guruList = Guru::where('status', 'Aktif')->orderBy('nama')->get();
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $mapelList = MataPelajaran::where('status', 'Aktif')->orderBy('nama_mapel')->get();

        return view('admin.penugasan-guru', compact('penugasans', 'guruList', 'kelasList', 'mapelList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_guru' => ['required', 'exists:gurus,id'],
            'id_kelas' => ['required', 'exists:kelas,id'],
            'id_mapel' => ['required', 'exists:mata_pelajarans,id'],
            'is_guru_kelas' => ['nullable', 'boolean'],
        ], [
            'id_guru.required' => 'Guru wajib dipilih.',
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'id_mapel.required' => 'Mata pelajaran wajib dipilih.',
        ]);

        $sudahAda = PenugasanGuru::where('id_guru', $validated['id_guru'])
            ->where('id_kelas', $validated['id_kelas'])
            ->where('id_mapel', $validated['id_mapel'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->with('error', 'Penugasan dengan kombinasi Guru, Kelas, dan Mata Pelajaran tersebut sudah ada.');
        }

        PenugasanGuru::create([
            'id_guru' => $validated['id_guru'],
            'id_kelas' => $validated['id_kelas'],
            'id_mapel' => $validated['id_mapel'],
            'is_guru_kelas' => $request->boolean('is_guru_kelas'),
        ]);

        return redirect()
            ->route('admin.penugasan-guru.index')
            ->with('success', 'Penugasan guru berhasil ditambahkan.');
    }

    public function destroy(PenugasanGuru $penugasanGuru): RedirectResponse
    {
        $penugasanGuru->delete();

        return redirect()
            ->route('admin.penugasan-guru.index')
            ->with('success', 'Penugasan guru berhasil dihapus.');
    }
}
