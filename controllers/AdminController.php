<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Config\Database;
use PDO;

class AdminController extends BaseController
{
    private function requireAdmin(): void
    {
        $u = User::getCurrentUser();
        if (empty($u['is_logged_in']) || ($u['raw_role'] ?? '') !== 'admin') {
            http_response_code(403);
            header('Location: ' . page_url('login'));
            exit;
        }
    }

    public function users(): void
    {
        $this->requireAdmin();
        $users = User::getAllUsers();
        $this->render('admin/users', [
            'pageTitle' => 'Admin - Kelola Member & Subscribe',
            'users' => $users
        ]);
    }

    public function updateUserTier(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $tier = ($_POST['tier'] ?? 'free') === 'pro' ? 'pro' : 'free';
            if ($id > 0) {
                User::updateTier($id, $tier);
                $_SESSION['flash_success'] = 'Status akses member berhasil diperbarui.';
            }
        }
        header('Location: ' . page_url('admin_users'));
        exit;
    }

    public function courses(): void
    {
        $this->requireAdmin();
        $courses = Course::getAllCourses();
        $this->render('admin/courses/index', [
            'pageTitle' => 'Admin - Kelola Kursus',
            'courses' => $courses
        ]);
    }

    public function createCourse(): void
    {
        $this->requireAdmin();
        $this->render('admin/courses/form', [
            'pageTitle' => 'Admin - Tambah Kursus',
            'course' => null
        ]);
    }

    public function storeCourse(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("INSERT INTO courses (slug, eyebrow, title, route, summary, progress, lessons, duration, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $_POST['slug'] ?? '',
                $_POST['eyebrow'] ?? '',
                $_POST['title'] ?? '',
                $_POST['route'] ?? '',
                $_POST['summary'] ?? '',
                (int)($_POST['progress'] ?? 0),
                (int)($_POST['lessons'] ?? 0),
                $_POST['duration'] ?? '',
                $_POST['status'] ?? 'Belum mulai'
            ]);
            
            header('Location: ' . page_url('admin_courses'));
            exit;
        }
    }

    public function editCourse(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        $course = $stmt->fetch();

        if (!$course) {
            http_response_code(404);
            echo "Course not found.";
            exit;
        }

        $this->render('admin/courses/form', [
            'pageTitle' => 'Admin - Edit Kursus',
            'course' => $course
        ]);
    }

    public function updateCourse(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("UPDATE courses SET slug=?, eyebrow=?, title=?, route=?, summary=?, progress=?, lessons=?, duration=?, status=? WHERE id=?");
            
            $stmt->execute([
                $_POST['slug'] ?? '',
                $_POST['eyebrow'] ?? '',
                $_POST['title'] ?? '',
                $_POST['route'] ?? '',
                $_POST['summary'] ?? '',
                (int)($_POST['progress'] ?? 0),
                (int)($_POST['lessons'] ?? 0),
                $_POST['duration'] ?? '',
                $_POST['status'] ?? 'Belum mulai',
                $id
            ]);
            
            header('Location: ' . page_url('admin_courses'));
            exit;
        }
    }

    public function deleteCourse(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("DELETE FROM courses WHERE id=?");
            $stmt->execute([$id]);
            
            header('Location: ' . page_url('admin_courses'));
            exit;
        }
    }
}
