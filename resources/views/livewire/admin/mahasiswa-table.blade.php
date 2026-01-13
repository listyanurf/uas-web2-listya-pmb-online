<div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="mb-3 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- EXPORT --}}
<div class="flex flex-wrap gap-3 mb-4">

    {{-- EXPORT --}}
    <a href="{{ route('admin.mahasiswa.export') }}"
       class="bg-indigo-600 text-white px-3 py-1 rounded text-sm">
        Export Excel
    </a>

</div>

    {{-- SEARCH --}}
    <div class="mb-4">
        <input type="text"
               wire:model.live="search"
               placeholder="Cari nama mahasiswa..."
               class="w-full md:w-1/3 px-4 py-2 border rounded-lg shadow-sm">
    </div>

    {{-- TABLE --}}
    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 cursor-pointer" wire:click="sortBy('nama')">
                        Nama
                    </th>
                    <th class="p-3">Prodi</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

<tbody>
@foreach($data as $mhs)
<tr class="border-t hover:bg-gray-50">

    {{-- NAMA --}}
    <td class="p-3 font-medium text-gray-800">
        {{ $mhs->nama }}
    </td>

    {{-- PRODI --}}
    <td class="p-3 text-gray-700">
        {{ $mhs->prodi->nama_prodi }}
    </td>

    {{-- STATUS --}}
    <td class="p-3">
        <span class="px-3 py-1 text-xs rounded-full font-semibold text-white
            @if($mhs->status=='diverifikasi') bg-green-600
            @elseif($mhs->status=='ditolak') bg-red-600
            @else bg-yellow-500 @endif">
            {{ strtoupper($mhs->status) }}
        </span>
    </td>

    {{-- AKSI --}}
    <td class="p-3 text-center">
        <div class="flex flex-wrap justify-center gap-2">

            {{-- TERIMA --}}
            <button
                wire:click="verifikasi({{ $mhs->id }}, 'diverifikasi')"
                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs">
                Terima
            </button>

            {{-- TOLAK --}}
            <button
                wire:click="verifikasi({{ $mhs->id }}, 'ditolak')"
                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                Tolak
            </button>

            {{-- EDIT --}}
            <button
                wire:click="openEdit({{ $mhs->id }})"
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">
                Edit
            </button>

            {{-- DETAIL --}}
            <a href="{{ route('admin.detail',$mhs->id) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs">
               Detail
            </a>

        </div>
    </td>

</tr>
@endforeach
</tbody>

        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $data->links() }}
    </div>

    {{-- MODAL EDIT --}}
    @if($showModal)
    <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-lg rounded-lg shadow-lg p-6">

            <h3 class="text-lg font-bold mb-4">Edit Data Mahasiswa</h3>

            <div class="space-y-3">

                <div>
                    <label class="text-sm">Nama</label>
                    <input wire:model="nama" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="text-sm">NIK</label>
                    <input wire:model="nik" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="text-sm">Prodi</label>
                    <select wire:model="prodi_id" class="w-full border rounded px-3 py-2">
                        <option value="">-- pilih --</option>
                        @foreach($prodi as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm">Angkatan</label>
                    <input wire:model="angkatan" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="text-sm">Status</label>
                    <select wire:model="status" class="w-full border rounded px-3 py-2">
                        <option value="pending">Pending</option>
                        <option value="diverifikasi">Diverifikasi</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>

            </div>

            <div class="flex justify-end mt-5 space-x-2">
                <button
                    wire:click="$set('showModal', false)"
                    class="px-4 py-2 bg-gray-400 text-white rounded">
                    Batal
                </button>

                <button
                    wire:click="update"
                    class="px-4 py-2 bg-indigo-600 text-white rounded">
                    Simpan
                </button>
            </div>

        </div>
    </div>
    @endif

</div>
