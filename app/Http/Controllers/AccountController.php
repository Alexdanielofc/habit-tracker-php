<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteAccountRequest;
use Database\Seeders\DemoSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function destroy(DeleteAccountRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->email === DemoSeeder::DEMO_EMAIL) {
            return redirect()
                ->route('habit.settings')
                ->with('warning', 'A Conta Demo pública é protegida e não pode ser excluída.');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('site.index')
            ->with('success', 'Sua conta e todos os seus dados foram excluídos permanentemente.');
    }
}
