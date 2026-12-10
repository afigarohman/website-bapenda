<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Wajib Pajak</h2></x-slot>
    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.wajib-pajak.update', $wajibPajak) }}" class="bg-white shadow rounded p-4">
            @csrf @method('PUT')
            @include('admin.wajib-pajak._form', ['wajibPajak' => $wajibPajak])
            <div class="mt-4"><button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button></div>
        </form>
    </div>
</x-app-layout>
