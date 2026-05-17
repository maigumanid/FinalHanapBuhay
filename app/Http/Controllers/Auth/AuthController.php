<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Models\WorkerApproval;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(LoginRequest $request): RedirectResponse
    {
        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid email or password. Please try again.'], 'login')
                ->with('auth_modal', 'login')
                ->withInput($request->only('email'));
        }

        $user = Auth::user();

        if ($user->status === 'suspended') {
            Auth::logout();
            return back()
                ->withErrors(['email' => 'Your account has been suspended. Please contact support.'], 'login')
                ->with('auth_modal', 'login');
        }

        $request->session()->regenerate();

        return match ($user->role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'worker' => $user->status === 'pending'
                ? redirect()->route('worker.pending')
                : redirect()->route('worker.dashboard'),
            default  => redirect()->route('client.home'),
        };
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $role   = $request->input('role', 'client');
        $name   = $request->input('name') ?: strstr($request->email, '@', true);
        $status = $role === 'worker' ? 'pending' : 'active';

        $user = User::create([
            'name'     => $name,
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => $role,
            'status'   => $status,
        ]);

        if ($role === 'worker') {
            WorkerApproval::create(['worker_id' => $user->id, 'status' => 'pending']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $role === 'worker'
            ? redirect()->route('worker.complete-profile')
            : redirect()->route('client.home');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()->route('auth.password.sent');
        }

        return back()
            ->withErrors(['email' => __($status)])
            ->with('auth_modal', 'forgot_pass');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token'                 => 'required',
            'email'                 => 'required|email',
            'password'              => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect('/')->with('auth_modal', 'login')
                ->with('success', 'Password reset successfully. Please sign in.');
        }

        return back()->withErrors(['email' => __($status)]);
    }
}
