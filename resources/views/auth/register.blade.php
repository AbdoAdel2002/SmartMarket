@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'Register - MarketHub' : 'إنشاء حساب - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp

<div class="auth-page">
    <div class="auth-card" style="max-width: 480px;">
        <div class="auth-header">
            <a href="{{ route('home') }}" class="auth-logo">
                <i class="bi bi-bag-heart-fill"></i>
                Market<strong>Hub</strong>
            </a>
            <h1 class="text-display">{{ $t('إنشاء حساب جديد', 'Create Account') }}</h1>
            <p class="text-body" style="color: var(--text-secondary);">{{ $t('انضم إلى MarketHub للطلب وتتبع الشحنات وحفظ المفضلة.', 'Join MarketHub to order, track shipments, and save favorites.') }}</p>
        </div>

        <form action="{{ route('register.submit') }}" method="POST" class="auth-form">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">{{ $t('الاسم الكامل', 'Full name') }}</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    class="form-input"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="{{ $t('الاسم بالكامل', 'Full name') }}"
                >
                @error('name')
                    <span class="form-error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">{{ $t('البريد الإلكتروني', 'Email address') }}</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    class="form-input"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="{{ $t('example@email.com', 'example@email.com') }}"
                >
                @error('email')
                    <span class="form-error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">{{ $t('كلمة المرور', 'Password') }}</label>
                <div class="password-input-wrapper">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-input"
                        required
                        autocomplete="new-password"
                        placeholder="{{ $t('8+ أحرف', '8+ characters') }}"
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('password')" aria-label="{{ $t('إظهار/إخفاء كلمة المرور', 'Show/Hide password') }}">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password')
                    <span class="form-error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">{{ $t('تأكيد كلمة المرور', 'Confirm password') }}</label>
                <div class="password-input-wrapper">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-input"
                        required
                        autocomplete="new-password"
                        placeholder="{{ $t('أعد إدخال كلمة المرور', 'Re-enter password') }}"
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')" aria-label="{{ $t('إظهار/إخفاء كلمة المرور', 'Show/Hide password') }}">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <span class="form-error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="bi bi-person-plus"></i>
                {{ $t('إنشاء الحساب', 'Create Account') }}
            </button>
        </form>

        <div class="auth-footer">
            <p class="text-body">{{ $t('لديك حساب بالفعل؟', 'Already registered?') }} <a href="{{ route('login') }}" class="text-link">{{ $t('تسجيل الدخول', 'Sign In') }}</a></p>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

<style>
.auth-page {
    min-height: calc(100vh - 180px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
}

.auth-card {
    width: 100%;
    max-width: 480px;
    background: var(--surface-layer-0);
    border: 1px solid var(--brand-border);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 12px 48px rgba(31, 47, 86, 0.1);
}

.auth-header {
    text-align: center;
    margin-bottom: 1.75rem;
}

.auth-logo {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    font-family: 'Sora', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--brand-primary);
    margin-bottom: 1.25rem;
}

.auth-logo i {
    font-size: 1.5rem;
}

.auth-header h1 {
    margin: 0 0 0.5rem;
}

.auth-form {
    display: flex;
    flex-direction: column;
    gap: 1.125rem;
}

.form-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.checkbox-label {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.checkbox-label input[type="checkbox"] {
    display: none;
}

.checkbox-custom {
    width: 18px;
    height: 18px;
    border: 2px solid var(--brand-border);
    border-radius: 4px;
    transition: all 0.15s ease;
    position: relative;
}

.checkbox-label input:checked + .checkbox-custom {
    background: var(--brand-primary);
    border-color: var(--brand-primary);
}

.checkbox-label input:checked + .checkbox-custom::after {
    content: '';
    position: absolute;
    top: 2px;
    left: 5px;
    width: 5px;
    height: 9px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.text-link {
    color: var(--brand-primary);
    font-weight: 600;
    font-size: 0.875rem;
    transition: color 0.15s ease;
}

.text-link:hover {
    color: var(--brand-primary-hover);
}

.password-input-wrapper {
    position: relative;
}

.password-input-wrapper .form-input {
    padding-right: 2.75rem;
}

[dir="rtl"] .password-input-wrapper .form-input {
    padding-right: 0.85rem;
    padding-left: 2.75rem;
}

.password-toggle {
    position: absolute;
    right: 0.875rem;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: var(--text-muted);
    cursor: pointer;
    padding: 0.25rem;
    transition: color 0.15s ease;
}

[dir="rtl"] .password-toggle {
    right: auto;
    left: 0.875rem;
}

.password-toggle:hover {
    color: var(--text-primary);
}

.auth-footer {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--brand-border);
    text-align: center;
}

@media (max-width: 480px) {
    .auth-card {
        padding: 1.5rem;
        border-radius: 16px;
    }

    .form-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }
}
</style>
@endsection