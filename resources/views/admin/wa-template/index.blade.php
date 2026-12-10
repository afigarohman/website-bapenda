<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Template Pesan WhatsApp</h2></x-slot>
    <div class="py-6 w-full px-4 md:px-6">
        @if (session('success'))<div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4">{{ session('success') }}</div>@endif
        @php $activeKey = request('tab', $templates->first()->key ?? ''); @endphp
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach ($templates as $t)
                <a href="?tab={{ $t->key }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ $activeKey === $t->key ? 'bg-[#C96B84] text-white' : 'bg-white text-[#6B3A4B] border border-[#EFE0E5] hover:bg-[#F7E8ED]' }}">{{ $t->name }}</a>
            @endforeach
        </div>
        @foreach ($templates as $t)
            @if ($activeKey === $t->key)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-xl border border-[#F1E3E8] p-4">
                        <h3 class="font-semibold text-[#4A2E38] mb-1">{{ $t->name }}</h3>
                        <p class="text-xs text-[#8C6875] mb-3">{{ $t->description }}</p>
                        <p class="text-xs text-[#8C6875] mb-2">Sisipkan Data Otomatis:</p>
                        <div class="flex flex-wrap gap-1 mb-3">
                            @foreach (['+ Nama Usaha'=>'{nama_objek}','+ Masa Pajak'=>'{masa_pajak}','+ Tgl Jatuh Tempo'=>'{tanggal_bayar}','+ Tgl Lapor'=>'{tanggal_lapor}','+ Jenis Bukti'=>'{jenis}','+ Alasan Penolakan'=>'{catatan}','+ Link Upload'=>'{link}'] as $label=>$ph)
                                <button type="button" data-insert-var="{{ $t->id }}" data-var="{{ $ph }}" class="px-2 py-1 bg-[#F3DCE3] text-[#8F3B55] rounded text-xs">{{ $label }}</button>
                            @endforeach
                            @foreach (['📌','✅','⚠️','📅','🏛️','🙏','💳','🔗'] as $em)
                                <button type="button" data-insert-emoji="{{ $t->id }}" data-emoji="{{ $em }}" class="px-2 py-1 bg-[#F5E6EB] text-[#6B3A4B] rounded text-sm">{{ $em }}</button>
                            @endforeach
                        </div>
                        <form method="POST" action="{{ route('admin.wa-template.update', $t) }}" enctype="multipart/form-data" id="form-{{ $t->id }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="content" id="content-{{ $t->id }}">
                            <input type="hidden" name="content_html" id="html-{{ $t->id }}">
                            <div id="editor-{{ $t->id }}" data-wa-editor="{{ $t->id }}" data-initial-html="{{ e($t->content_html ?? '') }}" data-initial-text="{{ e($t->content) }}" class="bg-white min-h-[360px]"></div>
                            <div class="mt-3">
                                <label class="block text-xs font-semibold text-[#6B3A4B]">Gambar Lampiran (opsional, max 2MB)</label>
                                <input type="file" name="image" id="img-{{ $t->id }}" accept="image/*" class="hidden">
                                <button type="button" onclick="document.getElementById('img-{{ $t->id }}').click()" class="bg-[#F5E6EB] text-[#6B3A4B] px-4 py-2 rounded text-sm">Pilih Gambar Lampiran</button>
                                @if ($t->image_data)
                                    <div class="mt-2"><img src="data:{{ $t->image_mime }};base64,{{ $t->image_data }}" class="h-20 rounded border"><label class="ml-2 text-xs"><input type="checkbox" name="remove_image" value="1"> Hapus Gambar</label></div>
                                @endif
                            </div>
                            <div class="mt-3 flex gap-2">
                                <button class="bg-[#C96B84] hover:bg-[#B55872] text-white px-4 py-2 rounded">Simpan Perubahan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.wa-template.reset', $t) }}" class="inline">@csrf<button class="bg-[#F5E6EB] text-[#6B3A4B] px-4 py-2 rounded">Reset ke Default</button></form>
                            </div>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <div class="lg:sticky lg:top-6">
                        <div class="bg-[#e5ddd5] rounded-xl p-4 min-h-[360px]">
                            <div class="bg-white rounded-lg p-3 shadow-sm text-sm whitespace-pre-wrap" id="preview-{{ $t->id }}"></div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>
</x-app-layout>