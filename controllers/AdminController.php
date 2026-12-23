<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;
use App\Config\Database;
use PDO;

class AdminController extends BaseController
{
    public function courses(): void
    {
        $courses = Course::getAllCourses();
        $this->render('admin/courses/index', [
            'pageTitle' => 'Admin - Kelola Kursus',
            'courses' => $courses
        ]);
    }

    public function createCourse(): void
    {
        $this->render('admin/courses/form', [
            'pageTitle' => 'Admin - Tambah Kursus',
            'course' => null
        ]);
    }

    public function storeCourse(): void
    {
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
