<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    public function loginView()
    {
        return view('users.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials['status_aktif'] = 1;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            AuditLogger::catat(
                'auth.login',
                'auth',
                $user?->getKey(),
                $user?->username,
                "Login ke panel sebagai {$user?->role}",
                ['role' => $user?->role],
                $user
            );

            $tujuan = $user?->isAdmin() ? route('dashboard.index') : route('pesanans.index');

            return redirect()->intended($tujuan);
        }

        return back()->withInput()->withErrors([
            'loginError' => 'Username atau kata sandi salah, atau akun Anda dinonaktifkan.',
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLogger::catat(
                'auth.logout',
                'auth',
                $user->getKey(),
                $user->username,
                'Keluar dari panel',
                ['role' => $user->role],
                $user
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%");
            }))
            ->orderBy('role')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'q'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $baru = User::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'status_aktif' => $request->boolean('status_aktif'),
        ]);

        AuditLogger::catat(
            'user.dibuat',
            'user',
            $baru->id_user,
            $baru->username,
            "Menambah pengguna {$baru->nama} ({$baru->role})",
            ['role' => $baru->role]
        );

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->rules($user), $this->messages());

        $aktifBaru = $request->boolean('status_aktif');

        // Jangan sampai tidak ada admin aktif yang tersisa
        if ($this->adminAktifTerakhir($user) && ($data['role'] !== 'admin' || ! $aktifBaru)) {
            return back()->withInput()->withErrors([
                'role' => 'Ini satu-satunya admin aktif. Jadikan pengguna lain admin dulu sebelum mengubahnya.',
            ]);
        }

        $update = [
            'nama' => $data['nama'],
            'username' => $data['username'],
            'role' => $data['role'],
            'status_aktif' => $aktifBaru,
        ];

        // Kata sandi hanya diganti kalau diisi
        if (! empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }

        $user->update($update);

        AuditLogger::catat(
            'user.diubah',
            'user',
            $user->id_user,
            $user->username,
            "Memperbarui akun {$user->nama} ({$user->role})",
            ['role' => $user->role, 'status_aktif' => $aktifBaru]
        );

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    // Aktifkan / nonaktifkan akun
    public function toggle(User $user)
    {
        if ($user->status_aktif) {
            if ($this->dirinyaSendiri($user)) {
                return back()->with('error', 'Kamu tidak bisa menonaktifkan akunmu sendiri.');
            }
            if ($this->adminAktifTerakhir($user)) {
                return back()->with('error', 'Ini satu-satunya admin aktif, tidak bisa dinonaktifkan.');
            }
        }

        $user->update(['status_aktif' => ! $user->status_aktif]);

        AuditLogger::catat(
            'user.toggle',
            'user',
            $user->id_user,
            $user->username,
            ($user->status_aktif ? 'Mengaktifkan' : 'Menonaktifkan')." akun {$user->nama}"
        );

        return back()->with('success',
            $user->status_aktif ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }

    public function destroy(User $user)
    {
        if ($this->dirinyaSendiri($user)) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }
        if ($this->adminAktifTerakhir($user)) {
            return back()->with('error', 'Ini satu-satunya admin aktif, tidak bisa dihapus.');
        }

        $namaTarget = $user->nama;
        $usernameTarget = $user->username;
        $idTarget = $user->id_user;

        try {
            $user->delete();
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key (sudah tercatat di pesanan/penjualan/pengeluaran)
            if ((string) $e->getCode() === '23000') {
                return back()->with('error',
                    'Pengguna ini sudah tercatat di transaksi sehingga tidak bisa dihapus. '
                    .'Nonaktifkan saja akunnya.');
            }
            throw $e;
        }

        AuditLogger::catat(
            'user.dihapus',
            'user',
            $idTarget,
            $usernameTarget,
            "Menghapus pengguna {$namaTarget} ({$usernameTarget})"
        );

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    private function rules(?User $user = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/',
                $user
                    ? Rule::unique('users', 'username')->ignore($user->getKey(), $user->getKeyName())
                    : Rule::unique('users', 'username'),
            ],
            'role' => ['required', 'in:admin,sales'],
            'password' => $user
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh huruf, angka, titik, garis bawah, dan strip.',
            'username.unique' => 'Username sudah dipakai pengguna lain.',
            'role.required' => 'Pilih peran pengguna.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }

    // Apakah $user adalah admin aktif terakhir
    private function adminAktifTerakhir(User $user): bool
    {
        if ($user->role !== 'admin' || ! $user->status_aktif) {
            return false;
        }

        $adaLain = User::where('role', 'admin')
            ->where('status_aktif', 1)
            ->where($user->getKeyName(), '!=', $user->getKey())
            ->exists();

        return ! $adaLain;
    }

    // Akun yang sedang login (selalu false selama login belum dibuat)
    private function dirinyaSendiri(User $user): bool
    {
        return auth()->check() && (string) auth()->id() === (string) $user->getKey();
    }
}
