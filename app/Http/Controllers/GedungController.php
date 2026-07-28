<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\Pcm;
use Illuminate\Http\Request;

class GedungController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;
        if ($role == 'admin_pusat') {
            $gedungs = Gedung::with('pcm')->get();
        } elseif ($role == 'pdm') {
            $gedungs = Gedung::where('is_valid', 1)->with('pcm')->get();
        } elseif ($role == 'aum') {
            $gedungs = Gedung::where('sumber_input', 'AUM')->with('pcm')->get();
        } else {
            $gedungs = Gedung::where('pcm_id', auth()->user()->pcm_id)->with('pcm')->get();
        }
        return view('gedungs.index', compact('gedungs'));
    }

    public function create()
    {
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm'])) abort(403);
        
        $pcms = Pcm::where('id', auth()->user()->pcm_id)->get();
        return view('gedungs.create', compact('pcms'));
    }

    public function store(Request $request)
    {
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm'])) abort(403);
        $request->validate([
            'pcm_id' => 'required',
            'nama_gedung' => 'required',
            'lokasi_gedung' => 'required',
            'luas_m2' => 'required|numeric',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        
        $data = $request->all();
        $data['pcm_id'] = auth()->user()->pcm_id;
        if (auth()->user()->role == 'aum') {
            $data['sumber_input'] = 'AUM';
            $data['is_valid'] = 0;
        } else {
            $data['sumber_input'] = 'PCM';
            $data['is_valid'] = 1;
        }
        
        if ($request->hasFile('berkas_pendukung')) {
            $data['berkas_pendukung'] = $request->file('berkas_pendukung')->store('berkas/gedung', 'public');
        }
        
        Gedung::create($data);
        return redirect()->route('gedungs.index')->with('success', 'Data Gedung berhasil ditambahkan.');
    }

    public function edit(Gedung $gedung)
    {
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm']) || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $gedung->pcm_id)) abort(403);
        
        $pcms = Pcm::where('id', auth()->user()->pcm_id)->get();
        return view('gedungs.edit', compact('gedung', 'pcms'));
    }

    public function update(Request $request, Gedung $gedung)
    {
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm']) || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $gedung->pcm_id)) abort(403);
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
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm']) || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $gedung->pcm_id)) abort(403);
        $gedung->delete();
        return redirect()->route('gedungs.index')->with('success', 'Data Gedung berhasil dihapus.');
    }

    public function validateData(Gedung $gedung)
    {
        if (auth()->user()->role != 'admin_pusat') abort(403);
        
        $gedung->update(['is_valid' => 1]);
        return redirect()->route('gedungs.index')->with('success', 'Data Gedung berhasil divalidasi.');
    }
}
