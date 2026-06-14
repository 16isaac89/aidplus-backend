<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Database\Seeders\PortalUserAccountsSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            if ($this->shouldRestoreSeededUsers($credentials['email'], $credentials['password'])) {
                $this->restoreSeededUsers();

                if (Auth::attempt($credentials, $request->boolean('remember'))) {
                    $request->session()->regenerate();

                    return redirect()->intended(route('home'));
                }
            }

            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }

        if (! Auth::user()?->isActive()) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => ['This account has been disabled.'],
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function shouldRestoreSeededUsers(string $email, string $password): bool
    {
        if (! app()->environment(['local', 'testing'])) {
            return false;
        }

        if ($password !== 'password') {
            return false;
        }

        return in_array(strtolower($email), [
            'admin@aidplus.test',
            'provider.manager@aidplus.test',
            'broker.manager@aidplus.test',
            'client.user@aidplus.test',
        ], true);
    }

    protected function restoreSeededUsers(): void
    {
        app(UsersTableSeeder::class)->run();
        app(PortalUserAccountsSeeder::class)->run();
    }
}
