<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Template Pesan WhatsApp</h2></x-slot>
    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('success'))<div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-3 rounded-lg mb-4">{{ session('success') }}</div>@endif
        @foreach ($templates as $t)
            <div class="bg-white shadow rounded-xl border border-[#F1E3E8] p-4">
                <h3 class="font-semibold mb-1 text-[#4A2E38]">{{ $t->name }}</h3>
                <p class="text-xs text-[#8C6875] mb-3">{{ $t->description }}</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-[#8C6875] mb-2">Sisipkan Data Otomatis: klik tombol untuk menyisipkan data yang terisi otomatis per WP.</p>
                        <div class="flex flex-wrap gap-1 mb-2">
                            @foreach (['+ Nama Usaha'=>'{nama_objek}','+ Masa Pajak'=>'{masa_pajak}','+ Tgl Jatuh Tempo'=>'{tanggal_bayar}','+ Tgl Lapor'=>'{tanggal_lapor}','+ Jenis Bukti'=>'{jenis}','+ Alasan Penolakan'=>'{catatan}','+ Link Upload'=>'{link}'] as $label=>$ph)
                                <button type="button" onclick="insertVar('q-{{$t->id}}','{{ $ph }}')" class="px-2 py-1 bg-[#F3DCE3] text-[#8F3B55] rounded text-xs">{{ $label }}</button>
                            @endforeach
                        </div>
                        <form method="POST" action="{{ route('admin.wa-template.update', $t) }}" enctype="multipart/form-data" onsubmit="syncContent('{{$t->id}}')">
                            @csrf @method('PUT')
                            <input type="hidden" name="content" id="content-{{$t->id}}">
                            <input type="hidden" name="content_html" id="html-{{$t->id}}">
                            <div id="editor-{{$t->id}}" class="bg-white border border-[#F1E3E8] rounded min-h-[200px]"></div>
                            <div class="mt-2">
                                <label class="block text-xs font-semibold text-[#6B3A4B]">Gambar Lampiran (opsional, max 2MB)</label>
                                <input type="file" name="image" accept="image/*" class="text-sm">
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
                    <div>
                        <div class="bg-[#e5ddd5] rounded-xl p-4 min-h-[200px]">
                            <div class="bg-white rounded-lg p-3 shadow-sm text-sm whitespace-pre-wrap" id="preview-{{$t->id}}"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <script type="module">
        import Quill from 'quill';
        window.Quill = Quill;
        @foreach ($templates as $t)
        (function(){
            const q = new Quill('#editor-{{$t->id}}', { theme: 'snow' });
            const html = @json($t->content_html ?: '');
            const text = @json($t->content);
            if (html) { q.root.innerHTML = html; } else { q.setText(text); }
            window['q{{$t->id}}'] = q;
            q.on('text-change', () => updatePreview('{{$t->id}}', q));
            updatePreview('{{$t->id}}', q);
        })();
        @endforeach
        window.insertVar = function(id, ph) {
            const q = window['q'+id.replace('q-','')];
            // id passed like q-123 -> strip
        };
    </script>
    <script>
        function insertVar(cardId, ph) {
            const q = window['q'+cardId.replace('q-','')];
            const range = q.getSelection(true);
            q.insertText(range.index, ph);
            q.setSelection(range.index + ph.length);
            updatePreview(cardId.replace('q-',''), q);
        }
        function syncContent(id) {
            const q = window['q'+id];
            const text = q.getText().trim();
            // simple conversion: keep text
            document.getElementById('content-'+id).value = text;
            document.getElementById('html-'+id).value = q.root.innerHTML;
        }
        function updatePreview(id, q) {
            const txt = q.getText();
            let html = txt.replace(/\*(.*?)\*/g,'<b>$1</b>').replace(/_(.*?)_/g,'<i>$1</i>').replace(/~(.*?)~/g,'<s>$1</s>');
            const reps = {'{nama_objek}':'RM Sari Rasa Madiun','{masa_pajak}':'Desember 2026','{tanggal_bayar}':'10 Januari 2027','{tanggal_lapor}':'15 Januari 2027','{jenis}':'Pembayaran PBJT','{catatan}':'Foto bukti transfer buram','{link}':'https://bapenda.madiunkota.go.id/konfirmasi'};
            for (const k in reps) html = html.split(k).join(reps[k]);
            html = html.replace(/\n/g,'<br>');
            document.getElementById('preview-'+id).innerHTML = html;
        }
    </script>
</x-app-layout>