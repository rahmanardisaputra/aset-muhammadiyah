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
        
        $tanahQuery = function($query) use ($user) {
            if ($user->role == 'pdm') $query->where('is_valid', 1);
            if ($user->role == 'aum') $query->where('sumber_input', 'AUM');
        };
        $gedungQuery = function($query) use ($user) {
            if ($user->role == 'pdm') $query->where('is_valid', 1);
            if ($user->role == 'aum') $query->where('sumber_input', 'AUM');
        };

        if ($user->role == 'admin_pusat' || $user->role == 'pdm') {
            $pcms = Pcm::with(['tanahs' => $tanahQuery, 'gedungs' => $gedungQuery])->get();
            
            $tQuery = Tanah::query();
            $gQuery = \App\Models\Gedung::query();
            
            if ($user->role == 'pdm') {
                $tQuery->where('is_valid', 1);
                $gQuery->where('is_valid', 1);
            }
            
            $totalLuasKeseluruhan = $tQuery->sum('luas_m2');
            $totalLuasGedungKeseluruhan = $gQuery->sum('luas_m2');
        } elseif ($user->role == 'aum') {
            $pcms = Pcm::whereHas('tanahs', $tanahQuery)->orWhereHas('gedungs', $gedungQuery)
                       ->with(['tanahs' => $tanahQuery, 'gedungs' => $gedungQuery])->get();
            
            $totalLuasKeseluruhan = Tanah::where('sumber_input', 'AUM')->sum('luas_m2');
            $totalLuasGedungKeseluruhan = \App\Models\Gedung::where('sumber_input', 'AUM')->sum('luas_m2');
        } else {
            $pcms = Pcm::where('id', $user->pcm_id)->with(['tanahs' => $tanahQuery, 'gedungs' => $gedungQuery])->get();
            $totalLuasKeseluruhan = Tanah::where('pcm_id', $user->pcm_id)->sum('luas_m2');
            $totalLuasGedungKeseluruhan = \App\Models\Gedung::where('pcm_id', $user->pcm_id)->sum('luas_m2');
        }

        return view('laporan.index', compact('pcms', 'totalLuasKeseluruhan', 'totalLuasGedungKeseluruhan'));
    }
}
