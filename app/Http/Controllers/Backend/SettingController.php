<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    // সেটিংস পেজ দেখানোর জন্য
    public function generalIndex()
    {
        $setting = Setting::first();
        return view('backend.settings.general', compact('setting'));
    }

    // আপনার দেওয়া কোডটি এখানে লজিকসহ বসানো হলো
    public function generalUpdate(Request $request) 
    {
        // ১. ডাটাবেসে কোনো রেকর্ড আছে কি না চেক করা, না থাকলে নতুন অবজেক্ট নেওয়া
        $setting = Setting::first() ?? new Setting();
        
        $setting->shop_name = $request->shop_name;
        $setting->shop_email = $request->shop_email;
        $setting->shop_phone = $request->shop_phone;
        $setting->shop_address = $request->shop_address;
        $setting->currency_symbol = $request->currency_symbol;

        // ২. লোগো আপলোড লজিক (প্রোডাক্ট ইমেজের মতো)
        if ($request->hasFile('shop_logo')) {
            // পুরনো লোগো থাকলে ডিলিট করা
            if ($setting->shop_logo && File::exists(public_path('uploads/settings/'.$setting->shop_logo))) {
                File::delete(public_path('uploads/settings/'.$setting->shop_logo));
            }

            $image = $request->file('shop_logo');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/settings'), $imageName);
            $setting->shop_logo = $imageName;
        }

        $setting->save();
        return back()->with('success', 'Settings updated successfully!');
    }
}