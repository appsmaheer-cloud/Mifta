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

        $validTier = 'free';
        $userId = User::create($name, $email, $password, 'learner', $validTier);

        if ($userId) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['flash_success'] = 'Akun Trial berhasil dibuat! Anda dapat mencoba modul dasar dan kuis gratis.';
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

        $currentUser = User::getCurrentUser();
        if (($currentUser['raw_role'] ?? '') === 'admin' && !empty($_GET['user_id'])) {
            $targetId = (int)$_GET['user_id'];
            $targetTier = ($_GET['tier'] ?? 'pro') === 'free' ? 'free' : 'pro';
            User::updateTier($targetId, $targetTier);
            $_SESSION['flash_success'] = 'Status langganan member berhasil diperbarui.';
            header('Location: ' . page_url('catalog'));
            exit;
        }

        $_SESSION['flash_info'] = 'Untuk aktivasi Subscribe / Kelas Private, silakan pilih paket atau hubungi Owner.';
        header('Location: ' . page_url('landing') . '#paket-section');
        exit;
    }
}
