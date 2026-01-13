<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Pendaftaran Mahasiswa Baru</h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-xl rounded-xl overflow-hidden">

                {{-- ================= SUDAH DAFTAR ================= --}}
                @if(isset($existing) && $existing)

                    <div class="p-10 text-center space-y-6">

                        <div class="w-24 h-24 mx-auto rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-4xl font-bold">
                            {{ strtoupper(substr($existing->nama,0,1)) }}
                        </div>

                        <h2 class="text-2xl font-bold text-gray-800">
                            Halo, {{ $existing->nama }}
                        </h2>

                        <p class="text-gray-600">Status Pendaftaran Anda</p>

                        <span class="inline-block px-6 py-2 rounded-full text-white font-semibold uppercase
                            {{ $existing->status == 'diverifikasi' ? 'bg-green-500' : ($existing->status == 'ditolak' ? 'bg-red-500' : 'bg-yellow-500') }}">
                            {{ $existing->status }}
                        </span>

                        <div class="flex justify-center gap-4 pt-6">
                            <a href="{{ route('mahasiswa.detail', $existing->id) }}"
                               class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                                Lihat Detail
                            </a>

                            <a href="{{ route('mahasiswa.edit', $existing->id) }}"
                               class="bg-gray-200 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                                Edit Biodata
                            </a>
                        </div>
                    </div>

                {{-- ================= FORM DAFTAR ================= --}}
                @else

                    {{-- STEP INDICATOR --}}
                    <div class="bg-indigo-600 text-white px-10 py-6">
                        <div class="flex justify-between text-sm">

                            <div class="text-center">
                                <div class="w-8 h-8 mx-auto rounded-full bg-white text-indigo-600 flex items-center justify-center font-bold">1</div>
                                <p class="mt-1">Biodata</p>
                            </div>

                            <div class="flex-1 border-t border-indigo-300 mt-4 mx-2"></div>

                            <div class="text-center">
                                <div class="w-8 h-8 mx-auto rounded-full bg-white text-indigo-600 flex items-center justify-center font-bold">2</div>
                                <p class="mt-1">Akademik</p>
                            </div>

                            <div class="flex-1 border-t border-indigo-300 mt-4 mx-2"></div>

                            <div class="text-center">
                                <div class="w-8 h-8 mx-auto rounded-full bg-white text-indigo-600 flex items-center justify-center font-bold">3</div>
                                <p class="mt-1">Upload</p>
                            </div>

                        </div>
                    </div>

                    <form action="{{ route('mahasiswa.daftar.store') }}" method="POST" enctype="multipart/form-data" class="p-10">
                        @csrf

                        {{-- ===== BIODATA ===== --}}
                        <h3 class="text-lg font-bold text-gray-700 mb-4">A. Data Pribadi</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                            <div>
                                <label class="block text-sm font-medium mb-1">NIK</label>
                                <input type="text" name="nik" value="{{ old('nik') }}"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('nik')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" value="{{ old('nama') }}"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                        </div>

                        {{-- ===== AKADEMIK ===== --}}
                        <h3 class="text-lg font-bold text-gray-700 mb-4">B. Data Akademik</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                            <div>
                                <label class="block text-sm font-medium mb-1">Program Studi</label>
                                <select name="prodi_id"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">-- Pilih Prodi --</option>
                                    @foreach($prodi as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>
                                    @endforeach
                                </select>
                                @error('prodi_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Angkatan</label>
                                <input type="number" name="angkatan" value="{{ old('angkatan', date('Y')) }}"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('angkatan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                        </div>

                        {{-- ===== UPLOAD ===== --}}
                        <h3 class="text-lg font-bold text-gray-700 mb-4">C. Upload Dokumen</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

                            <div>
                                <label class="block text-sm font-medium mb-1">Foto Diri</label>
                                <input type="file" name="foto" class="block w-full text-sm text-gray-500">
                                @error('foto')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Berkas Ijazah / SKL</label>
                                <input type="file" name="berkas_ijazah" class="block w-full text-sm text-gray-500">
                                @error('berkas_ijazah')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-3 rounded-lg font-semibold shadow-lg transition">
                                Kirim Pendaftaran
                            </button>
                        </div>

                    </form>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
