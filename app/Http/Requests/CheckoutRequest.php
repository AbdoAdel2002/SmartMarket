<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $billingSameAsShipping = $this->boolean('billing_same_as_shipping');
        $requiresShippingForm = ! $this->filled('shipping_saved_address_id');
        $requiresBillingForm = ! $billingSameAsShipping && ! $this->filled('billing_saved_address_id');

        return [
            'shipping_saved_address_id' => [
                'nullable',
                'integer',
                Rule::exists('addresses', 'id')->where(fn ($query) => $query
                    ->where('user_id', $this->user()->id)
                    ->where('type', 'shipping')
                    ->where('save_for_later', true)),
            ],
            'shipping_full_name' => [Rule::requiredIf($requiresShippingForm), 'nullable', 'string', 'max:255'],
            'shipping_phone' => ['nullable', 'string', 'max:50'],
            'shipping_address_line_1' => [Rule::requiredIf($requiresShippingForm), 'nullable', 'string', 'max:255'],
            'shipping_address_line_2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => [Rule::requiredIf($requiresShippingForm), 'nullable', 'string', 'max:120'],
            'shipping_state' => [Rule::requiredIf($requiresShippingForm), 'nullable', 'string', 'max:120'],
            'shipping_postal_code' => [Rule::requiredIf($requiresShippingForm), 'nullable', 'string', 'max:40'],
            'shipping_country' => [Rule::requiredIf($requiresShippingForm), 'nullable', 'string', 'max:120'],
            'billing_same_as_shipping' => ['nullable', 'boolean'],
            'billing_saved_address_id' => [
                'nullable',
                'integer',
                Rule::exists('addresses', 'id')->where(fn ($query) => $query
                    ->where('user_id', $this->user()->id)
                    ->where('type', 'billing')
                    ->where('save_for_later', true)),
            ],
            'billing_full_name' => [Rule::requiredIf($requiresBillingForm), 'nullable', 'string', 'max:255'],
            'billing_phone' => ['nullable', 'string', 'max:50'],
            'billing_address_line_1' => [Rule::requiredIf($requiresBillingForm), 'nullable', 'string', 'max:255'],
            'billing_address_line_2' => ['nullable', 'string', 'max:255'],
            'billing_city' => [Rule::requiredIf($requiresBillingForm), 'nullable', 'string', 'max:120'],
            'billing_state' => [Rule::requiredIf($requiresBillingForm), 'nullable', 'string', 'max:120'],
            'billing_postal_code' => [Rule::requiredIf($requiresBillingForm), 'nullable', 'string', 'max:40'],
            'billing_country' => [Rule::requiredIf($requiresBillingForm), 'nullable', 'string', 'max:120'],
            'save_shipping_address' => ['nullable', 'boolean'],
            'save_billing_address' => ['nullable', 'boolean'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', 'in:cod,card,bank_transfer'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
