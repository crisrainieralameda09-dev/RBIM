<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $barangayId = $this->barangayId($request->user());
        $settings = [
            'barangay_name' => SystemSetting::getValue('barangay_name', $barangayId, $request->user()->barangay?->name),
            'contact_email' => SystemSetting::getValue('contact_email', $barangayId),
            'contact_phone' => SystemSetting::getValue('contact_phone', $barangayId),
            'office_hours' => SystemSetting::getValue('office_hours', $barangayId, 'Mon-Fri 8:00 AM - 5:00 PM'),
        ];

        return view('admin.settings.index', compact('settings'));
    }   

    public function update(Request $request)
    {
        $data = $request->validate([
            'barangay_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:30',
            'office_hours' => 'nullable|string|max:255',
        ]);

        $barangayId = $this->barangayId($request->user());
        foreach ($data as $key => $value) {
            SystemSetting::setValue($key, $value, $barangayId);
        }

        return back()->with('success', 'Settings saved.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = $request->user();
        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Password updated.');
    }
}
