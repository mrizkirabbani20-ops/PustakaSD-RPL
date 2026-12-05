<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AkunGuruController extends Controller
{
    public const DEFAULT_PASSWORD = 'password';

    public function index(Request $request): View
    {
        $users = User::with('guru')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->input('q'));
                $query->where(function ($sub) use ($search) {
                    $sub->where('username', 'like', "%{$search}%")
                        ->orWhereHas('guru', fn ($guruQuery) => $guruQuery->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('status') && in_array($request->input('status'), ['1', '0'], true), function ($query) use ($request) {
                $query->where('status_aktif', $request->input('status') === '1');
            })
            ->when($request->filled('role') && in_array($request->input('role'), ['admin', 'guru', 'kepsek'], true), function ($query) use ($request) {
                $query->where('role', $request->input('role'));
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $guruTanpaAkun = Guru::where('status', 'Aktif')
            ->doesntHave('user')
            ->orderBy('nama')
            ->get();

        return view('admin.akun-guru', compact('users', 'guruTanpaAkun'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_guru' => ['required', 'exists:gurus,id', Rule::unique('users', 'id_guru')],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'id_guru.required' => 'Data guru wajib dipilih.',
            'id_guru.unique' => 'Guru yang dipilih sudah memiliki akun pengguna.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, garis bawah, atau tanda hubung.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = User::create([
            'id_guru' => $validated['id_guru'],
            'username' => trim($validated['username']),
            'password' => Hash::make($validated['password']),
            'role' => 'guru',
            'status_aktif' => $request->boolean('status_aktif'),
        ]);

        return redirect()
            ->route('admin.akun-guru.index')
            ->with('success', "Akun guru {$user->username} berhasil dibuat.");
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang Anda gunakan.');
        }

        $user->update([
            'status_aktif' => ! $user->status_aktif,
        ]);

        $label = $user->status_aktif ? 'Aktif' : 'Nonaktif';

        return back()->with('success', "Status akun {$user->username} berhasil diubah menjadi {$label}.");
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $user->update([
            'password' => Hash::make(self::DEFAULT_PASSWORD),
        ]);

        return back()->with(
            'success',
            "Password akun {$user->username} berhasil di-reset ke password default: ".self::DEFAULT_PASSWORD
        );
    }
}
