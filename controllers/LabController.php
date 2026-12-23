<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;

class LabController extends BaseController
{
    public function index(): void
    {
        $courses = Course::getAllCourses();
        $stats = Course::getCompletionStats();

        $this->render('lab', [
            'pageTitle' => 'Lab Interaktif: HTML, CSS, JS, PHP',
            'courses' => $courses,
            'stats' => $stats
        ]);
    }
}
