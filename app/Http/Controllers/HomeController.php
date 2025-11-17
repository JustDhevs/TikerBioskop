<?php

namespace App\Http\Controllers;
use App\Models\Promo;
use App\Models\Film;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $promos = Promo::where('status', true)
        ->whereDate('berlaku_dari', '<=', now())
        ->whereDate('berlaku_sampai', '>=', now())
        ->get();

        $playNow = Film::playNow()->get();
        $comingSoon = Film::comingSoon()->get();
        
        return view('home', compact('playNow', 'comingSoon', 'promos'));
    }

    public function showFilm($id)
    {
        $film = Film::with(['jadwal', 'harga'])->findOrFail($id); // HAPUS .studio
        return view('film.detail', compact('film'));
    }

    public function filmByStatus($status)
    {
        $status = str_replace('-', ' ', $status);
        
        $films = Film::with(['harga', 'jadwal'])
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->get();

        $title = ucfirst(str_replace('-', ' ', $status));
        
        return view('film.status', compact('films', 'title'));
    }
}