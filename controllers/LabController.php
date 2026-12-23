<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;
use App\Models\User;

class LabController extends BaseController
{
    public function index(): void
    {
        $user = User::getCurrentUser();
        if (empty($user['is_logged_in'])) {
            $_SESSION['register_error'] = 'Daftar email gratis terlebih dahulu untuk mencoba Lab Praktik Interaktif (Trial).';
            header('Location: ' . page_url('register'));
            exit;
        }

        $courses = Course::getAllCourses();
        $stats = Course::getCompletionStats();

        $this->render('lab', [
            'pageTitle' => 'Lab Interaktif: HTML, CSS, JS, PHP',
            'courses' => $courses,
            'stats' => $stats
        ]);
    }
}
