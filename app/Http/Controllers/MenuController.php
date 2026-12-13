<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Services\AuditLogger;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $status = (string) $request->query('status', '');

        $menus = Menu::query()
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q): void {
                $sub->where('nama_menu', 'like', "%{$q}%")
                    ->orWhere('kode_menu', 'like', "%{$q}%");
            }))
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($status === 'aktif', fn ($query) => $query->where('status_aktif', true))
            ->when($status === 'nonaktif', fn ($query) => $query->where('status_aktif', false))
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->paginate(10)
            ->withQueryString();

        $kategoriList = $this->kategoriList();

        return view('menus.index', compact('menus', 'q', 'kategori', 'status', 'kategoriList'));
    }

    public function create()
    {
        return view('menus.create', ['kategoriList' => $this->kategoriList()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        $baru = Menu::create($data);

        AuditLogger::catat(
            'menu.dibuat',
            'menu',
            $baru->id_menu,
            $baru->kode_menu,
            "Menambah menu {$baru->nama_menu} (Rp ".number_format((float) $baru->harga, 0, ',', '.').')'
        );

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('menus.edit', [
            'menu' => $menu,
            'kategoriList' => $this->kategoriList(),
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            // Foto baru menggantikan foto lama
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        } elseif ($request->boolean('hapus_gambar') && $menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
            $data['gambar'] = null;
        }

        $menu->update($data);

        AuditLogger::catat(
            'menu.diubah',
            'menu',
            $menu->id_menu,
            $menu->kode_menu,
            "Memperbarui menu {$menu->nama_menu}"
        );

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $gambar = $menu->gambar;
        $idMenu = $menu->id_menu;
        $kodeMenu = $menu->kode_menu;
        $namaMenu = $menu->nama_menu;

        try {
            $menu->delete();
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key (menu sudah pernah dipesan)
            if ((string) $e->getCode() === '23000') {
                return back()->with('error',
                    'Menu ini sudah pernah dipesan sehingga tidak bisa dihapus. '
                    .'Nonaktifkan saja agar tidak tampil di katalog.');
            }
            throw $e;
        }

        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        AuditLogger::catat('menu.dihapus', 'menu', $idMenu, $kodeMenu, "Menghapus menu {$namaMenu}");

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     */
    public function show($id): View
    {
        
        $menu = Menu::findOrFail($id);

        
        return view('menus.show', compact('menu'));
    }

    // Tampilkan / sembunyikan menu di katalog
    public function toggle(Menu $menu)
    {
        $menu->update(['status_aktif' => ! $menu->status_aktif]);

        AuditLogger::catat(
            'menu.toggle',
            'menu',
            $menu->id_menu,
            $menu->kode_menu,
            ($menu->status_aktif ? 'Menampilkan' : 'Menyembunyikan')." menu {$menu->nama_menu} di katalog"
        );

        return back()->with('success',
            $menu->status_aktif ? 'Menu ditampilkan di katalog.' : 'Menu disembunyikan dari katalog.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'kode_menu' => ['required', 'string', 'max:100'],
            'nama_menu' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'harga' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'kategori' => ['required', 'string', 'max:50'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kode_menu.required' => 'Kode menu wajib diisi.',
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'kategori.required' => 'Kategori wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data = collect($validated)->except('gambar')->all();
        $data['status_aktif'] = $request->boolean('status_aktif');

        return $data;
    }

    private function kategoriList()
    {
        return Menu::whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');
    }
}
