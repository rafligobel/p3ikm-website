<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    // Menampilkan form edit
    public function edit()
    {
        // Ambil data 'about_us', atau buat baru jika belum ada
        $aboutUs = Setting::firstOrCreate(
            ['key' => 'about_us'],
            ['value' => 'Tulis deskripsi tentang organisasi Anda di sini.']
        );

        return view('admin.settings.edit', compact('aboutUs'));
    }

    // Menyimpan perubahan
    public function update(Request $request)
    {
        $request->validate(['about_us' => 'required|string']);

        Setting::where('key', 'about_us')->update([
            'value' => $request->about_us
        ]);

        return redirect()->back()->with('success', 'Deskripsi "Tentang Kami" berhasil diperbarui!');
    }
}
