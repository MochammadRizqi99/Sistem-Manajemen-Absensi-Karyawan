<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\BrandSetting;

class BrandSettingController extends Controller
{
    public function edit()
    {
        $brand = BrandSetting::first();
        return view('admin.brand-edit', compact('brand'));
    }

    public function update(Request $request)
    {
        $request->validate(['brand_name' => 'required|string|max:255']);

        $brand = BrandSetting::first();
        if (!$brand) {
            $brand = new BrandSetting();
        }

        $brand->brand_name = $request->brand_name;
        $brand->save();

        return back()->with('success', 'Nama brand berhasil diubah!');
    }
}

