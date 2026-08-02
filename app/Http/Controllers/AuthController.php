<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            $target = ($user->isAdmin() || $user->isManager()) ? '/admin' : '/';

            return redirect($target);
        }

        return view('auth.login');
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            $target = ($user->isAdmin() || $user->isManager()) ? '/admin' : '/';

            return redirect($target);
        }

        // Validation handled by RegisterRequest
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'user',
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => app()->getLocale() === 'en'
                    ? 'The provided credentials do not match our records.'
                    : 'بيانات الدخول غير صحيحة.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // For normal users, always redirect to home, never use intended()
        if (!$user->isAdmin() && !$user->isManager()) {
            return redirect('/');
        }

        // For admin/manager, check intended URL but don't allow normal user access
        $intended = session()->get('url.intended');
        if ($intended && str_starts_with($intended, '/admin')) {
            return redirect('/admin');
        }

        return redirect()->intended('/admin');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
