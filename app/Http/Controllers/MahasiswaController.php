<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    public function index() {
        $items = Mahasiswa::with('dosen')->latest()->paginate(10);
        return view('mahasiswa.index', compact('items'));
    }

    public function create() {
        $dosen = Dosen::orderBy('nama')->get();
        return view('mahasiswa.create', compact('dosen'));
    }

    public function store(Request $r) {
        $data = $r->validate([
            'nama'     => ['required'],
            'npm'      => ['required','unique:mahasiswa,npm'],
            'email'    => ['required','email','unique:mahasiswa,email'],
            'foto'     => ['required','mimes:jpg,jpeg,png','max:1024'], 
            'dosen_id' => ['nullable','exists:dosen,id'],
        ]);

        if ($r->hasFile('foto')) {
        
            $data['foto'] = $r->file('foto')->store('foto_mahasiswa', 'public');
        }

        Mahasiswa::create($data);

        return redirect()
            ->route('mahasiswa.index')
            ->with('ok','Mahasiswa ditambahkan.');
    }


    public function edit(Mahasiswa $mahasiswa) {
        $dosen = Dosen::orderBy('nama')->get();
        return view('mahasiswa.edit', compact('mahasiswa','dosen'));
    }

    public function update(Request $r, Mahasiswa $mahasiswa) {
        $data = $r->validate([
            'nama'     => ['required'],
            'npm'      => ['required','unique:mahasiswa,npm,'.$mahasiswa->id],
            'email'    => ['required','email','unique:mahasiswa,email,'.$mahasiswa->id],
            'foto'     => ['nullable','mimes:jpg,jpeg,png','max:1024'],
            'dosen_id' => ['nullable','exists:dosen,id'],
        ]);

        if ($r->hasFile('foto')) {
            if ($mahasiswa->foto) Storage::disk('public')->delete($mahasiswa->foto);
            $data['foto'] = $r->file('foto')->store('foto_mahasiswa','public');
        }

        $mahasiswa->update($data);
        return redirect()->route('mahasiswa.index')->with('ok','Mahasiswa diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa) {
        if ($mahasiswa->foto) Storage::disk('public')->delete($mahasiswa->foto);
        $mahasiswa->delete();
        return back()->with('ok','Mahasiswa dihapus.');
    }
}
