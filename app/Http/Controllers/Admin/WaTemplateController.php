<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaTemplate;
use Illuminate\Http\Request;

class WaTemplateController extends Controller
{
    public function index()
    {
        foreach (WaTemplate::defaults() as $key => $def) {
            WaTemplate::getOrCreateDefault($key);
        }
        $templates = WaTemplate::orderBy('key')->get();
        return view('admin.wa-template.index', compact('templates'));
    }

    public function update(Request $request, WaTemplate $waTemplate)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        $data = ['content' => $validated['content'], 'content_html' => $request->input('content_html')];

        if ($request->boolean('remove_image')) {
            $data['image_data'] = null;
            $data['image_mime'] = null;
            $data['image_name'] = null;
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $data['image_data'] = base64_encode(file_get_contents($file->getRealPath()));
            $data['image_mime'] = $file->getMimeType();
            $data['image_name'] = $file->getClientOriginalName();
        }

        $waTemplate->update($data);
        return redirect()->back()->with('success', 'Template berhasil disimpan.');
    }

    public function reset(WaTemplate $waTemplate)
    {
        $waTemplate->update([
            'content' => $waTemplate->default_content,
            'content_html' => null,
            'image_data' => null,
            'image_mime' => null,
            'image_name' => null,
        ]);
        return redirect()->back()->with('success', 'Template dikembalikan ke default.');
    }

    public function media(string $key)
    {
        $t = WaTemplate::where('key', $key)->firstOrFail();
        if (empty($t->image_data) || empty($t->image_mime)) {
            abort(404);
        }
        $binary = base64_decode($t->image_data);
        return response($binary, 200)->header('Content-Type', $t->image_mime)->header('Cache-Control', 'public, max-age=3600');
    }
}