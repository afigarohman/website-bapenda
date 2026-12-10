<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Template Pesan WhatsApp</h2></x-slot>
    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('success'))<div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4">{{ session('success') }}</div>@endif
        @foreach ($templates as $t)
            <div class="bg-white shadow rounded-xl border border-slate-200 p-4">
                <h3 class="font-semibold mb-1">{{ $t->name }}</h3>
                <p class="text-xs text-gray-500 mb-3">{{ $t->description }}</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="flex flex-wrap gap-1 mb-2">
                            <button type="button" onclick="wrap('{{$t->id}}','*','*')" class="px-2 py-1 bg-slate-100 rounded text-sm font-bold">B</button>
                            <button type="button" onclick="wrap('{{$t->id}}','_','_')" class="px-2 py-1 bg-slate-100 rounded text-sm italic">I</button>
                            <button type="button" onclick="wrap('{{$t->id}}','~','~')" class="px-2 py-1 bg-slate-100 rounded text-sm line-through">S</button>
                            <button type="button" onclick="wrap('{{$t->id}}','```','```')" class="px-2 py-1 bg-slate-100 rounded text-sm font-mono">&lt;/&gt;</button>
                            @foreach (['{nama_objek}','{masa_pajak}','{tanggal_bayar}','{tanggal_lapor}','{jenis}','{catatan}','{link}'] as $ph)
                                <button type="button" onclick="insertText('{{$t->id}}','{{ $ph }}')" class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-xs">{{ $ph }}</button>
                            @endforeach
                            @foreach (['📌','✅','⚠️','📅','🏛️','🙏','💳','🔗'] as $em)
                                <button type="button" onclick="insertText('{{$t->id}}','{{ $em }}')" class="px-2 py-1 bg-slate-100 rounded text-sm">{{ $em }}</button>
                            @endforeach
                        </div>
                        <form method="POST" action="{{ route('admin.wa-template.update', $t) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <input type="hidden" name="content_html" id="html-{{$t->id}}">
                            <textarea name="content" id="ta-{{$t->id}}" rows="10" class="w-full border rounded p-2 font-mono text-sm" oninput="preview('{{$t->id}}')">{{ old('content', $t->content) }}</textarea>
                            <div class="mt-2">
                                <label class="block text-xs font-semibold">Gambar Lampiran (opsional, max 2MB)</label>
                                <input type="file" name="image" accept="image/*" class="text-sm">
                                @if ($t->image_data)
                                    <div class="mt-2"><img src="data:{{ $t->image_mime }};base64,{{ $t->image_data }}" class="h-20 rounded border"><label class="ml-2 text-xs"><input type="checkbox" name="remove_image" value="1"> Hapus Gambar</label></div>
                                @endif
                            </div>
                            <div class="mt-3 flex gap-2">
                                <button class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.wa-template.reset', $t) }}" class="inline">@csrf<button class="bg-slate-200 text-slate-700 px-4 py-2 rounded">Reset ke Default</button></form>
                            </div>
                    </div>
                    <div>
                        <div class="bg-[#e5ddd5] rounded-xl p-4 min-h-[200px]">
                            <div class="bg-white rounded-lg p-3 shadow-sm text-sm whitespace-pre-wrap" id="preview-{{$t->id}}"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <script>
        function insertText(id, txt) {
            const ta = document.getElementById('ta-'+id);
            const start = ta.selectionStart, end = ta.selectionEnd;
            ta.value = ta.value.slice(0,start) + txt + ta.value.slice(end);
            ta.selectionStart = ta.selectionEnd = start + txt.length;
            ta.focus();
            preview(id);
        }
        function wrap(id, pre, post) {
            const ta = document.getElementById('ta-'+id);
            const start = ta.selectionStart, end = ta.selectionEnd;
            const sel = ta.value.slice(start,end) || 'teks';
            ta.value = ta.value.slice(0,start) + pre + sel + post + ta.value.slice(end);
            ta.focus();
            preview(id);
        }
        function preview(id) {
            const ta = document.getElementById('ta-'+id);
            let txt = ta.value;
            txt = txt.replace(/\*(.*?)\*/g, '<b>$1</b>')
                     .replace(/_(.*?)_/g, '<i>$1</i>')
                     .replace(/~(.*?)~/g, '<s>$1</s>')
                     .replace(/```(.*?)```/g, '<code>$1</code>')
                     .replace(/\n/g, '<br>');
            document.getElementById('preview-'+id).innerHTML = txt;
        }
        document.querySelectorAll('textarea[id^="ta-"]').forEach(ta => preview(ta.id.replace('ta-','')));
    </script>
</x-app-layout>