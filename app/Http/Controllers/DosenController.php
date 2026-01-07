<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index() {
        $items = Dosen::latest()->paginate(10);
        return view('dosen.index', compact('items'));
    }

    public function create() { return view('dosen.create'); }

    public function store(Request $r) {
        $data = $r->validate([
            'nama'            => ['required'],
            'nip'             => ['required','unique:dosen,nip'],
            'email'           => ['required','email','unique:dosen,email'],
            'bidang_keahlian' => ['required'],
        ]);
        Dosen::create($data);
        return redirect()->route('dosen.index')->with('ok','Dosen ditambahkan.');
    }

    public function edit(Dosen $dosen) { return view('dosen.edit', compact('dosen')); }

    public function update(Request $r, Dosen $dosen) {
        $data = $r->validate([
            'nama'            => ['required'],
            'nip'             => ['required','unique:dosen,nip,'.$dosen->id],
            'email'           => ['required','email','unique:dosen,email,'.$dosen->id],
            'bidang_keahlian' => ['required'],
        ]);
        $dosen->update($data);
        return redirect()->route('dosen.index')->with('ok','Dosen diperbarui.');
    }

    public function destroy(Dosen $dosen) {
        $dosen->delete();
        return back()->with('ok','Dosen dihapus.');
    }
}
