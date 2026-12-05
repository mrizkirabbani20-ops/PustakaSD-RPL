<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\PenugasanGuru;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasSiswaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $guru = $user->guru;

        $tahunAjaranAktif = TahunAjaran::where('status_aktif', true)->first();
        $semesterAktif = Semester::where('status_aktif', true)->first();

        $penugasans = $guru
            ? PenugasanGuru::with(['kelas', 'mataPelajaran'])
                ->where('id_guru', $guru->id)
                ->get()
            : collect();

        $kelasIds = $penugasans->pluck('id_kelas')->unique()->values();
        $kelasList = $penugasans->pluck('kelas')->filter()->unique('id')->sortBy(['tingkat', 'nama_kelas'])->values();

        $siswas = Siswa::with('kelas')
            ->whereIn('id_kelas', $kelasIds->isNotEmpty() ? $kelasIds : [-1])
            ->when($request->filled('id_kelas') && $kelasIds->contains($request->integer('id_kelas')), function ($query) use ($request) {
                $query->where('id_kelas', $request->integer('id_kelas'));
            })
            ->when($request->filled('status') && in_array($request->input('status'), ['Aktif', 'Nonaktif'], true), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            }, function ($query) {
                $query->where('status', 'Aktif');
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->input('q'));
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('guru.kelas-siswa', compact(
            'user',
            'guru',
            'tahunAjaranAktif',
            'semesterAktif',
            'penugasans',
            'kelasList',
            'siswas'
        ));
    }
}
