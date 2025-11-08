<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Harga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::with('harga')->get();
        return view('admin.film.index', compact('films'));
    }

    public function create()
    {
        $harga = Harga::all();
        return view('admin.film.create', compact('harga'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'sinopsis' => 'required|string',
            'genre' => 'required|string',
            'durasi' => 'required|integer',
            'status' => 'required|in:Play Now,Coming Soon,History',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'harga_id' => 'required|exists:harga,id'
        ]);

        $data = $request->except('poster');

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster'] = $path;
        }

        Film::create($data);

        return redirect()->route('admin.film.index')->with('success', 'Film berhasil ditambahkan.');
    }

    public function show($id)
    {
        $film = Film::with(['harga', 'jadwal.kursi'])->findOrFail($id);
        return view('admin.film.show', compact('film'));
    }

    public function edit($id)
    {
        $film = Film::findOrFail($id);
        $harga = Harga::all();
        return view('admin.film.edit', compact('film', 'harga'));
    }

    public function update(Request $request, $id)
    {
        $film = Film::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'sinopsis' => 'required|string',
            'genre' => 'required|string',
            'durasi' => 'required|integer',
            'status' => 'required|in:Play Now,Coming Soon,History',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'harga_id' => 'required|exists:harga,id'
        ]);

        $data = $request->except('poster');

        if ($request->hasFile('poster')) {
            // Delete old poster
            if ($film->poster) {
                Storage::disk('public')->delete($film->poster);
            }
            
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster'] = $path;
        }

        $film->update($data);

        return redirect()->route('admin.film.index')->with('success', 'Film berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        
        if ($film->poster) {
            Storage::disk('public')->delete($film->poster);
        }
        
        $film->delete();

        return redirect()->route('admin.film.index')->with('success', 'Film berhasil dihapus.');
    }
}