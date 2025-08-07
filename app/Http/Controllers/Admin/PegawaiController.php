<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'pegawai')->get();
        return view('admin.pegawai.index', compact('users'));
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|unique:users,email',
        'password'      => 'required|min:6',
        'tempat_lahir'  => 'nullable|string|max:255',
        'tanggal_lahir' => 'nullable|date',
        'no_hp'         => 'nullable|string|max:20',
        'alamat'        => 'nullable|string|max:255',
    ]);

    User::create([
        'name'          => $request->name,
        'email'         => $request->email,
        'password'      => Hash::make($request->password),
        'role'          => 'pegawai',
        'tempat_lahir'  => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'no_hp'         => $request->no_hp,
        'alamat'        => $request->alamat,
    ]);

    return redirect()->route('admin.pegawai.index')->with('success', 'Pegawai berhasil ditambahkan.');
}


    public function edit(User $pegawai)
    {
        return view('admin.pegawai.edit', ['user' => $pegawai]);
    }

    public function update(Request $request, User $pegawai)
{
    $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|unique:users,email,' . $pegawai->id,
        'tempat_lahir'  => 'nullable|string|max:255',
        'tanggal_lahir' => 'nullable|date',
        'no_hp'         => 'nullable|string|max:20',
        'alamat'        => 'nullable|string|max:255',
    ]);

    $pegawai->name = $request->name;
    $pegawai->email = $request->email;
    $pegawai->tempat_lahir = $request->tempat_lahir;
    $pegawai->tanggal_lahir = $request->tanggal_lahir;
    $pegawai->no_hp = $request->no_hp;
    $pegawai->alamat = $request->alamat;

    if ($request->filled('password')) {
        $pegawai->password = Hash::make($request->password);
    }

    $pegawai->save();

    return redirect()->route('admin.pegawai.index')->with('success', 'Pegawai berhasil diperbarui.');
}


    public function destroy(User $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('admin.pegawai.index')->with('success', 'Pegawai berhasil dihapus.');
    }
}

