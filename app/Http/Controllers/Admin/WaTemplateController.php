<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaTemplate;
use Illuminate\Http\Request;

class WaTemplateController extends Controller
{
    public function index()
    {
        $templates = WaTemplate::orderBy('key')->get();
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
        ]);
        $waTemplate->update(['content' => $validated['content']]);
        return redirect()->back()->with('success', 'Template berhasil disimpan.');
    }

    public function reset(WaTemplate $waTemplate)
    {
        $waTemplate->update(['content' => $waTemplate->default_content]);
        return redirect()->back()->with('success', 'Template dikembalikan ke default.');
    }
}