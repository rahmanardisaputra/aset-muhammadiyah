<?php

namespace App\Http\Controllers;

use App\Models\Tanah;
use App\Models\Pcm;
use Illuminate\Http\Request;

class TanahController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'admin_pusat') {
            $tanahs = Tanah::with('pcm')->get();
        } else {
            $tanahs = Tanah::where('pcm_id', auth()->user()->pcm_id)->with('pcm')->get();
        }
        return view('tanahs.index', compact('tanahs'));
    }

    public function create()
    {
        if (auth()->user()->role == 'admin_pusat') abort(403);
        $pcms = Pcm::where('id', auth()->user()->pcm_id)->get();
        $status_tanahs = \App\Models\StatusTanah::all();
        $jenis_tanahs = \App\Models\JenisTanah::all();
        return view('tanahs.create', compact('pcms', 'status_tanahs', 'jenis_tanahs'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role == 'admin_pusat') abort(403);
        $request->validate([
            'pcm_id' => 'required',
            'lokasi_tanah' => 'required',
            'luas_m2' => 'required|numeric',
            'status_tanah' => 'required',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        
        $data = $request->all();
        $data['pcm_id'] = auth()->user()->pcm_id; // override with user's pcm_id just in case
        
        if ($request->hasFile('berkas_pendukung')) {
            $data['berkas_pendukung'] = $request->file('berkas_pendukung')->store('berkas/tanah', 'public');
        }
        
        Tanah::create($data);
        return redirect()->route('tanahs.index')->with('success', 'Data Tanah berhasil ditambahkan.');
    }

    public function edit(Tanah $tanah)
    {
        if (auth()->user()->role == 'admin_pusat' || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $tanah->pcm_id)) abort(403);
        $pcms = Pcm::where('id', auth()->user()->pcm_id)->get();
        $status_tanahs = \App\Models\StatusTanah::all();
        $jenis_tanahs = \App\Models\JenisTanah::all();
        return view('tanahs.edit', compact('tanah', 'pcms', 'status_tanahs', 'jenis_tanahs'));
    }

    public function update(Request $request, Tanah $tanah)
    {
        if (auth()->user()->role == 'admin_pusat' || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $tanah->pcm_id)) abort(403);
        $request->validate([
            'pcm_id' => 'required',
            'lokasi_tanah' => 'required',
            'luas_m2' => 'required|numeric',
            'status_tanah' => 'required',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        
        $data = $request->all();
        $data['pcm_id'] = auth()->user()->pcm_id;
        
        if ($request->hasFile('berkas_pendukung')) {
            $data['berkas_pendukung'] = $request->file('berkas_pendukung')->store('berkas/tanah', 'public');
        }
        
        $tanah->update($data);
        return redirect()->route('tanahs.index')->with('success', 'Data Tanah berhasil diupdate.');
    }

    public function destroy(Tanah $tanah)
    {
        if (auth()->user()->role == 'admin_pusat' || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $tanah->pcm_id)) abort(403);
        $tanah->delete();
        return redirect()->route('tanahs.index')->with('success', 'Data Tanah berhasil dihapus.');
    }
}
