<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Відображення сторінки реєстрації
    public function showRegister()
    {
        return view('auth.register');
    }

    // Реєстрація нового користувача
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Введіть своє ім’я.',
            'email.required' => 'Введіть електронну пошту.',
            'email.email' => 'Введіть коректну електронну пошту.',
            'email.unique' => 'Користувач із такою поштою вже існує.',
            'password.required' => 'Введіть пароль.',
            'password.min' => 'Пароль повинен містити щонайменше 8 символів.',
            'password.confirmed' => 'Паролі не збігаються.',
        ]);

        $user = User::create($validated);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('profile')
            ->with('success', 'Реєстрацію успішно завершено!');
    }

    // Відображення сторінки входу
    public function showLogin()
    {
        return view('auth.login');
    }

    // Авторизація користувача
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Введіть електронну пошту.',
            'email.email' => 'Введіть коректну електронну пошту.',
            'password.required' => 'Введіть пароль.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('profile'));
        }

        return back()
            ->withErrors([
                'email' => 'Неправильна електронна пошта або пароль.',
            ])
            ->onlyInput('email');
    }

    // Вихід з акаунта
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Ви успішно вийшли з акаунта.');
    }
}
