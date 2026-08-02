@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'Checkout - MarketHub' : 'إتمام الطلب - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="container-xl">
    <div class="section-head">
        <div>
            <h2>{{ $t('إتمام الطلب بأمان', 'Secure Checkout') }}</h2>
            <p>{{ $t('اختر عنوانًا محفوظًا أو أضف عنوانًا جديدًا لإرسال طلبك.', 'Choose a saved address or add a new one to place your order.') }}</p>
        </div>
    </div>

    @php
        $selectedShippingAddressId = old('shipping_saved_address_id', optional($shippingAddresses->firstWhere('is_default', true))->id);
        $selectedBillingAddressId = old('billing_saved_address_id', optional($billingAddresses->firstWhere('is_default', true))->id);
    @endphp

    @if($addresses->isNotEmpty())
        <article class="surface-card" style="padding:1rem;margin-bottom:1rem;">
            <strong>{{ $t('العناوين المحفوظة:', 'Saved addresses:') }}</strong>
            <div class="meta-note" style="margin-top:0.35rem;">
                {{ $t('لديك', 'You have') }} {{ $addresses->count() }} {{ $t('عنوان محفوظ في حسابك. يمكنك اختيار أي عنوان مباشرة مثل المتاجر الكبيرة.', 'saved address(es) in your account. You can pick any address directly.') }}
            </div>
        </article>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST" class="cart-grid">
        @csrf

        <section style="display:grid;gap:1rem;">
            <article class="surface-card" style="padding:1rem;">
                <h3 style="margin-top:0;">{{ $t('بيانات الشحن', 'Shipping Information') }}</h3>

                @if($shippingAddresses->isNotEmpty())
                    <div class="saved-address-grid">
                        <label class="saved-address-option">
                            <input type="radio" name="shipping_saved_address_id" value="" {{ empty($selectedShippingAddressId) ? 'checked' : '' }}>
                            <div>
                                <strong>{{ $t('استخدام عنوان شحن جديد', 'Use a new shipping address') }}</strong>
                                <div class="meta-note">{{ $t('املأ الحقول بالأسفل بعنوان مختلف.', 'Fill the fields below to enter a different address.') }}</div>
                            </div>
                        </label>

                        @foreach($shippingAddresses as $savedAddress)
                            <label class="saved-address-option">
                                <input type="radio" name="shipping_saved_address_id" value="{{ $savedAddress->id }}" {{ (string) $selectedShippingAddressId === (string) $savedAddress->id ? 'checked' : '' }}>
                                <div>
                                    <strong>{{ $savedAddress->full_name }}</strong>
                                    @if($savedAddress->is_default)
                                        <span class="status-pill completed" style="margin-inline-start:0.35rem;">{{ $t('افتراضي', 'Default') }}</span>
                                    @endif
                                    <details style="margin-top:0.4rem;">
                                        <summary style="cursor:pointer;font-size:0.85rem;color:var(--brand-primary);font-weight:600;">{{ $t('التفاصيل', 'Details') }}</summary>
                                        <div style="padding-top:0.3rem;">
                                            <div class="meta-note">{{ $savedAddress->phone }}</div>
                                            <div class="meta-note">{{ $savedAddress->address_line_1 }} {{ $savedAddress->address_line_2 }}</div>
                                            <div class="meta-note">{{ $savedAddress->city }} - {{ $savedAddress->state }} - {{ $savedAddress->postal_code }} - {{ $savedAddress->country }}</div>
                                        </div>
                                    </details>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif

                <div id="shipping_new_address_form">
                    <div class="meta-note" style="margin-bottom:0.75rem;">
                        {{ $t('إذا اخترت عنوانًا محفوظًا سيتم استخدامه للطلب، ويمكنك أيضًا إدخال عنوان جديد من الحقول التالية.', 'If you select a saved address, it will be used for this order. You can also enter a new one below.') }}
                    </div>

                    <div class="grid-2">
                        <div>
                            <label class="label" for="shipping_full_name">{{ $t('الاسم الكامل', 'Full name') }}</label>
                            <input id="shipping_full_name" name="shipping_full_name" class="field" value="{{ old('shipping_full_name', auth()->user()->name) }}">
                        </div>
                        <div>
                            <label class="label" for="shipping_phone">{{ $t('رقم الهاتف', 'Phone') }}</label>
                            <input id="shipping_phone" name="shipping_phone" class="field" value="{{ old('shipping_phone') }}">
                        </div>
                        <div>
                            <label class="label" for="shipping_address_line_1">{{ $t('العنوان 1', 'Address line 1') }}</label>
                            <input id="shipping_address_line_1" name="shipping_address_line_1" class="field" value="{{ old('shipping_address_line_1') }}">
                        </div>
                        <div>
                            <label class="label" for="shipping_address_line_2">{{ $t('العنوان 2', 'Address line 2') }}</label>
                            <input id="shipping_address_line_2" name="shipping_address_line_2" class="field" value="{{ old('shipping_address_line_2') }}">
                        </div>
                        <div>
                            <label class="label" for="shipping_city">{{ $t('المدينة', 'City') }}</label>
                            <input id="shipping_city" name="shipping_city" class="field" value="{{ old('shipping_city') }}">
                        </div>
                        <div>
                            <label class="label" for="shipping_state">{{ $t('الحي', 'District') }}</label>
                            <input id="shipping_state" name="shipping_state" class="field" value="{{ old('shipping_state') }}">
                        </div>
                        <div>
                            <label class="label" for="shipping_postal_code">{{ $t('الرمز البريدي', 'Postal code') }}</label>
                            <input id="shipping_postal_code" name="shipping_postal_code" class="field" value="{{ old('shipping_postal_code') }}">
                        </div>
                        <div>
                            <label class="label" for="shipping_country">{{ $t('الدولة', 'Country') }}</label>
                            <input id="shipping_country" name="shipping_country" class="field" value="{{ old('shipping_country', $t('مصر', 'Egypt')) }}">
                        </div>
                    </div>

                    <label style="display:flex;align-items:center;gap:0.45rem;margin-top:0.8rem;">
                        <input type="checkbox" name="save_shipping_address" value="1" {{ old('save_shipping_address', '1') ? 'checked' : '' }}>
                        <span>{{ $t('حفظ عنوان الشحن في الحساب', 'Save shipping address to my account') }}</span>
                    </label>
                </div>
            </article>

            <article class="surface-card" style="padding:1rem;">
                <h3 style="margin-top:0;">{{ $t('بيانات الفاتورة', 'Billing Information') }}</h3>
                <label style="display:flex;align-items:center;gap:0.45rem;margin-bottom:0.8rem;">
                    <input type="checkbox" id="billing_same_as_shipping" name="billing_same_as_shipping" value="1" {{ old('billing_same_as_shipping', '1') ? 'checked' : '' }}>
                    <span>{{ $t('عنوان الفاتورة هو نفس عنوان الشحن', 'Billing address is the same as shipping') }}</span>
                </label>

                <div id="billing_details_section">
                    @if($billingAddresses->isNotEmpty())
                        <div class="saved-address-grid">
                            <label class="saved-address-option">
                                <input type="radio" name="billing_saved_address_id" value="" {{ empty($selectedBillingAddressId) ? 'checked' : '' }}>
                                <div>
                                    <strong>{{ $t('استخدام عنوان فاتورة جديد', 'Use a new billing address') }}</strong>
                                    <div class="meta-note">{{ $t('املأ الحقول بالأسفل بعنوان جديد.', 'Fill the fields below to use a new billing address.') }}</div>
                                </div>
                            </label>

                            @foreach($billingAddresses as $savedAddress)
                                <label class="saved-address-option">
                                    <input type="radio" name="billing_saved_address_id" value="{{ $savedAddress->id }}" {{ (string) $selectedBillingAddressId === (string) $savedAddress->id ? 'checked' : '' }}>
                                    <div>
                                        <strong>{{ $savedAddress->full_name }}</strong>
                                        @if($savedAddress->is_default)
                                            <span class="status-pill completed" style="margin-inline-start:0.35rem;">{{ $t('افتراضي', 'Default') }}</span>
                                        @endif
                                        <details style="margin-top:0.4rem;">
                                            <summary style="cursor:pointer;font-size:0.85rem;color:var(--brand-primary);font-weight:600;">{{ $t('التفاصيل', 'Details') }}</summary>
                                            <div style="padding-top:0.3rem;">
                                                <div class="meta-note">{{ $savedAddress->phone }}</div>
                                                <div class="meta-note">{{ $savedAddress->address_line_1 }} {{ $savedAddress->address_line_2 }}</div>
                                                <div class="meta-note">{{ $savedAddress->city }} - {{ $savedAddress->state }} - {{ $savedAddress->postal_code }} - {{ $savedAddress->country }}</div>
                                            </div>
                                        </details>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <div id="billing_new_address_form">
                        <div class="meta-note" style="margin-bottom:0.75rem;">
                            {{ $t('يمكنك اختيار عنوان فاتورة محفوظ أو إدخال عنوان جديد يدويًا.', 'You can select a saved billing address or enter a new one manually.') }}
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label" for="billing_full_name">{{ $t('الاسم الكامل', 'Full name') }}</label>
                                <input id="billing_full_name" name="billing_full_name" class="field" value="{{ old('billing_full_name') }}">
                            </div>
                            <div>
                                <label class="label" for="billing_phone">{{ $t('رقم الهاتف', 'Phone') }}</label>
                                <input id="billing_phone" name="billing_phone" class="field" value="{{ old('billing_phone') }}">
                            </div>
                            <div>
                                <label class="label" for="billing_address_line_1">{{ $t('العنوان 1', 'Address line 1') }}</label>
                                <input id="billing_address_line_1" name="billing_address_line_1" class="field" value="{{ old('billing_address_line_1') }}">
                            </div>
                            <div>
                                <label class="label" for="billing_address_line_2">{{ $t('العنوان 2', 'Address line 2') }}</label>
                                <input id="billing_address_line_2" name="billing_address_line_2" class="field" value="{{ old('billing_address_line_2') }}">
                            </div>
                            <div>
                                <label class="label" for="billing_city">{{ $t('المدينة', 'City') }}</label>
                                <input id="billing_city" name="billing_city" class="field" value="{{ old('billing_city') }}">
                            </div>
                            <div>
                                <label class="label" for="billing_state">{{ $t('الحي', 'District') }}</label>
                                <input id="billing_state" name="billing_state" class="field" value="{{ old('billing_state') }}">
                            </div>
                            <div>
                                <label class="label" for="billing_postal_code">{{ $t('الرمز البريدي', 'Postal code') }}</label>
                                <input id="billing_postal_code" name="billing_postal_code" class="field" value="{{ old('billing_postal_code') }}">
                            </div>
                            <div>
                                <label class="label" for="billing_country">{{ $t('الدولة', 'Country') }}</label>
                                <input id="billing_country" name="billing_country" class="field" value="{{ old('billing_country', $t('مصر', 'Egypt')) }}">
                            </div>
                        </div>

                        <label style="display:flex;align-items:center;gap:0.45rem;margin-top:0.8rem;">
                            <input type="checkbox" name="save_billing_address" value="1" {{ old('save_billing_address', '1') ? 'checked' : '' }}>
                            <span>{{ $t('حفظ عنوان الفاتورة في الحساب', 'Save billing address to my account') }}</span>
                        </label>
                    </div>
                </div>
            </article>

            <article class="surface-card" style="padding:1rem;">
                <h3 style="margin-top:0;">{{ $t('الدفع وملاحظات الطلب', 'Payment & Notes') }}</h3>
                <div class="grid-2">
                    <div>
                        <label class="label" for="payment_method">{{ $t('طريقة الدفع', 'Payment method') }}</label>
                        <select id="payment_method" name="payment_method" class="select">
                            <option value="cod" @selected(old('payment_method', 'cod') === 'cod')>{{ $t('الدفع عند الاستلام', 'Cash on delivery') }}</option>
                            <option value="card" @selected(old('payment_method') === 'card')>{{ $t('بطاقة ائتمان / خصم مباشر', 'Credit/Debit Card') }}</option>
                            <option value="vodafone_cash" @selected(old('payment_method') === 'vodafone_cash')>{{ $t('فودافون كاش', 'Vodafone Cash') }}</option>
                            <option value="instapay" @selected(old('payment_method') === 'instapay')>{{ $t('انستا باي', 'InstaPay') }}</option>
                            <option value="paypal" @selected(old('payment_method') === 'paypal')>{{ $t('باي بال', 'PayPal') }}</option>
                        </select>
                    </div>
                </div>

                <div id="payment_details_card" class="payment-details-form" style="display:none; margin-top:1rem; padding:1.25rem; border:1px solid var(--brand-border); border-radius:12px; background:var(--surface-layer-1);">
                    <h4 style="margin-top:0; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;"><i class="bi bi-credit-card"></i> {{ $t('بيانات البطاقة', 'Card Details') }}</h4>
                    <div class="grid-2">
                        <div style="grid-column: span 2;">
                            <label class="label">{{ $t('رقم البطاقة', 'Card Number') }}</label>
                            <input type="text" class="field" placeholder="0000 0000 0000 0000" maxlength="19">
                        </div>
                        <div>
                            <label class="label">{{ $t('تاريخ الانتهاء', 'Expiry Date') }}</label>
                            <input type="text" class="field" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div>
                            <label class="label">{{ $t('رمز الأمان', 'CVV') }}</label>
                            <input type="text" class="field" placeholder="123" maxlength="4">
                        </div>
                        <div style="grid-column: span 2;">
                            <label class="label">{{ $t('الاسم على البطاقة', 'Name on Card') }}</label>
                            <input type="text" class="field" placeholder="{{ $t('الاسم الكامل كما هو مطبوع', 'Full Name as printed') }}">
                        </div>
                    </div>
                </div>

                <div id="payment_details_vodafone_cash" class="payment-details-form" style="display:none; margin-top:1rem; padding:1.25rem; border:1px solid var(--brand-border); border-radius:12px; background:var(--surface-layer-1);">
                    <h4 style="margin-top:0; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem; color:#E60000;"><i class="bi bi-phone"></i> {{ $t('الدفع عبر فودافون كاش', 'Vodafone Cash Payment') }}</h4>
                    <div>
                        <label class="label">{{ $t('رقم الموبايل المسجل', 'Registered Mobile Number') }}</label>
                        <input type="text" class="field" placeholder="010xxxxxxxx" maxlength="11">
                        <div class="meta-note" style="margin-top:0.4rem;">{{ $t('سيصلك إشعار على هاتفك لتأكيد الدفع عبر محفظة فودافون كاش.', 'You will receive a notification on your phone to confirm payment via your Vodafone Cash wallet.') }}</div>
                    </div>
                </div>

                <div id="payment_details_instapay" class="payment-details-form" style="display:none; margin-top:1rem; padding:1.25rem; border:1px solid var(--brand-border); border-radius:12px; background:var(--surface-layer-1);">
                    <h4 style="margin-top:0; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem; color:#6B21A8;"><i class="bi bi-lightning-charge"></i> {{ $t('الدفع اللحظي (InstaPay)', 'InstaPay Payment') }}</h4>
                    <div>
                        <label class="label">{{ $t('عنوان الدفع اللحظي (IPA) أو رقم الموبايل', 'IPA Address or Mobile Number') }}</label>
                        <input type="text" class="field" placeholder="username@instapay">
                        <div class="meta-note" style="margin-top:0.4rem;">{{ $t('تأكد من إدخال العنوان الخاص بك بشكل صحيح ليتم إرسال طلب الدفع.', 'Make sure to enter your address correctly so the payment request can be sent.') }}</div>
                    </div>
                </div>

                <div id="payment_details_paypal" class="payment-details-form" style="display:none; margin-top:1rem; padding:1.25rem; border:1px solid var(--brand-border); border-radius:12px; background:var(--surface-layer-1);">
                    <div style="text-align:center; padding:1rem 0;">
                        <i class="bi bi-paypal" style="font-size:2.5rem; color:#00457C;"></i>
                        <h4 style="margin-top:0.5rem; margin-bottom:0.25rem;">{{ $t('الدفع الآمن عبر باي بال', 'Secure Payment via PayPal') }}</h4>
                        <p class="meta-note" style="margin:0;">{{ $t('بعد تأكيد الطلب، سيتم تحويلك مباشرة لموقع PayPal لإتمام عملية الدفع بأمان.', 'After placing the order, you will be redirected securely to PayPal to complete your payment.') }}</p>
                    </div>

                <div style="margin-top:0.7rem;">
                    <label class="label" for="notes">{{ $t('ملاحظات الطلب', 'Order notes') }}</label>
                    <textarea id="notes" name="notes" class="textarea" rows="4" placeholder="{{ $t('مثال: الدور، الشقة، أقرب معلم، وقت مناسب للتسليم...', 'Example: floor, apartment, nearest landmark, preferred delivery time...') }}">{{ old('notes') }}</textarea>
                </div>
            </article>
        </section>

        <aside class="surface-card" style="padding:1rem;height:fit-content;">
            <h3 style="margin-top:0;">{{ $t('مراجعة الطلب', 'Order Review') }}</h3>
            <div style="display:grid;gap:0.55rem;max-height:360px;overflow:auto;padding-right:0.2rem;">
                @foreach($items as $item)
                    @php
                        $product = $item->product;
                        $img = null;
                        if ($product) {
                            if (!empty($product->featured_image_url)) $img = $product->featured_image_url;
                            elseif (!empty($product->primary_image)) $img = str_starts_with($product->primary_image, 'http') ? $product->primary_image : asset('storage/'.$product->primary_image);
                        }
                    @endphp
                    <div style="display:flex;align-items:center;gap:0.6rem;padding:0.4rem 0;">
                        @if($img)
                            <img src="{{ $img }}" alt="{{ $product->name }}" style="width:40px;height:40px;object-fit:cover;border-radius:6px;border:1px solid var(--brand-border);">
                        @else
                            <div style="width:40px;height:40px;border-radius:6px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:1.2rem;"><i class="bi bi-image"></i></div>
                        @endif
                        <div style="flex:1;">
                            <span style="font-size:0.9rem;display:block;">{{ $item->product->name }}</span>
                            <span style="font-size:0.8rem;color:var(--text-muted);">الكمية: {{ $item->quantity }}</span>
                        </div>
                        <strong style="font-size:0.95rem;">{{ \App\Support\Money::egp((float) ($item->price * $item->quantity)) }}</strong>
                    </div>
                @endforeach
            </div>

            <hr style="border:none;border-top:1px solid var(--brand-border);margin:0.85rem 0;">

            <div style="margin-bottom: 1rem;">
                <label class="label" for="coupon_code">{{ $t('كوبون الخصم', 'Discount Coupon') }}</label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" id="coupon_code" name="coupon_code" class="field" placeholder="{{ $t('أدخل الكوبون هنا', 'Enter coupon here') }}" value="{{ old('coupon_code') }}">
                    <button type="button" id="apply_coupon_btn" class="btn-muted-brand" style="white-space: nowrap;">{{ $t('تطبيق', 'Apply') }}</button>
                </div>
                <div id="coupon_message" style="margin-top: 0.5rem; font-size: 0.85rem;"></div>
            </div>

            <div style="display:grid;gap:0.45rem;">
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الإجمالي الفرعي', 'Subtotal') }}</span><strong>{{ \App\Support\Money::egp($summary['subtotal']) }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الشحن', 'Shipping') }}</span><strong>{{ \App\Support\Money::egp($summary['shipping']) }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الضريبة', 'Tax') }}</span><strong>{{ \App\Support\Money::egp($summary['tax']) }}</strong></div>
                <div id="discount_row" style="display:none;justify-content:space-between;color:var(--brand-primary);"><span class="meta-note" style="color:inherit;">{{ $t('الخصم', 'Discount') }}</span><strong id="discount_amount">0.00</strong></div>
                <div style="display:flex;justify-content:space-between;font-size:1.03rem;"><span>{{ $t('الإجمالي', 'Total') }}</span><strong id="final_total_amount">{{ \App\Support\Money::egp($summary['total']) }}</strong></div>
            </div>

            <button class="btn-accent-brand" style="display:block;width:100%;margin-top:0.9rem;">{{ $t('تأكيد الطلب', 'Place Order') }}</button>
            <a href="{{ route('cart.index') }}" class="btn-muted-brand" style="display:block;text-align:center;margin-top:0.6rem;">{{ $t('الرجوع إلى السلة', 'Back to Cart') }}</a>
        </aside>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Shipping logic
    const shippingRadios = document.querySelectorAll('input[name="shipping_saved_address_id"]');
    const shippingNewAddressForm = document.getElementById('shipping_new_address_form');

    function toggleShippingForm() {
        if (!shippingNewAddressForm || shippingRadios.length === 0) return;
        const selectedRadio = document.querySelector('input[name="shipping_saved_address_id"]:checked');
        if (selectedRadio && selectedRadio.value === '') {
            shippingNewAddressForm.style.display = 'block';
        } else {
            shippingNewAddressForm.style.display = 'none';
        }
    }

    shippingRadios.forEach(radio => {
        radio.addEventListener('change', toggleShippingForm);
    });
    toggleShippingForm();

    // Billing logic
    const billingSameAsShippingCheckbox = document.getElementById('billing_same_as_shipping');
    const billingDetailsSection = document.getElementById('billing_details_section');
    
    function toggleBillingDetails() {
        if (!billingSameAsShippingCheckbox || !billingDetailsSection) return;
        if (billingSameAsShippingCheckbox.checked) {
            billingDetailsSection.style.display = 'none';
        } else {
            billingDetailsSection.style.display = 'block';
            toggleBillingForm(); // update the inner form visibility when section becomes visible
        }
    }

    if (billingSameAsShippingCheckbox) {
        billingSameAsShippingCheckbox.addEventListener('change', toggleBillingDetails);
    }

    const billingRadios = document.querySelectorAll('input[name="billing_saved_address_id"]');
    const billingNewAddressForm = document.getElementById('billing_new_address_form');

    function toggleBillingForm() {
        if (!billingNewAddressForm || billingRadios.length === 0) return;
        const selectedRadio = document.querySelector('input[name="billing_saved_address_id"]:checked');
        if (selectedRadio && selectedRadio.value === '') {
            billingNewAddressForm.style.display = 'block';
        } else {
            billingNewAddressForm.style.display = 'none';
        }
    }

    billingRadios.forEach(radio => {
        radio.addEventListener('change', toggleBillingForm);
    });

    toggleBillingDetails();

    // Payment method logic
    const paymentSelect = document.getElementById('payment_method');
    const paymentForms = document.querySelectorAll('.payment-details-form');
    
    function togglePaymentForms() {
        if (!paymentSelect) return;
        paymentForms.forEach(f => f.style.display = 'none');
        
        const val = paymentSelect.value;
        const formId = val === 'card' ? 'payment_details_card' : 
                       val === 'vodafone_cash' ? 'payment_details_vodafone_cash' : 
                       val === 'instapay' ? 'payment_details_instapay' : 
                       val === 'paypal' ? 'payment_details_paypal' : '';
                       
        if (formId) {
            const form = document.getElementById(formId);
            if (form) form.style.display = 'block';
        }
    }

    if (paymentSelect) {
        paymentSelect.addEventListener('change', togglePaymentForms);
        togglePaymentForms();
    }

    // Coupon logic
    const applyCouponBtn = document.getElementById('apply_coupon_btn');
    const couponInput = document.getElementById('coupon_code');
    const couponMessage = document.getElementById('coupon_message');
    const discountRow = document.getElementById('discount_row');
    const discountAmount = document.getElementById('discount_amount');
    const finalTotalAmount = document.getElementById('final_total_amount');

    if (applyCouponBtn) {
        applyCouponBtn.addEventListener('click', function() {
            const code = couponInput.value.trim();
            if (!code) {
                couponMessage.textContent = '{{ $t("الرجاء إدخال كود الكوبون", "Please enter a coupon code") }}';
                couponMessage.style.color = 'red';
                return;
            }

            applyCouponBtn.disabled = true;
            couponMessage.textContent = '...';
            couponMessage.style.color = 'var(--text-muted)';

            fetch('{{ route("checkout.apply-coupon") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ coupon_code: code })
            })
            .then(res => res.json())
            .then(data => {
                applyCouponBtn.disabled = false;
                if (data.success) {
                    couponMessage.textContent = data.message;
                    couponMessage.style.color = 'green';
                    discountRow.style.display = 'flex';
                    discountAmount.textContent = '- EGP ' + data.discount;
                    finalTotalAmount.textContent = 'EGP ' + data.new_total;
                } else {
                    couponMessage.textContent = data.message || '{{ $t("كوبون غير صالح", "Invalid coupon") }}';
                    couponMessage.style.color = 'red';
                    discountRow.style.display = 'none';
                    finalTotalAmount.textContent = '{{ \App\Support\Money::egp($summary["total"]) }}';
                }
            })
            .catch(err => {
                applyCouponBtn.disabled = false;
                couponMessage.textContent = '{{ $t("حدث خطأ، يرجى المحاولة مرة أخرى", "An error occurred, please try again") }}';
                couponMessage.style.color = 'red';
            });
        });
    }
});
</script>
@endsection
