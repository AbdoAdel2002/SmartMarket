@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'My Account - MarketHub' : 'حسابي - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="container-xl">
    <div class="section-head">
        <div>
            <h2>{{ $t('حسابي', 'My Account') }}</h2>
            <p>{{ $t('إدارة الملف الشخصي، العناوين، وإعدادات الأمان.', 'Manage your profile, addresses, and security settings.') }}</p>
        </div>
    </div>

    <div class="account-grid">
        <aside class="side-nav">
            <a href="{{ route('account.index') }}" class="{{ request()->routeIs('account.index') ? 'active' : '' }}"><i class="bi bi-person"></i> {{ $t('الملف الشخصي', 'Profile') }}</a>
            <a href="{{ route('account.orders.index') }}" class="{{ request()->routeIs('account.orders.*') ? 'active' : '' }}"><i class="bi bi-bag"></i> {{ $t('الطلبات', 'Orders') }}</a>
            <a href="{{ route('account.wishlist.index') }}" class="{{ request()->routeIs('account.wishlist.*') ? 'active' : '' }}"><i class="bi bi-heart"></i> {{ $t('المفضلة', 'Wishlist') }}</a>
            <a href="{{ route('cart.index') }}"><i class="bi bi-cart"></i> {{ $t('السلة', 'Cart') }}</a>
        </aside>

        <section style="display:grid;gap:1rem;">
            <article class="surface-card" style="padding:1rem;">
                <h3 style="margin-top:0;">{{ $t('معلومات الحساب', 'Profile Information') }}</h3>
                <form action="{{ route('account.profile.update') }}" method="POST" class="grid-2">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="label" for="name">{{ $t('الاسم الكامل', 'Full name') }}</label>
                        <input id="name" name="name" class="field" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div>
                        <label class="label" for="email">{{ $t('البريد الإلكتروني', 'Email') }}</label>
                        <input id="email" type="email" name="email" class="field" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div style="grid-column:1/-1;">
                        <button class="btn-primary-brand">{{ $t('حفظ البيانات', 'Save Profile') }}</button>
                    </div>
                </form>
            </article>

            <article class="surface-card" style="padding:1rem;">
                <h3 style="margin-top:0;">{{ $t('تغيير كلمة المرور', 'Change Password') }}</h3>
                <form action="{{ route('account.password.update') }}" method="POST" class="grid-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="label" for="current_password">{{ $t('كلمة المرور الحالية', 'Current password') }}</label>
                        <input id="current_password" type="password" name="current_password" class="field" required>
                    </div>
                    <div>
                        <label class="label" for="password">{{ $t('كلمة المرور الجديدة', 'New password') }}</label>
                        <input id="password" type="password" name="password" class="field" required>
                    </div>
                    <div>
                        <label class="label" for="password_confirmation">{{ $t('تأكيد كلمة المرور الجديدة', 'Confirm new password') }}</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="field" required>
                    </div>
                    <div style="grid-column:1/-1;">
                        <button class="btn-outline-brand">{{ $t('تحديث كلمة المرور', 'Update Password') }}</button>
                    </div>
                </form>
            </article>

            <article class="surface-card" style="padding:1rem;">
                <h3 style="margin-top:0;">{{ $t('العناوين المحفوظة', 'Saved Addresses') }}</h3>

                @if($user->addresses->isEmpty())
                    <p class="meta-note">{{ $t('لا توجد عناوين محفوظة بعد.', 'No saved addresses yet.') }}</p>
                @else
                    <div class="grid-2" style="margin-bottom:1rem;">
                        @foreach($user->addresses as $address)
                            <div class="surface-card" style="padding:0.8rem;">
                                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:0.5rem;">
                                    <div>
                                        <strong>{{ $address->type === 'shipping' ? $t('شحن', 'Shipping') : $t('فاتورة', 'Billing') }}</strong>
                                        @if($address->is_default)
                                            <span class="status-pill completed" style="margin-inline-start:0.4rem;">{{ $t('افتراضي', 'Default') }}</span>
                                        @endif
                                    </div>
                                    <div style="display:flex;gap:0.4rem;">
                                        <button type="button" class="btn-outline-brand edit-address-btn" style="padding:0.35rem 0.55rem;"
                                            data-id="{{ $address->id }}"
                                            data-type="{{ $address->type }}"
                                            data-full_name="{{ $address->full_name }}"
                                            data-phone="{{ $address->phone }}"
                                            data-address_line_1="{{ $address->address_line_1 }}"
                                            data-address_line_2="{{ $address->address_line_2 }}"
                                            data-city="{{ $address->city }}"
                                            data-state="{{ $address->state }}"
                                            data-postal_code="{{ $address->postal_code }}"
                                            data-country="{{ $address->country }}"
                                            data-is_default="{{ $address->is_default ? '1' : '0' }}"
                                            data-update-url="{{ route('account.addresses.update', $address) }}"
                                        >{{ $t('تعديل', 'Edit') }}</button>
                                        <form action="{{ route('account.addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('{{ $t('هل تريد حذف هذا العنوان؟', 'Delete this address?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-outline-brand" style="color:var(--danger);border-color:var(--danger);padding:0.35rem 0.55rem;">{{ $t('حذف', 'Delete') }}</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="meta-note" style="margin-top:0.45rem;">{{ $address->full_name }}</div>
                                <div style="font-size:0.9rem;">{{ $address->address_line_1 }} {{ $address->address_line_2 }}</div>
                                <div class="meta-note">{{ $address->city }}, {{ $address->state }} {{ $address->postal_code }}, {{ $address->country }}</div>
                                <div class="meta-note">{{ $address->phone }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <details id="address_form_container" style="margin-top:1rem;">
                    <summary style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--surface-border);padding-bottom:0.5rem;">
                        <h4 id="address_form_title" style="margin:0;color:var(--brand-primary);">+ {{ $t('إضافة عنوان جديد', 'Add New Address') }}</h4>
                        <button type="button" id="cancel_edit_btn" class="btn-muted-brand" style="display:none;padding:0.25rem 0.6rem;font-size:0.85rem;">{{ $t('إلغاء التعديل', 'Cancel Edit') }}</button>
                    </summary>
                    
                    <div style="padding-top:1rem;">
                        <form id="address_form" action="{{ route('account.addresses.store') }}" method="POST" class="grid-2">
                            @csrf
                            <input type="hidden" name="_method" id="address_form_method" value="POST">
                            <div>
                                <label class="label" for="type">{{ $t('النوع', 'Type') }}</label>
                                <select id="type" name="type" class="select">
                                    <option value="shipping" @selected(old('type') === 'shipping')>{{ $t('شحن', 'Shipping') }}</option>
                                    <option value="billing" @selected(old('type') === 'billing')>{{ $t('فاتورة', 'Billing') }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="label" for="full_name">{{ $t('الاسم الكامل', 'Full name') }}</label>
                                <input id="full_name" name="full_name" class="field" value="{{ old('full_name', $user->name) }}" required>
                            </div>
                            <div>
                                <label class="label" for="phone">{{ $t('رقم الهاتف', 'Phone') }}</label>
                                <input id="phone" name="phone" class="field" value="{{ old('phone') }}">
                            </div>
                            <div>
                                <label class="label" for="address_line_1">{{ $t('العنوان 1', 'Address line 1') }}</label>
                                <input id="address_line_1" name="address_line_1" class="field" value="{{ old('address_line_1') }}" required>
                            </div>
                            <div>
                                <label class="label" for="address_line_2">{{ $t('العنوان 2', 'Address line 2') }}</label>
                                <input id="address_line_2" name="address_line_2" class="field" value="{{ old('address_line_2') }}">
                            </div>
                            <div>
                                <label class="label" for="city">{{ $t('المدينة', 'City') }}</label>
                                <input id="city" name="city" class="field" value="{{ old('city') }}" required>
                            </div>
                            <div>
                                <label class="label" for="state">{{ $t('الحي', 'District') }}</label>
                                <input id="state" name="state" class="field" value="{{ old('state') }}" required>
                            </div>
                            <div>
                                <label class="label" for="postal_code">{{ $t('الرمز البريدي', 'Postal code') }}</label>
                                <input id="postal_code" name="postal_code" class="field" value="{{ old('postal_code') }}" required>
                            </div>
                            <div>
                                <label class="label" for="country">{{ $t('الدولة', 'Country') }}</label>
                                <input id="country" name="country" class="field" value="{{ old('country', $t('مصر', 'Egypt')) }}" required>
                            </div>
                            <div style="display:flex;align-items:center;gap:0.45rem;grid-column:1/-1;">
                                <input id="is_default" type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }}>
                                <label for="is_default">{{ $t('تعيين كعنوان افتراضي لهذا النوع', 'Set as default address for this type') }}</label>
                            </div>
                            <div style="grid-column:1/-1;">
                                <button type="submit" id="address_submit_btn" class="btn-primary-brand">{{ $t('حفظ العنوان', 'Save Address') }}</button>
                            </div>
                        </form>
                    </div>
                </details>
            </article>

            <article class="surface-card" style="padding:1rem;">
                <div class="section-head" style="margin-bottom:0.7rem;">
                    <div>
                        <h3 style="margin:0;font-size:1.05rem;">{{ $t('آخر الطلبات', 'Recent Orders') }}</h3>
                    </div>
                    <a href="{{ route('account.orders.index') }}" class="btn-muted-brand">{{ $t('عرض الكل', 'View all') }}</a>
                </div>

                @if($recentOrders->isEmpty())
                    <p class="meta-note">{{ $t('لم تقم بأي طلبات بعد.', 'You have not placed any orders yet.') }}</p>
                @else
                    <div class="table-wrap">
                        <table class="data-table" style="min-width:640px;">
                            <thead>
                                <tr>
                                    <th>{{ $t('الطلب', 'Order') }}</th>
                                    <th>{{ $t('التاريخ', 'Date') }}</th>
                                    <th>{{ $t('العناصر', 'Items') }}</th>
                                    <th>{{ $t('الإجمالي', 'Total') }}</th>
                                    <th>{{ $t('الحالة', 'Status') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $recentOrder)
                                    <tr>
                                        <td>{{ $recentOrder->order_number ?? ('#'.$recentOrder->id) }}</td>
                                        <td>{{ $recentOrder->created_at->format('M d, Y') }}</td>
                                        <td>{{ $recentOrder->items_count }}</td>
                                        <td>{{ \App\Support\Money::egp((float) $recentOrder->total_amount) }}</td>
                                        <td><span class="status-pill {{ $recentOrder->status }}">{{ \App\Models\Order::statusLabel($recentOrder->status) }}</span></td>
                                        <td><a href="{{ route('account.orders.show', $recentOrder) }}" style="color:var(--brand-primary);font-weight:700;">{{ $t('عرض', 'View') }}</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>
        </section>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBtns = document.querySelectorAll('.edit-address-btn');
    const form = document.getElementById('address_form');
    if (!form) return;
    
    const formMethod = document.getElementById('address_form_method');
    const formTitle = document.getElementById('address_form_title');
    const cancelBtn = document.getElementById('cancel_edit_btn');
    const submitBtnText = document.getElementById('address_submit_btn');

    const defaultAction = form.action;
    const tAddNew = "{{ $t('إضافة عنوان جديد', 'Add New Address') }}";
    const tEdit = "{{ $t('تعديل العنوان', 'Edit Address') }}";
    const tSave = "{{ $t('حفظ العنوان', 'Save Address') }}";
    const tUpdate = "{{ $t('تحديث العنوان', 'Update Address') }}";

    function fillForm(data) {
        Object.keys(data).forEach(key => {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) {
                if (input.type === 'checkbox') {
                    input.checked = data[key] === '1';
                } else {
                    input.value = data[key] || '';
                }
            }
        });
    }

    function resetForm() {
        form.reset();
        form.action = defaultAction;
        formMethod.value = 'POST';
        formTitle.textContent = "+ " + tAddNew;
        submitBtnText.textContent = tSave;
        cancelBtn.style.display = 'none';
        
        // Ensure defaults are restored if reset() clears them entirely
        form.querySelector('[name="type"]').value = 'shipping';
        form.querySelector('[name="is_default"]').checked = false;
        
        // Close the details container if needed
        const container = document.getElementById('address_form_container');
        if (container) container.open = false;
    }

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const data = this.dataset;
            fillForm(data);
            form.action = data.updateUrl;
            formMethod.value = 'PUT';
            formTitle.textContent = tEdit;
            submitBtnText.textContent = tUpdate;
            cancelBtn.style.display = 'inline-block';
            
            const container = document.getElementById('address_form_container');
            if (container) container.open = true;
            
            container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    cancelBtn.addEventListener('click', resetForm);
});
</script>
@endsection

