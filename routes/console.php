<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('masa-pajak:buat')->monthlyOn(1, '00:05')->timezone('Asia/Jakarta');
Schedule::command('notifikasi:kirim')->dailyAt('12:00')->timezone('Asia/Jakarta');