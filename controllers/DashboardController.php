<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;
use App\Models\User;

class DashboardController extends BaseController
{
    public function index(): void
    {
        $courses = Course::getAllCourses();
        $stats = Course::getCompletionStats();
        $pageTitle = 'Ruang Belajar';

        // Check if everything is 100% completed
        $allCompleted = ($stats['total_lessons'] > 0 && $stats['completed_lessons'] >= $stats['total_lessons'])
            || ($stats['total_courses'] > 0 && $stats['completed_courses'] >= $stats['total_courses']);

        // Find currently active course
        $activeCourse = null;
        if (!$allCompleted) {
            // First look for a course that is currently in progress
            foreach ($courses as $c) {
                if ((int)$c['progress'] > 0 && (int)$c['progress'] < 100) {
                    $activeCourse = $c;
                    break;
                }
            }
            // If none is in progress, pick the first course not completed yet
            if (!$activeCourse) {
                foreach ($courses as $c) {
                    if ((int)$c['progress'] < 100) {
                        $activeCourse = $c;
                        break;
                    }
                }
            }
        }
        if (!$activeCourse && count($courses) > 0) {
            $activeCourse = $courses[0];
        }

        // Global percentage of completed lessons
        $globalPercentage = $stats['total_lessons'] > 0 
            ? (int)round(($stats['completed_lessons'] / $stats['total_lessons']) * 100) 
            : 0;
        
        $this->render('dashboard', [
            'pageTitle' => $pageTitle,
            'courses' => $courses,
            'stats' => $stats,
            'allCompleted' => $allCompleted,
            'activeCourse' => $activeCourse,
            'globalPercentage' => $globalPercentage
        ]);
    }
}
