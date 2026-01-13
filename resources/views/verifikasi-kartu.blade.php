<x-app-layout>
    <div class="max-w-xl mx-auto py-10">
        <div class="bg-white p-6 shadow rounded text-center">
            <h2 class="text-xl font-bold mb-4">Verifikasi Kartu Ujian</h2>

            <p><strong>Nama:</strong> {{ $mhs->nama }}</p>
            <p><strong>Prodi:</strong> {{ $mhs->prodi->nama_prodi }}</p>
            <p><strong>Status:</strong> {{ $mhs->status }}</p>

            <span class="mt-4 inline-block px-4 py-2 bg-green-500 text-white rounded">
                VALID
            </span>
        </div>
    </div>
</x-app-layout>
