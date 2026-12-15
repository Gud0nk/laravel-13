<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\LoginRequest;
use App\Http\Requests\Web\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Форма регистрации
    public function showRegistrationForm() {
        return view('auth.register');
    }

    // Форма входа
    public function showLoginForm() {
        return view('auth.login');
    }

    // Обработка регистрации
    public function register(RegisterRequest $request) {
        $role_id = Role::where('name', 'user')->first()->id;
        $user = User::create([...$request->all(), 'role_id' => $role_id]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));

    }

    // Обработка входа
    public function login(LoginRequest $request) {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }
        return back()->withErrors([
            'email' => 'Неверный емаил или пароль'
        ]);
    }

    // Выход из аккаунта
    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
