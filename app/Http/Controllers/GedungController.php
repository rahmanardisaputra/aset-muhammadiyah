<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\Pcm;
use Illuminate\Http\Request;

class GedungController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'admin_pusat') {
            $gedungs = Gedung::with('pcm')->get();
        } else {
            $gedungs = Gedung::where('pcm_id', auth()->user()->pcm_id)->with('pcm')->get();
        }
        return view('gedungs.index', compact('gedungs'));
    }

    public function create()
    {
        if (auth()->user()->role == 'admin_pusat') abort(403);
        $pcms = Pcm::where('id', auth()->user()->pcm_id)->get();
        return view('gedungs.create', compact('pcms'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role == 'admin_pusat') abort(403);
        $request->validate([
            'pcm_id' => 'required',
            'nama_gedung' => 'required',
            'lokasi_gedung' => 'required',
            'luas_m2' => 'required|numeric',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        
        $data = $request->all();
        $data['pcm_id'] = auth()->user()->pcm_id;
        
        if ($request->hasFile('berkas_pendukung')) {
            $data['berkas_pendukung'] = $request->file('berkas_pendukung')->store('berkas/gedung', 'public');
        }
        
        Gedung::create($data);
        return redirect()->route('gedungs.index')->with('success', 'Data Gedung berhasil ditambahkan.');
    }

    public function edit(Gedung $gedung)
    {
        if (auth()->user()->role == 'admin_pusat' || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $gedung->pcm_id)) abort(403);
        $pcms = Pcm::where('id', auth()->user()->pcm_id)->get();
        return view('gedungs.edit', compact('gedung', 'pcms'));
    }

    public function update(Request $request, Gedung $gedung)
    {
        if (auth()->user()->role == 'admin_pusat' || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $gedung->pcm_id)) abort(403);
        $request->validate([
            'pcm_id' => 'required',
            'nama_gedung' => 'required',
            'lokasi_gedung' => 'required',
            'luas_m2' => 'required|numeric',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        
        $data = $request->all();
        $data['pcm_id'] = auth()->user()->pcm_id;
        
        if ($request->hasFile('berkas_pendukung')) {
            $data['berkas_pendukung'] = $request->file('berkas_pendukung')->store('berkas/gedung', 'public');
        }
        
        $gedung->update($data);
        return redirect()->route('gedungs.index')->with('success', 'Data Gedung berhasil diupdate.');
    }

    public function destroy(Gedung $gedung)
    {
        if (auth()->user()->role == 'admin_pusat' || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $gedung->pcm_id)) abort(403);
        $gedung->delete();
        return redirect()->route('gedungs.index')->with('success', 'Data Gedung berhasil dihapus.');
    }
}
