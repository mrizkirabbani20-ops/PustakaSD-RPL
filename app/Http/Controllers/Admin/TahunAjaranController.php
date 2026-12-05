<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TahunAjaranController extends Controller
{
    public function index(Request $request): View
    {
        $tahunAjarans = TahunAjaran::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->input('q'));
                $query->where('nama_tahun_ajaran', 'like', "%{$search}%");
            })
            ->when($request->filled('status') && in_array($request->input('status'), ['1', '0'], true), function ($query) use ($request) {
                $query->where('status_aktif', $request->input('status') === '1');
            })
            ->orderByDesc('status_aktif')
            ->orderByDesc('nama_tahun_ajaran')
            ->paginate(10)
            ->withQueryString();

        $semesters = Semester::orderByDesc('status_aktif')->orderBy('id')->get();

        return view('admin.tahun-ajaran', compact('tahunAjarans', 'semesters'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tahun_ajaran' => ['required', 'string', 'max:20', 'unique:tahun_ajarans,nama_tahun_ajaran'],
            'set_aktif' => ['nullable', 'boolean'],
        ], [
            'nama_tahun_ajaran.required' => 'Nama tahun ajaran wajib diisi.',
            'nama_tahun_ajaran.unique' => 'Tahun ajaran tersebut sudah terdaftar.',
        ]);

        $setAktif = $request->boolean('set_aktif');

        DB::transaction(function () use ($validated, $setAktif) {
            if ($setAktif) {
                TahunAjaran::query()->update(['status_aktif' => false]);
            }

            TahunAjaran::create([
                'nama_tahun_ajaran' => trim($validated['nama_tahun_ajaran']),
                'status_aktif' => $setAktif,
            ]);
        });

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('success', "Tahun ajaran {$validated['nama_tahun_ajaran']} berhasil ditambahkan.");
    }

    public function activateTahunAjaran(TahunAjaran $tahunAjaran): RedirectResponse
    {
        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::query()->update(['status_aktif' => false]);
            $tahunAjaran->update(['status_aktif' => true]);
        });

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('success', "Tahun ajaran {$tahunAjaran->nama_tahun_ajaran} berhasil diaktifkan.");
    }

    public function activateSemester(Semester $semester): RedirectResponse
    {
        DB::transaction(function () use ($semester) {
            Semester::query()->update(['status_aktif' => false]);
            $semester->update(['status_aktif' => true]);
        });

        return redirect()
            ->route('admin.tahun-ajaran.index')
            ->with('success', "Semester {$semester->nama_semester} berhasil diaktifkan.");
    }
}
