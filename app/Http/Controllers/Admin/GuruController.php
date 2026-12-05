<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(Request $request): View
    {
        $gurus = Guru::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->input('q'));
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nip_nuptk', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status') && in_array($request->input('status'), ['Aktif', 'Nonaktif'], true), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $editGuru = $request->filled('edit')
            ? Guru::find($request->integer('edit'))
            : null;

        return view('admin.guru', compact('gurus', 'editGuru'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip_nuptk' => ['nullable', 'string', 'max:50', 'unique:gurus,nip_nuptk'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'no_telepon' => ['required', 'string', 'max:30'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'alamat' => ['required', 'string'],
        ], [
            'nama.required' => 'Nama guru wajib diisi.',
            'nip_nuptk.unique' => 'NIP/NUPTK sudah terdaftar pada data guru lain.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'no_telepon.required' => 'No. telepon wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        Guru::create($validated);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, Guru $guru): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip_nuptk' => ['nullable', 'string', 'max:50', Rule::unique('gurus', 'nip_nuptk')->ignore($guru->id)],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'no_telepon' => ['required', 'string', 'max:30'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'alamat' => ['required', 'string'],
        ], [
            'nama.required' => 'Nama guru wajib diisi.',
            'nip_nuptk.unique' => 'NIP/NUPTK sudah terdaftar pada data guru lain.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'no_telepon.required' => 'No. telepon wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        $guru->update($validated);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', "Data guru {$guru->nama} berhasil diperbarui.");
    }

    public function toggleStatus(Guru $guru): RedirectResponse
    {
        $newStatus = $guru->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $guru->update(['status' => $newStatus]);

        return back()->with('success', "Status guru {$guru->nama} berhasil diubah menjadi {$newStatus}.");
    }
}
