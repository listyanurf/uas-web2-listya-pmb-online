<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PMB Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-700 to-indigo-900 min-h-screen text-white">

    {{-- NAVBAR --}}
    <nav class="flex justify-between items-center px-10 py-6">
        <h1 class="text-2xl font-bold tracking-wide">PMB ONLINE</h1>
        <div class="space-x-4">
            <a href="{{ route('login') }}"
               class="px-4 py-2 border border-white rounded hover:bg-white hover:text-blue-800 transition">
                Login
            </a>
            <a href="{{ route('register') }}"
               class="px-4 py-2 bg-yellow-400 text-gray-900 rounded hover:bg-yellow-300 transition font-semibold">
                Daftar
            </a>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <section class="flex flex-col items-center text-center mt-24 px-6">
        <h2 class="text-4xl md:text-5xl font-extrabold leading-tight">
            Penerimaan Mahasiswa Baru <br>
            <span class="text-yellow-400">Tahun Akademik 2026/2027</span>
        </h2>

        <p class="mt-6 max-w-xl text-lg text-gray-200">
            Daftarkan diri Anda sekarang dan wujudkan masa depan bersama
            Universitas Ma'soem melalui sistem PMB Online.
        </p>

        <div class="mt-10 space-x-4">
            <a href="{{ route('register') }}"
               class="px-8 py-3 bg-yellow-400 text-gray-900 rounded-lg font-bold hover:bg-yellow-300 transition">
                Daftar Sekarang
            </a>

            <a href="{{ route('login') }}"
               class="px-8 py-3 border border-white rounded-lg hover:bg-white hover:text-blue-800 transition">
                Sudah Punya Akun
            </a>
        </div>
    </section>

    {{-- INFO SECTION --}}
    <section class="mt-24 bg-white text-gray-800 py-16 rounded-t-3xl">
        <div class="max-w-5xl mx-auto grid md:grid-cols-3 gap-8 px-8 text-center">

            <div class="p-6 shadow rounded-lg">
                <h3 class="text-xl font-bold mb-2">📄 Daftar Online</h3>
                <p>Isi formulir pendaftaran langsung dari rumah tanpa datang ke kampus.</p>
            </div>

            <div class="p-6 shadow rounded-lg">
                <h3 class="text-xl font-bold mb-2">✅ Verifikasi Cepat</h3>
                <p>Berkas Anda diverifikasi oleh admin secara online dan transparan.</p>
            </div>

            <div class="p-6 shadow rounded-lg">
                <h3 class="text-xl font-bold mb-2">🎓 Siap Kuliah</h3>
                <p>Cetak kartu ujian dan ikuti seleksi masuk dengan mudah.</p>
            </div>

        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-center py-6 text-sm text-gray-400">
        © {{ date('Y') }} PMB Online — Universitas Ma'soem
    </footer>

</body>
</html>
