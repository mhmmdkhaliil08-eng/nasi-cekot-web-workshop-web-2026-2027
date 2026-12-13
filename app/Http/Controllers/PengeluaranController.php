<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari'     => ['nullable', 'date'],
            'sampai'   => ['nullable', 'date', 'after_or_equal:dari'],
            'kategori' => ['nullable', 'in:bahan_baku,operasional,gaji,lainnya'],
            'q'        => ['nullable', 'string', 'max:100'],
        ]);

        // Default: dari awal bulan ini sampai hari ini (WIB)
        $dari     = $request->input('dari') ?: now('Asia/Jakarta')->startOfMonth()->toDateString();
        $sampai   = $request->input('sampai') ?: now('Asia/Jakarta')->toDateString();
        $kategori = $request->input('kategori');
        $q        = trim((string) $request->input('q', ''));

        $dalamRentang = Pengeluaran::query()
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai);

        // Rincian per kategori (tidak terpengaruh filter kategori/pencarian)
        $perKategori = (clone $dalamRentang)
            ->selectRaw('kategori, COUNT(*) as banyak, SUM(jumlah) as total')
            ->groupBy('kategori')
            ->get()
            ->keyBy('kategori');

        // Data tabel + ringkasan (ikut filter)
        $disaring = (clone $dalamRentang)
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', fn ($query) => $query->where('keterangan', 'like', "%{$q}%"));

        $totalPengeluaran = (clone $disaring)->sum('jumlah');
        $banyakCatatan    = (clone $disaring)->count();

        $pengeluarans = $disaring
            ->orderByDesc('tanggal')
            ->orderByDesc('id_pengeluaran')
            ->paginate(15)
            ->withQueryString();

        return view('pengeluarans.index', compact(
            'pengeluarans', 'perKategori', 'dari', 'sampai', 'kategori', 'q',
            'totalPengeluaran', 'banyakCatatan'
        ));
    }

    public function create()
    {
        return view('pengeluarans.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['id_user'] = 1;   

        Pengeluaran::create($data);

        return redirect()->route('pengeluarans.index')
            ->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('pengeluarans.edit', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $pengeluaran->update($this->validated($request));

        return redirect()->route('pengeluarans.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return back()->with('success', 'Pengeluaran berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'tanggal'    => ['required', 'date'],
            'kategori'   => ['required', 'in:bahan_baku,operasional,gaji,lainnya'],
            'keterangan' => ['required', 'string', 'max:255'],
            'jumlah'     => ['required', 'numeric', 'min:1', 'max:99999999'],
        ], [
            'tanggal.required'    => 'Tanggal wajib diisi.',
            'kategori.required'   => 'Pilih kategori pengeluaran.',
            'keterangan.required' => 'Keterangan wajib diisi.',
            'jumlah.required'     => 'Jumlah wajib diisi.',
            'jumlah.numeric'      => 'Jumlah harus berupa angka.',
            'jumlah.min'          => 'Jumlah minimal 1.',
        ]);
    }
}
