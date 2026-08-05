<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Http\Requests\Admin\UpdateSettingRequest;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        if (!$setting) {
            $setting = Setting::create(['nama_toko' => 'Ghezka Kue']);
        }
        return view('admin.settings.index', compact('setting'));
    }

    public function update(UpdateSettingRequest $request)
    {
        $setting = Setting::first();
        $data = $request->validated();

        $images = ['logo', 'favicon', 'banner'];
        foreach ($images as $img) {
            if ($request->hasFile($img)) {
                if ($setting->$img) {
                    Storage::disk('public')->delete($setting->$img);
                }
                $data[$img] = $request->file($img)->store('settings', 'public');
            }
        }

        $data['midtrans_is_production'] = $request->has('midtrans_is_production') ? true : false;
        $setting->update($data);

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
