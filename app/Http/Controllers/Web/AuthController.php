<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales no son validas.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $intendedUrl = $request->session()->pull('url.intended');

        if ($request->user()->company_id !== null && $request->user()->can('occupancy.view')) {
            return redirect()->route('occupancy.index');
        }

        if ($request->user()->can('dashboard.view')) {
            return redirect()->route('dashboard');
        }

        return redirect()->to($intendedUrl ?? route('public.reservations.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
