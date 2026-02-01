<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class UserAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('frontend.login');
    }

    public function login(Request $request)
    {
        // Rate limiting untuk mencegah brute force
        $this->throttle($request);

        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Clear rate limiting setelah login berhasil
            $this->clearLoginAttempts($request);

            // Set flash message untuk sweetalert
            session()->flash('success', 'Login berhasil! Selamat datang kembali.');

            // Redirect ke home frontend atau dashboard user
            return redirect()->intended(route('home'));
        }

        // Increment login attempts
        $this->incrementLoginAttempts($request);

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('frontend.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        session()->flash('success', 'Registrasi berhasil! Selamat bergabung dengan E-Tiket Event.');

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        session()->flash('success', 'Anda telah berhasil logout.');

        return redirect()->route('home');
    }

    /**
     * Throttle login attempts
     */
    protected function throttle(Request $request)
    {
        $key = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => __('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }
    }

    /**
     * Get the throttle key for the given request.
     */
    protected function throttleKey(Request $request): string
    {
        return strtolower($request->input('email')).'|'.$request->ip();
    }

    /**
     * Increment the login attempts for the user.
     */
    protected function incrementLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);

        RateLimiter::hit($key, 60); // 1 minute
    }

    /**
     * Clear the login attempts for the user.
     */
    protected function clearLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);

        RateLimiter::clear($key);
    }
}