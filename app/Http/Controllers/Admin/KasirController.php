<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KasirController extends Controller
{
    public function index()
    {
        $kasir = User::withCount(['pembayaran as transactions_count'])->where('role', 'kasir')->get();
        return view('admin.kasir.index', compact('kasir'));
    }

    public function create()
    {
        return view('admin.kasir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'role' => 'kasir'
        ]);

        return redirect()->route('admin.kasir.index')->with('success', 'Kasir berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kasir = User::withCount(['pembayaran as transactions_count'])->findOrFail($id);
        
        $totalPendapatan = Pembayaran::where('kasir_id', $id)->sum('jumlah_bayar');
        $offlineTickets = Pemesanan::whereNull('user_id')
            ->whereHas('pembayaran', function($query) use ($id) {
                $query->where('kasir_id', $id);
            })->count();
        
        $recentTransactions = Pembayaran::with(['pemesanan.jadwal.film'])
            ->where('kasir_id', $id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.kasir.show', compact('kasir', 'totalPendapatan', 'offlineTickets', 'recentTransactions'));
    }

    public function edit($id)
    {
        $kasir = User::withCount(['pembayaran as transactions_count'])->findOrFail($id);
        return view('admin.kasir.edit', compact('kasir'));
    }

    public function update(Request $request, $id)
    {
        $kasir = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $kasir->id,
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'password' => 'nullable|min:8|confirmed'
        ]);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $kasir->update($data);

        return redirect()->route('admin.kasir.index')->with('success', 'Kasir berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kasir = User::findOrFail($id);
        
        // Cek apakah kasir memiliki transaksi
        $hasTransactions = Pembayaran::where('kasir_id', $id)->exists();
        
        if ($hasTransactions) {
            return redirect()->route('admin.kasir.index')
                ->with('error', 'Tidak dapat menghapus kasir yang memiliki riwayat transaksi.');
        }

        $kasir->delete();

        return redirect()->route('admin.kasir.index')->with('success', 'Kasir berhasil dihapus.');
    }
}