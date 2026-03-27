<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Services\AuthService;
use App\Helpers\Alert;
use App\Helpers\ValidationHelper;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm(): void
    {
        if (AuthService::check()) {
            $this->redirect('/dashboard');
        }

        $this->view('auth.login', [
            'title' => 'Login',
        ]);
    }

    public function login(): void
    {
        $email = $this->input('email', '');
        $password = $this->input('password', '');

        $validator = ValidationHelper::make($this->all())
            ->required('email')
            ->email('email')
            ->required('password');

        if ($validator->fails()) {
            Alert::error($validator->firstError());
            $this->redirect('/login');
        }

        $user = AuthService::attempt($email, $password);

        if ($user === null) {
            Alert::error('Invalid email or password.');
            $this->redirect('/login');
        }

        Alert::success('Welcome back!');
        
        $intended = $_SESSION['intended_url'] ?? '/dashboard';
        unset($_SESSION['intended_url']);
        
        $this->redirect($intended);
    }

    public function showRegisterForm(): void
    {
        if (AuthService::check()) {
            $this->redirect('/dashboard');
        }

        $this->view('auth.register', [
            'title' => 'Register',
        ]);
    }

    public function register(): void
    {
        $validator = ValidationHelper::make($this->all())
            ->required('name')
            ->min('name', 2)
            ->required('email')
            ->email('email')
            ->required('password')
            ->min('password', 8)
            ->confirmed('password');

        if ($validator->fails()) {
            Alert::error($validator->firstError());
            $this->redirect('/register');
        }

        $email = $this->input('email', '');
        
        if (User::findByEmail($email)) {
            Alert::error('Email already registered.');
            $this->redirect('/register');
        }

        $userId = User::createUser(
            $this->input('name', ''),
            $email,
            $this->input('password', '')
        );

        $user = User::find($userId);
        if ($user) {
            AuthService::login($user);
        }

        Alert::success('Registration successful!');
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        AuthService::logout();
        Alert::success('You have been logged out.');
        $this->redirect('/');
    }
}
