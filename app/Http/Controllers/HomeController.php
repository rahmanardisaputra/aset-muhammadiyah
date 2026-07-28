<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pcm;
use App\Models\Tanah;
use App\Models\Gedung;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->role == 'admin_pusat') {
            $totalPcm = Pcm::count();
            $totalTanah = Tanah::count();
            $totalGedung = Gedung::count();
            
            $luasTanah = Tanah::sum('luas_m2');
            $luasGedung = Gedung::sum('luas_m2');
    
            $recentTanah = Tanah::with('pcm')->latest()->take(5)->get();
            $recentGedung = Gedung::with('pcm')->latest()->take(5)->get();
        } elseif ($user->role == 'pdm') {
            $totalPcm = Pcm::count();
            $totalTanah = Tanah::where('is_valid', 1)->count();
            $totalGedung = Gedung::where('is_valid', 1)->count();
            
            $luasTanah = Tanah::where('is_valid', 1)->sum('luas_m2');
            $luasGedung = Gedung::where('is_valid', 1)->sum('luas_m2');
    
            $recentTanah = Tanah::where('is_valid', 1)->with('pcm')->latest()->take(5)->get();
            $recentGedung = Gedung::where('is_valid', 1)->with('pcm')->latest()->take(5)->get();
        } elseif ($user->role == 'aum') {
            $totalPcm = Pcm::count();
            $totalTanah = Tanah::where('sumber_input', 'AUM')->count();
            $totalGedung = Gedung::where('sumber_input', 'AUM')->count();
            
            $luasTanah = Tanah::where('sumber_input', 'AUM')->sum('luas_m2');
            $luasGedung = Gedung::where('sumber_input', 'AUM')->sum('luas_m2');
    
            $recentTanah = Tanah::where('sumber_input', 'AUM')->with('pcm')->latest()->take(5)->get();
            $recentGedung = Gedung::where('sumber_input', 'AUM')->with('pcm')->latest()->take(5)->get();
        } else {
            $totalPcm = 1; // they only have 1 PCM (theirs)
            $totalTanah = Tanah::where('pcm_id', $user->pcm_id)->count();
            $totalGedung = Gedung::where('pcm_id', $user->pcm_id)->count();
            
            $luasTanah = Tanah::where('pcm_id', $user->pcm_id)->sum('luas_m2');
            $luasGedung = Gedung::where('pcm_id', $user->pcm_id)->sum('luas_m2');
    
            $recentTanah = Tanah::where('pcm_id', $user->pcm_id)->with('pcm')->latest()->take(5)->get();
            $recentGedung = Gedung::where('pcm_id', $user->pcm_id)->with('pcm')->latest()->take(5)->get();
        }

        return view('home', compact(
            'totalPcm', 'totalTanah', 'totalGedung', 
            'luasTanah', 'luasGedung', 'recentTanah', 'recentGedung'
        ));
    }
}
