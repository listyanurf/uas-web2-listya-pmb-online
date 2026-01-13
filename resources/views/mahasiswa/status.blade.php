@if($mhs->status == 'diverifikasi')
    <a href="{{ route('cetak.kartu') }}" class="bg-green-600 text-white p-2 rounded">Cetak Kartu Ujian</a>
@else
    <p class="text-yellow-600">Berkas sedang dalam proses verifikasi.</p>
@endif