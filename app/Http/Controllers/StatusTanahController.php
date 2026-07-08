<?php

namespace App\Http\Controllers;

use App\Models\StatusTanah;
use Illuminate\Http\Request;

class StatusTanahController extends Controller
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
        $statuses = StatusTanah::all();
        return view('status_tanahs.index', compact('statuses'));
    }

    public function create()
    {
        return view('status_tanahs.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required']);
        StatusTanah::create($request->all());
        return redirect()->route('status_tanahs.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(StatusTanah $status_tanah)
    {
        return view('status_tanahs.edit', compact('status_tanah'));
    }

    public function update(Request $request, StatusTanah $status_tanah)
    {
        $request->validate(['nama' => 'required']);
        $status_tanah->update($request->all());
        return redirect()->route('status_tanahs.index')->with('success', 'Data berhasil diupdate.');
    }

    public function destroy(StatusTanah $status_tanah)
    {
        $status_tanah->delete();
        return redirect()->route('status_tanahs.index')->with('success', 'Data berhasil dihapus.');
    }
}
