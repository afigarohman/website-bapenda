<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Template Pesan WhatsApp</h2></x-slot>
    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('success'))<div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4">{{ session('success') }}</div>@endif
        @foreach ($templates as $t)
            <div class="bg-white shadow rounded-xl border border-slate-200 p-4">
                <h3 class="font-semibold mb-1">{{ $t->name }}</h3>
                <p class="text-xs text-gray-500 mb-3">{{ $t->description }}</p>
                <form method="POST" action="{{ route('admin.wa-template.update', $t) }}">
                    @csrf @method('PUT')
                    <textarea name="content" rows="8" class="w-full border rounded p-2 font-mono text-sm">{{ old('content', $t->content) }}</textarea>
                    <div class="mt-3 flex gap-2">
                        <button class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
                </form>
                <form method="POST" action="{{ route('admin.wa-template.reset', $t) }}" class="inline">@csrf<button class="bg-slate-200 text-slate-700 px-4 py-2 rounded">Reset ke Default</button></form>
                    </div>
            </div>
        @endforeach
    </div>
</x-app-layout>