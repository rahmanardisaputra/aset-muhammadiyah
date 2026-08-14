<?php

namespace App\Http\Controllers;

use App\Models\Aum;
use Illuminate\Http\Request;

class AumController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && !in_array(auth()->user()->role, ['admin_pusat', 'admin_pcm'])) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $query = Aum::with('pcm');
        if (auth()->user()->role === 'admin_pcm') {
            $query->where('pcm_id', auth()->user()->pcm_id);
        }
        $aums = $query->get();
        return view('aums.index', compact('aums'));
    }

    public function create()
    {
        $pcms = \App\Models\Pcm::all();
        return view('aums.create', compact('pcms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_aum' => 'required',
            'pcm_id' => 'required|exists:pcms,id'
        ]);
        Aum::create($request->all());
        return redirect()->route('aums.index')->with('success', 'Data AUM berhasil ditambahkan.');
    }

    public function edit(Aum $aum)
    {
        $pcms = \App\Models\Pcm::all();
        return view('aums.edit', compact('aum', 'pcms'));
    }

    public function update(Request $request, Aum $aum)
    {
        $request->validate([
            'nama_aum' => 'required',
            'pcm_id' => 'required|exists:pcms,id'
        ]);
        $aum->update($request->all());
        return redirect()->route('aums.index')->with('success', 'Data AUM berhasil diupdate.');
    }

    public function destroy(Aum $aum)
    {
        $aum->delete();
        return redirect()->route('aums.index')->with('success', 'Data AUM berhasil dihapus.');
    }
}
