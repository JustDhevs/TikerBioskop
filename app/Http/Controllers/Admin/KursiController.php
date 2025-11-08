<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kursi;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class KursiController extends Controller
{
    public function index(Request $request)
    {
        $query = Kursi::with(['jadwal.film']);
        
        // Filter by jadwal
        if ($request->has('jadwal_id') && $request->jadwal_id != '') {
            $query->where('jadwal_id', $request->jadwal_id);
        }
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $kursi = $query->orderBy('kode_kursi')->get();
        $jadwals = Jadwal::with('film')->get();
        
        return view('admin.kursi.index', compact('kursi', 'jadwals'));
    }

    public function create()
    {
        $jadwals = Jadwal::with('film')->get();
        return view('admin.kursi.create', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kursi' => 'required|string|max:10',
            'jadwal_id' => 'required|exists:jadwal,id',
            'status' => 'required|in:Tersedia,Dipesan'
        ]);

        // Check if kursi already exists for this jadwal
        $existingKursi = Kursi::where('jadwal_id', $request->jadwal_id)
                            ->where('kode_kursi', $request->kode_kursi)
                            ->exists();
        
        if ($existingKursi) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kursi dengan kode ' . $request->kode_kursi . ' sudah ada untuk jadwal ini.');
        }

        Kursi::create($request->all());

        return redirect()->route('admin.kursi.index')->with('success', 'Kursi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kursi = Kursi::with(['jadwal.film', 'pemesananKursi'])->findOrFail($id);
        $jadwals = Jadwal::with('film')->get();
        return view('admin.kursi.edit', compact('kursi', 'jadwals'));
    }

    public function update(Request $request, $id)
    {
        $kursi = Kursi::findOrFail($id);

        $request->validate([
            'kode_kursi' => 'required|string|max:10',
            'jadwal_id' => 'required|exists:jadwal,id',
            'status' => 'required|in:Tersedia,Dipesan'
        ]);

        // Check if kursi already exists for this jadwal (excluding current kursi)
        $existingKursi = Kursi::where('jadwal_id', $request->jadwal_id)
                            ->where('kode_kursi', $request->kode_kursi)
                            ->where('id', '!=', $id)
                            ->exists();
        
        if ($existingKursi) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kursi dengan kode ' . $request->kode_kursi . ' sudah ada untuk jadwal ini.');
        }

        $kursi->update($request->all());

        return redirect()->route('admin.kursi.index')->with('success', 'Kursi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kursi = Kursi::withCount('pemesananKursi')->findOrFail($id);

        if ($kursi->pemesanan_kursi_count > 0) {
            return redirect()->route('admin.kursi.index')
                ->with('error', 'Tidak dapat menghapus kursi yang sudah dipesan.');
        }

        $kursi->delete();

        return redirect()->route('admin.kursi.index')->with('success', 'Kursi berhasil dihapus.');
    }
}