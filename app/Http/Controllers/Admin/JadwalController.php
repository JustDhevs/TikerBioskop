<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Kursi;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::with(['film', 'kursi'])->get();
        return view('admin.jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $films = Film::all();
        return view('admin.jadwal.create', compact('films'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'film_id' => 'required|exists:films,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'studio' => 'required|string|max:50'
        ]);

        $jadwal = Jadwal::create($request->all());

        // Generate kursi for this jadwal
        $this->generateKursi($jadwal->id);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jadwal = Jadwal::with(['film', 'kursi', 'pemesanan.user', 'pemesanan.kursi'])->findOrFail($id);
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $films = Film::all();
        return view('admin.jadwal.edit', compact('jadwal', 'films'));
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $request->validate([
            'film_id' => 'required|exists:films,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'studio' => 'required|string|max:50'
        ]);

        $jadwal->update($request->all());

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    private function generateKursi($jadwalId)
    {
        $rows = ['A', 'B', 'C', 'D', 'E'];
        $seatsPerRow = 10;

        foreach ($rows as $row) {
            for ($i = 1; $i <= $seatsPerRow; $i++) {
                Kursi::create([
                    'kode_kursi' => $row . $i,
                    'status' => 'Tersedia',
                    'jadwal_id' => $jadwalId
                ]);
            }
        }
    }
}