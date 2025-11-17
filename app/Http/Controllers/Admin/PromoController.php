<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->get();
        return view('admin.promo.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_promo' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:percent,fixed',
            'nilai' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
            'berlaku_dari' => 'required|date',
            'berlaku_sampai' => 'required|date|after_or_equal:berlaku_dari',
        ]);

        $data = $request->all();

        if($request->hasFile('gambar')){
            $data['gambar'] = $request->file('gambar')->store('promos', 'public');
        }

        Promo::create($data);

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function show($id)
    {
        $promo = Promo::findOrFail($id);
        return view('admin.promo.show', compact('promo'));
    }

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('admin.promo.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);

        $request->validate([
            'nama_promo' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:percent,fixed',
            'nilai' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
            'berlaku_dari' => 'required|date',
            'berlaku_sampai' => 'required|date|after_or_equal:berlaku_dari',
        ]);

        $data = $request->all();

        if($request->hasFile('gambar')){
            // Hapus gambar lama jika ada
            if($promo->gambar && Storage::disk('public')->exists($promo->gambar)){
                Storage::disk('public')->delete($promo->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('promos', 'public');
        }

        $promo->update($data);

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);

        // Hapus gambar jika ada
        if($promo->gambar && Storage::disk('public')->exists($promo->gambar)){
            Storage::disk('public')->delete($promo->gambar);
        }

        $promo->delete();

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil dihapus.');
    }
}
