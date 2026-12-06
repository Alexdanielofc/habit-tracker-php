<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function index(): View
    {
        return view('login');
    }

    public function authenticate(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('habits.index'));
        }

        return back()
            ->withErrors([
                'email' => 'As credenciais informadas não conferem.',
            ])
            ->onlyInput('email');
    }

    public function demo(Request $request, DemoSeeder $demoSeeder): RedirectResponse
    {
        $demoUser = User::query()
            ->where('email', DemoSeeder::DEMO_EMAIL)
            ->first();

        if (! $demoUser || ! $demoUser->habits()->exists()) {
            $demoUser = $demoSeeder->seedDemoAccount();
        }

        Auth::login($demoUser);
        $request->session()->regenerate();

        return redirect()
            ->route('habits.index')
            ->with('success', 'Bem-vindo à Conta Demo! Explore todos os recursos à vontade.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('site.index');
    }
}
