<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Detail Pendaftar</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto">

        <div class="bg-white p-6 rounded shadow space-y-4">

            <div class="flex gap-6 items-start">
                <img src="{{ asset('storage/'.$mhs->foto) }}"
                     class="w-40 rounded border">

                <div class="space-y-2">
                    <p><b>Nama:</b> {{ $mhs->nama }}</p>
                    <p><b>NIK:</b> {{ $mhs->nik }}</p>
                    <p><b>Prodi:</b> {{ $mhs->prodi->nama_prodi }}</p>
                    <p><b>Angkatan:</b> {{ $mhs->angkatan }}</p>
                    <p><b>Status:</b> {{ strtoupper($mhs->status) }}</p>

                    @if($mhs->status === 'diverifikasi')
    <div class="mt-3">

        <p class="font-semibold mb-1">Dosen Pembimbing</p>

        @if(!$mhs->dosen_id)
            <form action="{{ route('admin.setDosen',$mhs->id) }}" method="POST" class="flex gap-2 items-center">
                @csrf

                <select name="dosen_id" class="border rounded p-2">
                    <option value="">-- Pilih Dosen --</option>
                    @foreach($dosen as $d)
                        <option value="{{ $d->id }}">{{ $d->nama_dosen }}</option>
                    @endforeach
                </select>

                <button class="bg-indigo-600 text-white px-3 py-2 rounded">
                    Simpan
                </button>
            </form>
        @else
            <p class="text-green-700 font-semibold">
                {{ $mhs->dosen->nama_dosen }}
            </p>
        @endif

    </div>
@endif

                    @if($mhs->nomor_ujian)
                        <p><b>No Ujian:</b> {{ $mhs->nomor_ujian }}</p>
                    @endif
                </div>
            </div>

            <div>
                <p class="font-semibold mb-2">Berkas Ijazah:</p>
                <a target="_blank"
                   class="text-blue-600 underline"
                   href="{{ asset('storage/'.$mhs->berkas_ijazah) }}">
                    Lihat / Download Ijazah
                </a>
            </div>

            <a href="{{ route('kartu.ujian', $mhs->id) }}"
   target="_blank"
   class="inline-block mt-4 bg-emerald-600 text-white px-4 py-2 rounded">
   🖨 Cetak Kartu Ujian
</a>


            <div class="pt-4">
                <a href="{{ route('admin.index') }}"
                   class="bg-gray-600 text-white px-4 py-2 rounded">
                    ← Kembali
                </a>
            </div>

        </div>

    </div>
</x-app-layout>
