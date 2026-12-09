<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotifikasiLog;

class NotifikasiLogController extends Controller
{
    public function index()
    {
        $logs = NotifikasiLog::with('wajibPajak')->latest()->paginate(20);
        return view('admin.notifikasi.index', compact('logs'));
    }
}