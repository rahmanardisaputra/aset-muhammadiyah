<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pcm;

class AumPcmController extends Controller
{
    public function create()
    {
        if (auth()->user()->role !== 'aum') {
            return redirect()->route('home');
        }
        
        // If already has PCM, they can still change it? The prompt says "saat di cbuatkan belum berada di bawha naungan manapun , saat login , harus milih pcm ,lewat akun nya sendiri". 
        // If they already chose it, they might not need to choose again. We'll let them change it if they somehow access this route, or we can lock it. Let's let them change it.
        $pcms = Pcm::all();
        return view('aum.choose_pcm', compact('pcms'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'aum') {
            return redirect()->route('home');
        }

        $request->validate([
            'pcm_id' => 'required|exists:pcms,id'
        ]);

        $user = auth()->user();
        $user->pcm_id = $request->pcm_id;
        $user->save();

        return redirect()->route('home')->with('success', 'Berhasil memilih naungan PCM.');
    }
}
