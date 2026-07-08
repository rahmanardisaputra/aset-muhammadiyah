<?php

namespace App\Http\Controllers;

use App\Models\JenisTanah;
use Illuminate\Http\Request;

class JenisTanahController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->role !== 'admin_pusat') {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $jenis_tanahs = JenisTanah::all();
        return view('jenis_tanahs.index', compact('jenis_tanahs'));
    }

    public function create()
    {
        return view('jenis_tanahs.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required']);
        JenisTanah::create($request->all());
        return redirect()->route('jenis_tanahs.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(JenisTanah $jenis_tanah)
    {
        return view('jenis_tanahs.edit', compact('jenis_tanah'));
    }

    public function update(Request $request, JenisTanah $jenis_tanah)
    {
        $request->validate(['nama' => 'required']);
        $jenis_tanah->update($request->all());
        return redirect()->route('jenis_tanahs.index')->with('success', 'Data berhasil diupdate.');
    }

    public function destroy(JenisTanah $jenis_tanah)
    {
        $jenis_tanah->delete();
        return redirect()->route('jenis_tanahs.index')->with('success', 'Data berhasil dihapus.');
    }
}
