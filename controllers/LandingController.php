<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;
use App\Models\User;

class LandingController extends BaseController
{
    public function index(): void
    {
        $courses = Course::getAllCourses();
        
        // Enrich each course with its modules and lesson steps count
        $coursesWithModules = [];
        $totalModulesCount = 0;
        $totalLessonsCount = 0;

        foreach ($courses as $c) {
            $modules = Course::getModulesWithLessons((int)$c['id']);
            $c['module_list'] = $modules;
            $coursesWithModules[] = $c;
            $totalModulesCount += count($modules);
            foreach ($modules as $m) {
                $totalLessonsCount += count($m['lesson_steps'] ?? []);
            }
        }

        $currentUser = User::getCurrentUser();
        $pageTitle = 'LensaLaporan · Platform Praktik Data Analytics & Business Intelligence';

        $this->renderWithoutLayout('landing', [
            'pageTitle' => $pageTitle,
            'courses' => $coursesWithModules,
            'totalModulesCount' => $totalModulesCount,
            'totalLessonsCount' => $totalLessonsCount,
            'currentUser' => $currentUser
        ]);
    }
}
