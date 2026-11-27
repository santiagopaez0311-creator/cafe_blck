<?php

namespace App\Http\Controllers;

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

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'El correo es obligatorio.',
            'email.email'       => 'Escribe un correo válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $recordar = $request->boolean('recordar');

        if (Auth::attempt(
            [
                'email'    => $credenciales['email'],
                'password' => $credenciales['password'],
                'activo'   => true,
            ],
            $recordar
        )) {
            $request->session()->regenerate();
            $request->user()->forceFill(['ultimo_acceso' => now()])->save();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Revisa tus datos e intenta nuevamente - Posto'])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}