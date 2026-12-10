<div class="space-y-3">
    <div>
        <label class="block text-sm font-semibold">Nama Objek</label>
        <input type="text" name="nama_objek" value="{{ old('nama_objek', $wajibPajak->nama_objek ?? '') }}" required class="w-full border rounded p-2">
    </div>
    <div>
        <label class="block text-sm font-semibold">Nama Pemilik</label>
        <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $wajibPajak->nama_pemilik ?? '') }}" required class="w-full border rounded p-2">
    </div>
    <div>
        <label class="block text-sm font-semibold">NPWPD</label>
        <input type="text" name="npwpd" value="{{ old('npwpd', $wajibPajak->npwpd ?? '') }}" required class="w-full border rounded p-2">
    </div>
    <div>
        <label class="block text-sm font-semibold">Jenis Usaha</label>
        <input type="text" name="jenis_usaha" value="{{ old('jenis_usaha', $wajibPajak->jenis_usaha ?? '') }}" required class="w-full border rounded p-2">
    </div>
    <div>
        <label class="block text-sm font-semibold">No WA</label>
        <input type="text" name="no_wa" value="{{ old('no_wa', $wajibPajak->no_wa ?? '') }}" class="w-full border rounded p-2">
        <p class="text-xs text-gray-500">Format 628xxx atau 08xxx (otomatis dikonversi ke 628)</p>
    </div>
    <div>
        <label class="block text-sm font-semibold">Alamat</label>
        <textarea name="alamat" class="w-full border rounded p-2">{{ old('alamat', $wajibPajak->alamat ?? '') }}</textarea>
    </div>
    <div>
        <label class="inline-flex items-center">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $wajibPajak->is_active ?? true) ? 'checked' : '' }}>
            <span class="ml-2 text-sm">Aktif</span>
        </label>
    </div>
</div>
