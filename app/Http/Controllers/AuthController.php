<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ─────────────────────────────────────────
    //  INSCRIPTION
    // ─────────────────────────────────────────

    /** Affiche le formulaire d'inscription */
    public function showRegister()
    {
        return view('auth.register');
    }

    /** Traite l'inscription */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users,email'],
            'password'    => ['required', 'confirmed', Password::min(8)],
            'telephone'   => ['nullable', 'string', 'max:20'],
            'nationalite' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'password'    => Hash::make($validated['password']),
            'telephone'   => $validated['telephone']   ?? null,
            'nationalite' => $validated['nationalite'] ?? null,
            'role'        => 'client',
        ]);

        Auth::login($user);

        // 👇 REDIRIGER VERS LE DASHBOARD UTILISATEUR (MODIFIÉ) 👇
        return redirect()->route('user.dashboard')
            ->with('success', 'Bienvenue ' . $user->name . ' ! Votre compte a été créé.');
    }

    // ─────────────────────────────────────────
    //  CONNEXION
    // ─────────────────────────────────────────

    /** Affiche le formulaire de connexion */
    public function showLogin()
    {
        return view('auth.login');
    }

    /** Traite la connexion */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirection selon le rôle
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // 👇 REDIRIGER VERS LE DASHBOARD UTILISATEUR (MODIFIÉ) 👇
            return redirect()->route('user.dashboard')
                ->with('success', 'Bienvenue ' . Auth::user()->name . ' !');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Ces identifiants ne correspondent à aucun compte.']);
    }

    // ─────────────────────────────────────────
    //  DÉCONNEXION
    // ─────────────────────────────────────────

    /** Déconnecte l'utilisateur */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Vous avez été déconnecté.');
    }
}
