<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load([
            'addresses' => fn ($query) => $query->where('save_for_later', true)->latest(),
        ]);

        $recentOrders = $user->orders()
            ->withCount('items')
            ->latest()
            ->take(6)
            ->get();

        return view('account.index', compact('user', 'recentOrders'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->user()->id)],
        ]);

        $request->user()->update($validated);

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Profile information updated.'
            : 'تم تحديث بيانات الحساب.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Password changed successfully.'
            : 'تم تغيير كلمة المرور بنجاح.');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:shipping,billing'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:40'],
            'country' => ['required', 'string', 'max:120'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        if (($validated['is_default'] ?? false) === true) {
            $request->user()->addresses()->where('type', $validated['type'])->update(['is_default' => false]);
        }

        $validated['save_for_later'] = true;
        $request->user()->addresses()->create($validated);

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Address added to your account.'
            : 'تمت إضافة العنوان إلى حسابك.');
    }

    public function updateAddress(Request $request, Address $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'type' => ['required', 'in:shipping,billing'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:40'],
            'country' => ['required', 'string', 'max:120'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        if (($validated['is_default'] ?? false) === true) {
            $request->user()->addresses()
                ->where('type', $validated['type'])
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        $validated['save_for_later'] = true;
        $address->update($validated);

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Address updated.'
            : 'تم تحديث العنوان.');
    }

    public function destroyAddress(Request $request, Address $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $address->delete();

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Address removed.'
            : 'تم حذف العنوان.');
    }
}
