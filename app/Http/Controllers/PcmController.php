<?php

namespace App\Http\Controllers;

use App\Models\Pcm;
use Illuminate\Http\Request;

class PcmController extends Controller
{
    public function __construct()
    {
        // Require user to be authenticated first (handled by route middleware), 
        // but we add a closure middleware to check the role.
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->role !== 'admin_pusat') {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $pcms = Pcm::all();
        return view('pcms.index', compact('pcms'));
    }

    public function create()
    {
        return view('pcms.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_pcm' => 'required']);
        Pcm::create($request->all());
        return redirect()->route('pcms.index')->with('success', 'Data PCM berhasil ditambahkan.');
    }

    public function edit(Pcm $pcm)
    {
        return view('pcms.edit', compact('pcm'));
    }

    public function update(Request $request, Pcm $pcm)
    {
        $request->validate(['nama_pcm' => 'required']);
        $pcm->update($request->all());
        return redirect()->route('pcms.index')->with('success', 'Data PCM berhasil diupdate.');
    }

    public function destroy(Pcm $pcm)
    {
        $pcm->delete();
        return redirect()->route('pcms.index')->with('success', 'Data PCM berhasil dihapus.');
    }
}
