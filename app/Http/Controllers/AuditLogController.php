<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'id_user' => ['nullable', 'integer'],
            'role' => ['nullable', 'in:admin,sales'],
            'entitas' => ['nullable', 'string', 'max:50'],
        ]);

        $q = trim((string) $request->query('q', ''));
        $idUser = $request->query('id_user');
        $role = $request->query('role');
        $entitas = $request->query('entitas');
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $logs = AuditLog::query()
            ->with('user')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q): void {
                $w->where('kode_referensi', 'like', "%{$q}%")
                    ->orWhere('nama_user', 'like', "%{$q}%")
                    ->orWhere('keterangan', 'like', "%{$q}%");
            }))
            ->when($idUser, fn ($query) => $query->where('id_user', (int) $idUser))
            ->when($role, fn ($query) => $query->where('role_user', $role))
            ->when($entitas, fn ($query) => $query->where('entitas', $entitas))
            ->when($dari, fn ($query) => $query->whereDate('created_at', '>=', $dari))
            ->when($sampai, fn ($query) => $query->whereDate('created_at', '<=', $sampai))
            ->orderByDesc('id_audit_log')
            ->paginate(20)
            ->withQueryString();

        // Ringkasan petugas yang paling aktif melayani pesanan hari ini
        $rekapHariIni = AuditLog::query()
            ->whereDate('created_at', now('Asia/Jakarta')->toDateString())
            ->whereIn('aksi', ['pesanan.dibuat_panel', 'pesanan.status_diubah', 'pembayaran.dicatat'])
            ->whereNotNull('id_user')
            ->selectRaw('id_user, MAX(nama_user) as nama_user, MAX(role_user) as role_user, COUNT(*) as total_aksi, COUNT(DISTINCT kode_referensi) as total_pesanan')
            ->groupBy('id_user')
            ->orderByDesc('total_aksi')
            ->get();

        $daftarPengguna = User::query()
            ->orderBy('role')
            ->orderBy('nama')
            ->get(['id_user', 'nama', 'role']);

        return view('audit_logs.index', compact(
            'logs',
            'rekapHariIni',
            'daftarPengguna',
            'q',
            'idUser',
            'role',
            'entitas',
            'dari',
            'sampai'
        ));
    }
}
