<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProyekController extends Controller
{
    public function index()
    {
        $items = Proyek::with(['mahasiswa', 'dosen'])
            ->latest()
            ->paginate(10);

        return view('proyek.index', compact('items'));
    }

    public function create()
    {
        return view('proyek.create', [
            'mahasiswa' => Mahasiswa::orderBy('nama')->get(),
            'dosen'     => Dosen::orderBy('nama')->get(),
            'statuses'  => ['draft', 'berjalan', 'selesai'],
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'judul'            => ['required', 'string', 'max:255'],
            'deskripsi'        => ['nullable', 'string'],
            'mahasiswa_id'     => ['required', 'exists:mahasiswa,id'],
            'dosen_id'         => ['required', 'exists:dosen,id'],
            'tanggal_mulai'    => ['nullable', 'date'],
            'tanggal_selesai'  => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status'           => ['required', 'in:draft,berjalan,selesai'],
            'dokumen'          => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        if ($r->hasFile('dokumen')) {
            $data['dokumen'] = $r->file('dokumen')->store('dokumen_proyek', 'public');
        }

        Proyek::create($data);

        return redirect()
            ->route('proyek.index')
            ->with('ok', 'Data proyek berhasil disimpan.');
    }

    public function edit(Proyek $proyek)
    {
        return view('proyek.edit', [
            'proyek'    => $proyek,
            'mahasiswa' => Mahasiswa::orderBy('nama')->get(),
            'dosen'     => Dosen::orderBy('nama')->get(),
            'statuses'  => ['draft', 'berjalan', 'selesai'],
        ]);
    }

    public function update(Request $r, Proyek $proyek)
    {
        $data = $r->validate([
            'judul'            => ['required', 'string', 'max:255'],
            'deskripsi'        => ['nullable', 'string'],
            'mahasiswa_id'     => ['required', 'exists:mahasiswa,id'],
            'dosen_id'         => ['required', 'exists:dosen,id'],
            'tanggal_mulai'    => ['nullable', 'date'],
            'tanggal_selesai'  => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status'           => ['required', 'in:draft,berjalan,selesai'],
            'dokumen'          => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        if ($r->hasFile('dokumen')) {
            if ($proyek->dokumen) {
                Storage::disk('public')->delete($proyek->dokumen);
            }

            $data['dokumen'] = $r->file('dokumen')->store('dokumen_proyek', 'public');
        }

        $proyek->update($data);

        return redirect()
            ->route('proyek.index')
            ->with('ok', 'Proyek diperbarui.');
    }

    public function destroy(Proyek $proyek)
    {
        if ($proyek->dokumen) {
            Storage::disk('public')->delete($proyek->dokumen);
        }

        $proyek->delete();

        return back()->with('ok', 'Proyek dihapus.');
    }
}
