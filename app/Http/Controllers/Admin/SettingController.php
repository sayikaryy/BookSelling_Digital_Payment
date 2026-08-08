<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => Setting::get('store_name', 'BookVerse FinTech Store'),
            'store_email' => Setting::get('store_email', 'admin@bookverse.com'),
            'currency' => Setting::get('currency', 'USD'),
            'low_stock_threshold' => Setting::get('low_stock_threshold', 10),
            'enable_aba_khqr' => Setting::get('enable_aba_khqr', '1'),
            'enable_credit_card' => Setting::get('enable_credit_card', '1'),
            'enable_cod' => Setting::get('enable_cod', '1'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        if ($request->has('store_settings')) {
            $validated = $request->validate([
                'store_name' => 'required|string|max:255',
                'store_email' => 'required|email|max:255',
                'currency' => 'required|string|size:3',
                'low_stock_threshold' => 'required|integer|min:1|max:1000',
            ]);

            Setting::set('store_name', $validated['store_name']);
            Setting::set('store_email', $validated['store_email']);
            Setting::set('currency', strtoupper($validated['currency']));
            Setting::set('low_stock_threshold', $validated['low_stock_threshold']);
            Setting::set('enable_aba_khqr', $request->has('enable_aba_khqr') ? '1' : '0');
            Setting::set('enable_credit_card', $request->has('enable_credit_card') ? '1' : '0');
            Setting::set('enable_cod', $request->has('enable_cod') ? '1' : '0');

            return back()->with('success', 'Store settings updated successfully.');
        }

        if ($request->has('profile_settings')) {
            $user = auth()->user();

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone_number' => 'nullable|string|max:50',
                'current_password' => 'nullable|required_with:new_password',
                'new_password' => 'nullable|min:6|confirmed',
            ]);

            if ($request->filled('current_password')) {
                if (!Hash::check($request->current_password, $user->password)) {
                    return back()->withErrors(['current_password' => 'Current password does not match.']);
                }
                $user->password = bcrypt($request->new_password);
            }

            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->phone_number = $validated['phone_number'] ?? null;
            $user->save();

            return back()->with('success', 'Admin profile updated successfully.');
        }

        return back();
    }
}
