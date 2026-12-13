<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\ResepMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BahanController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $bahans = Bahan::query()
            ->withCount('resep')
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', "%{$q}%"))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('bahans.index', compact('bahans', 'q'));
    }

    public function store(Request $request)
    {
        Bahan::create($this->validated($request));

        return redirect()->route('bahans.index')->with('success', 'Bahan baku ditambahkan.');
    }

    public function edit(Bahan $bahan)
    {
        // Menu yang memakai bahan ini (harganya ikut berubah kalau harga bahan diubah)
        $menuDipakai = ResepMenu::query()
            ->where('id_bahan', $bahan->id_bahan)
            ->with('menu')
            ->get()
            ->map(fn ($r) => $r->menu?->nama_menu)
            ->filter()
            ->values();

        return view('bahans.edit', compact('bahan', 'menuDipakai'));
    }

    public function update(Request $request, Bahan $bahan)
    {
        $bahan->update($this->validated($request, $bahan));

        return redirect()->route('bahans.index')->with('success', 'Bahan baku diperbarui.');
    }

    public function destroy(Bahan $bahan)
    {
        $dipakai = $bahan->resep()->count();

        if ($dipakai > 0) {
            return back()->with('error',
                "Bahan \"{$bahan->nama}\" masih dipakai di {$dipakai} resep. Hapus dulu dari resepnya.");
        }

        $bahan->delete();

        return back()->with('success', 'Bahan baku dihapus.');
    }

    private function validated(Request $request, ?Bahan $bahan = null): array
    {
        return $request->validate([
            'nama' => [
                'required', 'string', 'max:100',
                $bahan
                    ? Rule::unique('bahans', 'nama')->ignore($bahan->getKey(), $bahan->getKeyName())
                    : Rule::unique('bahans', 'nama'),
            ],
            'satuan'       => ['required', 'string', 'max:30'],
            'harga_satuan' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ], [
            'nama.required'         => 'Nama bahan wajib diisi.',
            'nama.unique'           => 'Bahan dengan nama ini sudah ada.',
            'satuan.required'       => 'Satuan wajib diisi (misalnya kg, liter, butir).',
            'harga_satuan.required' => 'Harga per satuan wajib diisi.',
            'harga_satuan.numeric'  => 'Harga harus berupa angka.',
        ]);
    }
}
