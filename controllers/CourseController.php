<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;
use App\Models\User;

class CourseController extends BaseController
{
    public function catalog(): void
    {
        $pageTitle = 'Katalog Program';
        $courses = Course::getAllCourses();

        $this->render('catalog', [
            'pageTitle' => $pageTitle,
            'courses' => $courses
        ]);
    }

    public function detail(): void
    {
        $pageTitle = 'Detail Program';
        $slug = $_GET['slug'] ?? '';
        $course = Course::getCourseBySlug($slug);
        
        if (!$course) {
            http_response_code(404);
            echo "Course not found.";
            exit;
        }

        $modules = Course::getModulesWithLessons((int)$course['id']);

        $this->render('course', [
            'pageTitle' => $pageTitle,
            'course' => $course,
            'modules' => $modules
        ]);
    }

    public function lesson(): void
    {
        $slug = $_GET['slug'] ?? '';
        $course = Course::getCourseBySlug($slug);
        
        if (!$course) {
            // Default to power-bi-tutorial if no slug provided
            $course = Course::getCourseBySlug('power-bi-tutorial');
        }

        if (!$course) {
            http_response_code(404);
            echo "Course not found.";
            exit;
        }

        $courseId = (int)$course['id'];
        $modules = Course::getModulesWithLessons($courseId);
        $allSteps = Course::getAllLessonStepsByCourse($courseId);

        // Determine active step
        $requestedStepId = isset($_GET['step_id']) ? (int)$_GET['step_id'] : 0;
        $activeStep = null;

        if ($requestedStepId > 0) {
            foreach ($allSteps as $step) {
                if ((int)$step['id'] === $requestedStepId) {
                    $activeStep = Course::getLessonStepById($requestedStepId);
                    break;
                }
            }
        }

        // If not found or not specified, pick first uncompleted step or very first step
        if (!$activeStep && !empty($allSteps)) {
            foreach ($allSteps as $step) {
                if (empty($step['is_complete'])) {
                    $activeStep = Course::getLessonStepById((int)$step['id']);
                    break;
                }
            }
            if (!$activeStep) {
                $activeStep = Course::getLessonStepById((int)$allSteps[0]['id']);
            }
        }

        $currentStepId = $activeStep ? (int)$activeStep['id'] : 0;
        $prevStep = $activeStep ? Course::getPreviousLessonStep($currentStepId, $courseId) : null;
        $nextStep = $activeStep ? Course::getNextLessonStep($currentStepId, $courseId) : null;

        $currentUser = User::getCurrentUser();
        $isLocked = false;
        if ($activeStep && !Course::canAccessLesson($currentUser, $activeStep)) {
            $isLocked = true;
        }

        $pageTitle = $activeStep ? $activeStep['title'] . ' · ' . $course['title'] : 'Lesson Player';

        $this->render('lesson', [
            'pageTitle' => $pageTitle,
            'course' => $course,
            'modules' => $modules,
            'allSteps' => $allSteps,
            'activeStep' => $activeStep,
            'prevStep' => $prevStep,
            'nextStep' => $nextStep,
            'currentUser' => $currentUser,
            'isLocked' => $isLocked,
        ]);
    }

    public function toggleComplete(): void
    {
        $stepId = isset($_POST['step_id']) ? (int)$_POST['step_id'] : (isset($_GET['step_id']) ? (int)$_GET['step_id'] : 0);
        $isComplete = isset($_POST['is_complete']) ? (bool)$_POST['is_complete'] : true;
        $slug = $_GET['slug'] ?? 'power-bi-tutorial';

        if ($stepId > 0) {
            Course::toggleStepCompletion($stepId, $isComplete);
        }

        // If AJAX request
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'step_id' => $stepId]);
            exit;
        }

        // If next step is requested to jump to
        $nextStepId = isset($_GET['next_step_id']) ? (int)$_GET['next_step_id'] : 0;
        if ($nextStepId > 0) {
            header('Location: ' . page_url('lesson', ['slug' => $slug, 'step_id' => $nextStepId]));
            exit;
        }

        header('Location: ' . page_url('lesson', ['slug' => $slug, 'step_id' => $stepId]));
        exit;
    }

    public function downloadSyllabus(): void
    {
        $slug = $_GET['slug'] ?? 'power-bi-tutorial';
        $currentUser = User::getCurrentUser();

        // If user is guest, redirect to login
        if (!$currentUser['is_logged_in']) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['login_error'] = 'Silakan masuk atau daftar akun terlebih dahulu untuk mengunduh Silabus PowerPoint.';
            header('Location: ' . page_url('login', ['redirect' => 'course', 'slug' => $slug]));
            exit;
        }
        
        // Target file path for the syllabus presentation (prioritize clean white version!)
        $baseDir = dirname(__DIR__);
        $candidates = [
            'Silabus_Data_Analytics_PowerBI_CleanWhite.pptx',
            'Silabus_Tutorial_Power_BI.pptx',
            'assets/downloads/Silabus_Tutorial_Power_BI.pptx'
        ];
        
        $filePath = null;
        foreach ($candidates as $cand) {
            $check = $baseDir . '/' . $cand;
            if (file_exists($check)) {
                $filePath = $check;
                break;
            }
        }

        if (!$filePath || !file_exists($filePath)) {
            http_response_code(404);
            echo "File silabus presentasi tidak ditemukan.";
            exit;
        }

        // Clean any output buffer to ensure clean binary download
        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Content-Length: ' . (string)filesize($filePath));
        
        readfile($filePath);
        exit;
    }

    public function completeAll(): void
    {
        $all = isset($_GET['all']) && $_GET['all'] === '1';
        $slug = $_GET['slug'] ?? 'power-bi-tutorial';
        
        if ($all) {
            Course::markAllCoursesCompleted();
        } else {
            $course = Course::getCourseBySlug($slug);
            if ($course) {
                Course::markAllCompleted((int)$course['id']);
            }
        }
        
        $redirectTo = $_GET['redirect'] ?? 'course';
        if ($redirectTo === 'lesson') {
            header('Location: ' . page_url('lesson', ['slug' => $slug]));
        } elseif ($redirectTo === 'dashboard') {
            header('Location: ' . page_url('dashboard'));
        } else {
            header('Location: ' . page_url('course', ['slug' => $slug]));
        }
        exit;
    }

    public function resetProgress(): void
    {
        $all = isset($_GET['all']) && $_GET['all'] === '1';
        $slug = $_GET['slug'] ?? 'power-bi-tutorial';
        
        if ($all) {
            Course::resetAllCourses();
        } else {
            $course = Course::getCourseBySlug($slug);
            if ($course) {
                Course::resetProgress((int)$course['id']);
            }
        }

        $redirectTo = $_GET['redirect'] ?? 'course';
        if ($redirectTo === 'dashboard') {
            header('Location: ' . page_url('dashboard'));
        } elseif ($redirectTo === 'lesson') {
            header('Location: ' . page_url('lesson', ['slug' => $slug]));
        } else {
            header('Location: ' . page_url('course', ['slug' => $slug]));
        }
        exit;
    }
}
