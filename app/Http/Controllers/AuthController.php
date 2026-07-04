<?php

namespace App\Http\Controllers;

use App\Models\AcUser;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (auth()->check()) {
            return redirect()->intended($this->redirectFor(auth()->user()));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $key = 'login.'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'login' => "Too many login attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $login = $request->input('login');
        $user = AcUser::where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            RateLimiter::hit($key, 60);

            AuditLogService::log('login_failed', 'auth', null, ['login' => $login]);

            throw ValidationException::withMessages([
                'login' => 'Invalid credentials.',
            ]);
        }

        if ($user->status !== 'active') {
            throw ValidationException::withMessages([
                'login' => 'Your account is '.$user->status.'. Contact your barangay administrator.',
            ]);
        }

        RateLimiter::clear($key);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $user->update(['last_login' => now()]);
        AuditLogService::log('login_success', 'auth', $user->barangay_id);

        return redirect()->intended($this->redirectFor($user));
    }

    public function logout(Request $request)
    {
        AuditLogService::log('logout', 'auth', auth()->user()?->barangay_id);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectFor(AcUser $user): string
    {
        if ($user->isAdmin()) {
            return route('admin.dashboard');
        }

        if ($user->isHealthWorker()) {
            return route('healthworker.dashboard');
        }

        return route('resident.dashboard');
    }
}
