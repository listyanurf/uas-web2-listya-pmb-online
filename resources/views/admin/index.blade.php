<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">List Pendaftar PMB</h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto">
        @livewire('admin.mahasiswa-table')
    </div>
</x-app-layout>
