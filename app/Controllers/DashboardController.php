<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Services\AuthService;

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = AuthService::user();

        $this->view('dashboard.index', [
            'title' => 'Dashboard',
            'user' => $user,
        ]);
    }
}
