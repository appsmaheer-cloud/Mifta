<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class CvController extends BaseController
{
    public function index(): void
    {
        $currentUser = User::getCurrentUser();

        // CV hanya untuk akses privat (wajib login)
        if (empty($currentUser['is_logged_in'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['login_error'] = 'Halaman CV bersifat privat. Silakan masuk terlebih dahulu.';
            header('Location: ' . page_url('login', ['redirect' => 'cv']));
            exit;
        }

        $pageTitle = 'CV Privat — Kiagus Muhammad Miftahul Khoiry';
        $this->renderWithoutLayout('cv', [
            'pageTitle' => $pageTitle,
            'currentUser' => $currentUser,
        ]);
    }
}
