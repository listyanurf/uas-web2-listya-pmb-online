<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Detail Pendaftaran Mahasiswa</h2>
    </x-slot>

    <div class="py-12 max-w-5xl mx-auto">

        <div class="bg-white shadow rounded-lg overflow-hidden">

            {{-- HEADER CARD --}}
            <div class="bg-indigo-600 text-white p-6 flex items-center gap-6">
                <img src="{{ $mhs->foto ? asset('storage/'.$mhs->foto) : 'https://via.placeholder.com/120' }}"
                     class="w-28 h-36 object-cover rounded border bg-white">

                <div>
                    <h3 class="text-2xl font-bold">{{ $mhs->nama }}</h3>
                    <p class="text-sm opacity-90">{{ $mhs->prodi->nama_prodi }}</p>

                    <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold
                        {{ $mhs->status == 'diverifikasi' ? 'bg-green-500' : ($mhs->status == 'ditolak' ? 'bg-red-500' : 'bg-yellow-400 text-black') }}">
                        {{ strtoupper($mhs->status) }}
                    </span>
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- DATA PRIBADI --}}
                <div>
                    <h4 class="font-bold text-gray-700 mb-3 border-b pb-1">Data Pribadi</h4>

                    <div class="space-y-2 text-sm">
                        <p><b>Nama Lengkap:</b> {{ $mhs->nama }}</p>
                        <p><b>NIK:</b> {{ $mhs->nik }}</p>
                        <p><b>Angkatan:</b> {{ $mhs->angkatan }}</p>
                    </div>
                </div>

                {{-- DATA AKADEMIK --}}
                <div>
                    <h4 class="font-bold text-gray-700 mb-3 border-b pb-1">Data Akademik</h4>

                    <div class="space-y-2 text-sm">
                        <p><b>Program Studi:</b> {{ $mhs->prodi->nama_prodi }}</p>

                        @if($mhs->nomor_ujian)
                            <p><b>Nomor Ujian:</b> {{ $mhs->nomor_ujian }}</p>
                        @else
                            <p><b>Nomor Ujian:</b> <span class="text-gray-400">Belum tersedia</span></p>
                        @endif
                    </div>
                </div>

                {{-- BERKAS --}}
                <div class="md:col-span-2">
                    <h4 class="font-bold text-gray-700 mb-3 border-b pb-1">Berkas Pendaftaran</h4>

                    <div class="flex items-center gap-4">
                        @if($mhs->berkas_ijazah)
                            <a target="_blank"
                               href="{{ asset('storage/'.$mhs->berkas_ijazah) }}"
                               class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                                Lihat Ijazah / SKL
                            </a>
                        @else
                            <span class="text-gray-400 text-sm">Belum upload ijazah</span>
                        @endif
                    </div>
                </div>

            </div>

            {{-- FOOTER ACTION --}}
            <div class="bg-gray-50 px-6 py-4 flex justify-between items-center">

                <a href="{{ url()->previous() }}"
                   class="text-gray-600 hover:underline text-sm">
                    ← Kembali
                </a>

                @if($mhs->status == 'diverifikasi')
                    <a target="_blank"
                       href="{{ route('mahasiswa.kartu.ujian',$mhs->id) }}"
                       class="bg-purple-600 text-white px-4 py-2 rounded text-sm hover:bg-purple-700">
                        Cetak Kartu Ujian
                    </a>
                @endif

            </div>

        </div>

    </div>
</x-app-layout>
