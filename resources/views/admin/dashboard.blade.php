<x-app-layout>
<x-slot name="header">
    <h2 class="font-bold text-2xl text-gray-800">Dashboard Admin PMB</h2>
</x-slot>

<div class="py-10 bg-gray-100 min-h-screen">
<div class="max-w-7xl mx-auto px-6">

    {{-- GREETING --}}
    <div class="bg-white rounded-2xl shadow p-8 mb-10">
        <h1 class="text-2xl font-bold text-gray-700 mb-1">Selamat Datang, Admin 👋</h1>
        <p class="text-gray-500">Pantau statistik pendaftaran mahasiswa baru.</p>
    </div>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-sm text-gray-500">Total Pendaftar</p>
            <h2 class="text-3xl font-bold text-indigo-600 mt-1">{{ $total }}</h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-sm text-gray-500">Pending</p>
            <h2 class="text-3xl font-bold text-yellow-500 mt-1">{{ $pending }}</h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-sm text-gray-500">Diterima</p>
            <h2 class="text-3xl font-bold text-green-600 mt-1">{{ $diterima }}</h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-sm text-gray-500">Ditolak</p>
            <h2 class="text-3xl font-bold text-red-600 mt-1">{{ $ditolak }}</h2>
        </div>

    </div>

    {{-- MAIN ACTION --}}
    <div class="text-center">
        <a href="{{ route('admin.index') }}"
           class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-3 rounded-lg shadow transition">
            Kelola Data Pendaftar
        </a>
    </div>

</div>
</div>

</x-app-layout>
