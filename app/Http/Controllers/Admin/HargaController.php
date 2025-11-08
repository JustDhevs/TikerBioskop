<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use Illuminate\Http\Request;

class HargaController extends Controller
{
    public function index()
    {
        $harga = Harga::withCount('films')->get();
        return view('admin.harga.index', compact('harga'));
    }

    public function create()
    {
        return view('admin.harga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_type' => 'required|string|max:50',
            'nominal' => 'required|numeric|min:0'
        ]);

        Harga::create($request->all());

        return redirect()->route('admin.harga.index')->with('success', 'Harga berhasil ditambahkan.');
    }

    public function show($id)
    {
        $harga = Harga::with(['films.jadwal'])->withCount('films')->findOrFail($id);
        
        $filmStats = [
            'play_now' => $harga->films->where('status', 'Play Now')->count(),
            'coming_soon' => $harga->films->where('status', 'Coming Soon')->count(),
        ];

        return view('admin.harga.show', compact('harga', 'filmStats'));
    }

    public function edit($id)
    {
        $harga = Harga::withCount('films')->findOrFail($id);
        return view('admin.harga.edit', compact('harga'));
    }

    public function update(Request $request, $id)
    {
        $harga = Harga::findOrFail($id);

        $request->validate([
            'nama_type' => 'required|string|max:50',
            'nominal' => 'required|numeric|min:0'
        ]);

        $harga->update($request->all());

        return redirect()->route('admin.harga.index')->with('success', 'Harga berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $harga = Harga::withCount('films')->findOrFail($id);

        if ($harga->films_count > 0) {
            return redirect()->route('admin.harga.index')
                ->with('error', 'Tidak dapat menghapus harga yang sedang digunakan oleh film.');
        }

        $harga->delete();

        return redirect()->route('admin.harga.index')->with('success', 'Harga berhasil dihapus.');
    }
}