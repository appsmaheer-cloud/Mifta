<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class AuthController extends BaseController
{
    public function login(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_success']);

        $pageTitle = 'Masuk · LensaLaporan';
        $this->renderWithoutLayout('login', [
            'pageTitle' => $pageTitle,
            'error' => $error,
            'success' => $success
        ]);
    }

    public function processLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = trim($_POST['email'] ?? ($_POST['username'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['login_error'] = 'Harap isi email dan kata sandi Anda.';
            header('Location: ' . page_url('login'));
            exit;
        }

        $user = User::findByEmail($email);
        if ($user && User::verifyPassword($password, $user['password_hash'])) {
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['flash_success'] = 'Berhasil masuk. Selamat datang kembali, ' . $user['name'] . '!';
            
            $redirect = $_GET['redirect'] ?? 'catalog';
            header('Location: ' . page_url($redirect));
            exit;
        }

        $_SESSION['login_error'] = 'Email atau kata sandi tidak cocok. Silakan coba lagi.';
        header('Location: ' . page_url('login'));
        exit;
    }

    public function register(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = $_SESSION['register_error'] ?? null;
        unset($_SESSION['register_error']);

        $pageTitle = 'Daftar Akun Pengunjung · LensaLaporan';
        $this->renderWithoutLayout('register', [
            'pageTitle' => $pageTitle,
            'error' => $error
        ]);
    }

    public function processRegister(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $tier = trim($_POST['tier'] ?? 'free');

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['register_error'] = 'Semua bidang wajib diisi.';
            header('Location: ' . page_url('register'));
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['register_error'] = 'Format alamat email tidak valid.';
            header('Location: ' . page_url('register'));
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['register_error'] = 'Kata sandi minimal 6 karakter.';
            header('Location: ' . page_url('register'));
            exit;
        }

        if ($password !== $passwordConfirm) {
            $_SESSION['register_error'] = 'Konfirmasi kata sandi tidak cocok.';
            header('Location: ' . page_url('register'));
            exit;
        }

        if (User::findByEmail($email)) {
            $_SESSION['register_error'] = 'Email ini sudah terdaftar. Silakan gunakan email lain atau langsung masuk.';
            header('Location: ' . page_url('register'));
            exit;
        }

        $validTier = in_array($tier, ['free', 'pro']) ? $tier : 'free';
        $userId = User::create($name, $email, $password, 'learner', $validTier);

        if ($userId) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['flash_success'] = 'Pendaftaran berhasil! Selamat belajar di LensaLaporan LMS.';
            header('Location: ' . page_url('catalog'));
            exit;
        }

        $_SESSION['register_error'] = 'Gagal mendaftar. Terjadi kesalahan sistem.';
        header('Location: ' . page_url('register'));
        exit;
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION['user_id']);
        session_destroy();

        header('Location: ' . page_url('landing'));
        exit;
    }

    public function upgradeTier(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $targetTier = $_GET['tier'] ?? 'pro';
        $validTier = in_array($targetTier, ['free', 'pro']) ? $targetTier : 'pro';

        $currentUser = User::getCurrentUser();
        
        // If guest, auto login as demo member or create demo user
        if (empty($currentUser['is_logged_in'])) {
            $member = User::findByEmail('member@lensalaporan.com');
            if ($member) {
                $_SESSION['user_id'] = (int)$member['id'];
                User::updateTier((int)$member['id'], $validTier);
            }
        } else {
            User::updateTier($currentUser['id'], $validTier);
        }

        $slug = $_GET['slug'] ?? '';
        $stepId = $_GET['step_id'] ?? '';
        $redirect = $_GET['redirect'] ?? 'catalog';

        if ($redirect === 'lesson' && !empty($slug)) {
            $params = ['slug' => $slug];
            if (!empty($stepId)) $params['step_id'] = $stepId;
            header('Location: ' . page_url('lesson', $params));
            exit;
        }

        if ($redirect === 'course' && !empty($slug)) {
            header('Location: ' . page_url('course', ['slug' => $slug]));
            exit;
        }

        header('Location: ' . page_url($redirect));
        exit;
    }
}
