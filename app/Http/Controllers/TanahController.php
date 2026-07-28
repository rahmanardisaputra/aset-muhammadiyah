<?php

namespace App\Http\Controllers;

use App\Models\Tanah;
use App\Models\Pcm;
use Illuminate\Http\Request;

class TanahController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;
        if ($role == 'admin_pusat') {
            $tanahs = Tanah::with('pcm')->get();
        } elseif ($role == 'pdm') {
            $tanahs = Tanah::where('is_valid', 1)->with('pcm')->get();
        } elseif ($role == 'aum') {
            $tanahs = Tanah::where('sumber_input', 'AUM')->with('pcm')->get();
        } else {
            $tanahs = Tanah::where('pcm_id', auth()->user()->pcm_id)->with('pcm')->get();
        }
        return view('tanahs.index', compact('tanahs'));
    }

    public function create()
    {
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm'])) abort(403);
        
        $pcms = Pcm::where('id', auth()->user()->pcm_id)->get();
        
        $status_tanahs = \App\Models\StatusTanah::all();
        $jenis_tanahs = \App\Models\JenisTanah::all();
        return view('tanahs.create', compact('pcms', 'status_tanahs', 'jenis_tanahs'));
    }

    public function store(Request $request)
    {
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm'])) abort(403);
        $request->validate([
            'pcm_id' => 'required',
            'lokasi_tanah' => 'required',
            'luas_m2' => 'required|numeric',
            'status_tanah' => 'required',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        
        $data = $request->all();
        $data['pcm_id'] = auth()->user()->pcm_id;
        if (auth()->user()->role == 'aum') {
            $data['sumber_input'] = 'AUM';
            $data['is_valid'] = 0;
        } else {
            $data['sumber_input'] = 'PCM';
            $data['is_valid'] = 1; // PCM input is automatically valid
        }
        
        if ($request->hasFile('berkas_pendukung')) {
            $data['berkas_pendukung'] = $request->file('berkas_pendukung')->store('berkas/tanah', 'public');
        }
        
        Tanah::create($data);
        return redirect()->route('tanahs.index')->with('success', 'Data Tanah berhasil ditambahkan.');
    }

    public function edit(Tanah $tanah)
    {
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm']) || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $tanah->pcm_id)) abort(403);
        
        $pcms = Pcm::where('id', auth()->user()->pcm_id)->get();
        
        $status_tanahs = \App\Models\StatusTanah::all();
        $jenis_tanahs = \App\Models\JenisTanah::all();
        return view('tanahs.edit', compact('tanah', 'pcms', 'status_tanahs', 'jenis_tanahs'));
    }

    public function update(Request $request, Tanah $tanah)
    {
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm']) || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $tanah->pcm_id)) abort(403);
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
        if (in_array(auth()->user()->role, ['admin_pusat', 'pdm']) || (auth()->user()->role == 'admin_pcm' && auth()->user()->pcm_id != $tanah->pcm_id)) abort(403);
        $tanah->delete();
        return redirect()->route('tanahs.index')->with('success', 'Data Tanah berhasil dihapus.');
    }
    
    public function validateData(Tanah $tanah)
    {
        if (auth()->user()->role != 'admin_pusat') abort(403);
        
        $tanah->update(['is_valid' => 1]);
        return redirect()->route('tanahs.index')->with('success', 'Data Tanah berhasil divalidasi.');
    }
}
