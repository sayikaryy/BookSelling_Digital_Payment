@extends('layouts.admin')

@section('title', 'Admin & System Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">System & Profile Settings</h1>
            <!-- <p class="text-xs sm:text-sm text-slate-500 mt-1">Configure bookstore defaults, low stock alert parameters, payment method toggles, and security credentials.</p> -->
        </div>
    </div>

    <!-- Store Configuration Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="text-base font-bold text-slate-900">Bookstore Configuration</h2>
            <p class="text-xs text-slate-500 mt-0.5">Control global store settings and payment method visibility.</p>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="store_settings" value="1">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div>
                    <label for="store_name" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Bookstore Brand Name *</label>
                    <input type="text" name="store_name" id="store_name" value="{{ old('store_name', $settings['store_name']) }}" required
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <div>
                    <label for="store_email" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Contact Admin Email *</label>
                    <input type="email" name="store_email" id="store_email" value="{{ old('store_email', $settings['store_email']) }}" required
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <div>
                    <label for="currency" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Primary Currency *</label>
                    <input type="text" name="currency" id="currency" value="{{ old('currency', $settings['currency']) }}" required uppercase maxlength="3"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white font-mono uppercase">
                </div>

                <div>
                    <label for="low_stock_threshold" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Low Stock Alert*</label>
                    <input type="number" min="1" max="100" name="low_stock_threshold" id="low_stock_threshold" value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" required
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white font-bold">
                    <p class="text-[11px] text-slate-400 mt-1">low-stock warning badge when physical stock is at or below this value.</p>
                </div>

                <!-- Payment Method Toggles -->
                <div class="md:col-span-2 p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">Accepted Payment Gateways</label>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="flex items-center gap-3 p-3 bg-white rounded-xl border border-slate-200 cursor-pointer hover:border-blue-400 transition-colors">
                            <input type="checkbox" name="enable_aba_khqr" value="1" {{ $settings['enable_aba_khqr'] == '1' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                            <span class="text-xs font-bold text-slate-800">ABA KHQR</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 bg-white rounded-xl border border-slate-200 cursor-pointer hover:border-blue-400 transition-colors">
                            <input type="checkbox" name="enable_credit_card" value="1" {{ $settings['enable_credit_card'] == '1' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                            <span class="text-xs font-bold text-slate-800">Credit Card</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 bg-white rounded-xl border border-slate-200 cursor-pointer hover:border-blue-400 transition-colors">
                            <input type="checkbox" name="enable_cod" value="1" {{ $settings['enable_cod'] == '1' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                            <span class="text-xs font-bold text-slate-800">Cash on Delivery</span>
                        </label>
                    </div>
                </div>

            </div>

            <div class="pt-2 text-right">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold shadow-lg shadow-blue-600/30 transition-all">
                    Save Store Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Admin Profile Settings Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="text-base font-bold text-slate-900">Admin Account Credentials</h2>
            <p class="text-xs text-slate-500 mt-0.5">Update personal profile information and change administrator password.</p>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="profile_settings" value="1">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Admin Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" required
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Admin Login Email *</label>
                    <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" required
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <div>
                    <label for="phone_number" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Phone Number</label>
                    <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', auth()->user()->phone_number) }}"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                </div>

                <div class="md:col-span-2 border-t border-slate-100 pt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Current Password</label>
                        <input type="password" name="current_password" id="current_password" placeholder="••••••••"
                            class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    </div>
                    <div>
                        <label for="new_password" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">New Password</label>
                        <input type="password" name="new_password" id="new_password" placeholder="••••••••"
                            class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" placeholder="••••••••"
                            class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    </div>
                </div>

            </div>

            <div class="pt-2 text-right">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-all">
                    Update Admin Profile
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
