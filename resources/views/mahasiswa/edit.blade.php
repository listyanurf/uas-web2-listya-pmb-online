<x-app-layout>
<div class="py-12 max-w-4xl mx-auto">

<div class="bg-white p-6 rounded shadow">

<h2 class="text-xl font-bold mb-4">Edit Biodata</h2>

<form action="{{ route('mahasiswa.update',$mhs->id) }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="space-y-4">

<input name="nik" value="{{ old('nik',$mhs->nik) }}" class="w-full border rounded p-2">
<input name="nama" value="{{ old('nama',$mhs->nama) }}" class="w-full border rounded p-2">

<select name="prodi_id" class="w-full border rounded p-2">
@foreach($prodi as $p)
<option value="{{ $p->id }}" {{ $mhs->prodi_id==$p->id?'selected':'' }}>
{{ $p->nama_prodi }}
</option>
@endforeach
</select>

<input type="number" name="angkatan" value="{{ $mhs->angkatan }}" class="w-full border rounded p-2">

<div>
<p class="text-sm mb-1">Foto Baru (opsional)</p>
<input type="file" name="foto">
</div>

<div>
<p class="text-sm mb-1">Ijazah Baru (opsional)</p>
<input type="file" name="berkas_ijazah">
</div>

<button class="bg-indigo-600 text-white px-6 py-2 rounded">
Update
</button>

</div>
</form>

</div>
</div>
</x-app-layout>
