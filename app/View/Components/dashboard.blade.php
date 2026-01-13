@if(Auth::user()->role === 'admin')
    <a href="{{ route('admin.index') }}" class="btn btn-primary">Kelola Data Mahasiswa</a>
@else
    <a href="{{ route('daftar') }}" class="btn btn-success">Daftar Sekarang</a>
@endif