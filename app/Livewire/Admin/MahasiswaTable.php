<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MahasiswaImport;

class MahasiswaTable extends Component
{
    use WithPagination ;

    public $file;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $sortField = 'nama';
    public $sortDirection = 'asc';

    // ===== MODAL EDIT =====
    public $showModal = false;
    public $editId;

    public $nama, $nik, $angkatan, $prodi_id, $status;

    // reset pagination saat search
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // sorting
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    // buka modal + isi data
    public function openEdit($id)
    {
        $mhs = Mahasiswa::findOrFail($id);

        $this->editId   = $id;
        $this->nama     = $mhs->nama;
        $this->nik      = $mhs->nik;
        $this->angkatan = $mhs->angkatan;
        $this->prodi_id = $mhs->prodi_id;
        $this->status   = $mhs->status;

        $this->showModal = true;
    }

    // update data
    public function update()
    {
        $this->validate([
            'nama' => 'required',
            'nik' => 'required',
            'angkatan' => 'required',
            'prodi_id' => 'required',
            'status' => 'required',
        ]);

        Mahasiswa::where('id', $this->editId)->update([
            'nama' => $this->nama,
            'nik' => $this->nik,
            'angkatan' => $this->angkatan,
            'prodi_id' => $this->prodi_id,
            'status' => $this->status,
        ]);

        $this->reset([
            'showModal','editId','nama','nik','angkatan','prodi_id','status'
        ]);

        session()->flash('success','Data berhasil diupdate');
    }

    public function render()
    {
        $data = Mahasiswa::with('prodi')
            ->where('nama', 'like', '%'.$this->search.'%')
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        $prodi = Prodi::all();

        return view('livewire.admin.mahasiswa-table', compact('data','prodi'));
    }

    public function verifikasi($id, $status)
{
    $mhs = Mahasiswa::findOrFail($id);

    if ($status == 'diverifikasi' && !$mhs->nomor_ujian) {
        $mhs->nomor_ujian = 'PMB-' . date('Y') . '-' . rand(1000,9999);
    }

    if ($status == 'ditolak') {
        $mhs->nomor_ujian = null;
    }

    $mhs->status = $status;
    $mhs->save();

    session()->flash('success','Status berhasil diperbarui');
}



}



