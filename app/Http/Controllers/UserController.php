<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pcm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin_pusat') abort(403);
        $users = User::with('pcm')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin_pusat') abort(403);
        $pcms = Pcm::all();
        $aums = \App\Models\Aum::all();
        $roles = [
            'admin_pusat' => 'Admin Pusat',
            'admin_pcm' => 'Admin PCM',
            'aum' => 'Amal Usaha Muhammadiyah (AUM)',
            'pdm' => 'PDM'
        ];
        return view('users.create', compact('pcms', 'aums', 'roles'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin_pusat') abort(403);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin_pusat,admin_pcm,aum,pdm',
            'pcm_id' => 'nullable|exists:pcms,id',
            'aum_id' => 'nullable|exists:aums,id'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'pcm_id' => $request->pcm_id,
            'aum_id' => $request->aum_id,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        if (auth()->user()->role !== 'admin_pusat') abort(403);
        $pcms = Pcm::all();
        $aums = \App\Models\Aum::all();
        $roles = [
            'admin_pusat' => 'Admin Pusat',
            'admin_pcm' => 'Admin PCM',
            'aum' => 'Amal Usaha Muhammadiyah (AUM)',
            'pdm' => 'PDM'
        ];
        return view('users.edit', compact('user', 'pcms', 'aums', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'admin_pusat') abort(403);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:admin_pusat,admin_pcm,aum,pdm',
            'pcm_id' => 'nullable|exists:pcms,id',
            'aum_id' => 'nullable|exists:aums,id'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'pcm_id' => $request->pcm_id,
            'aum_id' => $request->aum_id,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'admin_pusat') abort(403);
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
