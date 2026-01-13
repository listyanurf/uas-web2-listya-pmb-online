<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dosen;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MahasiswaController extends Controller
{
    // ================= ADMIN =================
    public function index()
    {
        $data = Mahasiswa::with('prodi')->latest()->paginate(10);
        $data = Mahasiswa::with(['prodi','dosen'])->paginate(10);
        return view('admin.index', compact('data'));
    }

    public function verifikasi(Request $request, $id)
    {
        $mhs = Mahasiswa::findOrFail($id);

        $status = $request->status;

        if ($status == 'diverifikasi' && !$mhs->nomor_ujian) {
            $mhs->nomor_ujian = 'PMB-' . date('Y') . '-' . rand(1000,9999);
        }

        if ($status == 'ditolak') {
            $mhs->nomor_ujian = null;
        }

        $mhs->status = $status;
        $mhs->save();

        return back()->with('success', 'Status berhasil diperbarui');
    }

    public function dashboardAdmin()
{
    return view('admin.dashboard', [
        'total' => Mahasiswa::count(),
        'pending' => Mahasiswa::where('status','pending')->count(),
        'diterima' => Mahasiswa::where('status','diverifikasi')->count(),
        'ditolak' => Mahasiswa::where('status','ditolak')->count(),
    ]);
}



    // ================= MAHASISWA =================
    public function create()
    {
        $prodi = Prodi::all();
        $dosen = Dosen::all();
        $existing = Mahasiswa::where('user_id', Auth::id())->first();

        return view('mahasiswa.daftar', compact('prodi','dosen','existing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:mahasiswas,nik',
            'nama' => 'required',
            'prodi_id' => 'required',
            'dosen_id' => 'nullable|exists:dosens,id',
            'foto' => 'required|image|mimes:jpg,png|max:2048',
            'berkas_ijazah' => 'required|mimes:pdf,jpg,png|max:3000'
        ]);

        $fotoPath = $request->file('foto')->store('foto_mhs','public');
        $berkasPath = $request->file('berkas_ijazah')->store('berkas_mhs','public');

        Mahasiswa::create([
            'user_id' => Auth::id(),
            'nik' => $request->nik,
            'nama' => $request->nama,
            'prodi_id' => $request->prodi_id,
            'dosen_id' => $request->dosen_id,
            'foto' => $fotoPath,
            'berkas_ijazah' => $berkasPath,
            'angkatan' => date('Y'),
            'status' => 'pending'
        ]);

        return redirect()->route('mahasiswa.daftar')->with('success','Pendaftaran berhasil');
    }

    public function show($id)
    {
        $mhs = Mahasiswa::with('prodi')->findOrFail($id);

        if ($mhs->user_id != Auth::id()) {
            abort(403);
        }

        return view('mahasiswa.detail', compact('mhs'));
    }

   public function detailAdmin($id)
{
    $mhs = Mahasiswa::with(['prodi','dosen'])->findOrFail($id);
    $dosen = Dosen::all();

    return view('admin.detail', compact('mhs','dosen'));
}

public function edit($id)
{
    $mhs = Mahasiswa::findOrFail($id);

    if ($mhs->user_id != auth()->id()) {
        abort(403);
    }

    $prodi = Prodi::all();
    return view('mahasiswa.edit', compact('mhs','prodi'));
}

public function update(Request $request, $id)
{
    $mhs = Mahasiswa::findOrFail($id);

    if ($mhs->user_id != auth()->id()) {
        abort(403);
    }

    $data = $request->validate([
        'nik' => 'required|unique:mahasiswas,nik,'.$mhs->id,
        'nama' => 'required',
        'prodi_id' => 'required',
        'angkatan' => 'required|numeric',
        'foto' => 'nullable|image|mimes:jpg,png|max:2048',
        'berkas_ijazah' => 'nullable|mimes:pdf,jpg,png|max:3000'
    ]);

    if ($request->hasFile('foto')) {
        if ($mhs->foto) Storage::disk('public')->delete($mhs->foto);
        $data['foto'] = $request->file('foto')->store('foto_mhs','public');
    }

    if ($request->hasFile('berkas_ijazah')) {
        if ($mhs->berkas_ijazah) Storage::disk('public')->delete($mhs->berkas_ijazah);
        $data['berkas_ijazah'] = $request->file('berkas_ijazah')->store('berkas_mhs','public');
    }

    $mhs->update($data);

    return redirect()->route('mahasiswa.daftar')->with('success','Biodata berhasil diperbarui');
}

public function setDosen(Request $request, $id)
{
    $request->validate([
        'dosen_id' => 'required|exists:dosens,id'
    ]);

    $mhs = Mahasiswa::findOrFail($id);
    $mhs->update([
        'dosen_id' => $request->dosen_id
    ]);

    return back()->with('success','Dosen pembimbing berhasil ditentukan');
}


}
