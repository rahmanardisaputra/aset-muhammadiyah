<?php

namespace App\Http\Controllers;

use App\Models\Pcm;
use App\Models\Tanah;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role == 'admin_pusat') {
            $pcms = Pcm::with(['tanahs', 'gedungs'])->get();
            $totalLuasKeseluruhan = Tanah::sum('luas_m2');
            $totalLuasGedungKeseluruhan = \App\Models\Gedung::sum('luas_m2');
        } else {
            $pcms = Pcm::where('id', $user->pcm_id)->with(['tanahs', 'gedungs'])->get();
            $totalLuasKeseluruhan = Tanah::where('pcm_id', $user->pcm_id)->sum('luas_m2');
            $totalLuasGedungKeseluruhan = \App\Models\Gedung::where('pcm_id', $user->pcm_id)->sum('luas_m2');
        }

        return view('laporan.index', compact('pcms', 'totalLuasKeseluruhan', 'totalLuasGedungKeseluruhan'));
    }
}
