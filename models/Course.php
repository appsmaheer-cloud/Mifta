<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class Course
{
    public static function getAllCourses(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM courses ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public static function getCourseBySlug(string $slug): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $course = $stmt->fetch();
        return $course ?: null;
    }

    public static function getCourseById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $course = $stmt->fetch();
        return $course ?: null;
    }

    public static function getModules(int $courseId = null): array
    {
        $pdo = Database::getConnection();
        if ($courseId) {
            $stmt = $pdo->prepare("SELECT * FROM modules WHERE course_id = ? ORDER BY number ASC");
            $stmt->execute([$courseId]);
        } else {
            $stmt = $pdo->query("SELECT * FROM modules ORDER BY number ASC");
        }
        return $stmt->fetchAll();
    }

    public static function getModuleById(int $moduleId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM modules WHERE id = ? LIMIT 1");
        $stmt->execute([$moduleId]);
        $module = $stmt->fetch();
        return $module ?: null;
    }

    public static function getModulesWithLessons(int $courseId): array
    {
        $modules = self::getModules($courseId);
        foreach ($modules as &$mod) {
            $mod['lesson_steps'] = self::getLessonSteps((int)$mod['id']);
        }
        return $modules;
    }

    public static function getLessonSteps(int $moduleId = null): array
    {
        $pdo = Database::getConnection();
        if ($moduleId) {
            $stmt = $pdo->prepare("SELECT * FROM lesson_steps WHERE module_id = ? ORDER BY id ASC");
            $stmt->execute([$moduleId]);
        } else {
            $stmt = $pdo->query("SELECT * FROM lesson_steps ORDER BY id ASC");
        }
        return $stmt->fetchAll();
    }

    public static function getLessonStepById(int $stepId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT ls.*, m.title as module_title, m.number as module_number, m.course_id, m.tier as module_tier
            FROM lesson_steps ls
            JOIN modules m ON ls.module_id = m.id
            WHERE ls.id = ?
            LIMIT 1
        ");
        $stmt->execute([$stepId]);
        $step = $stmt->fetch();
        return $step ?: null;
    }

    public static function getAllLessonStepsByCourse(int $courseId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT ls.*, m.number as module_number, m.title as module_title, m.tier as module_tier
            FROM lesson_steps ls
            JOIN modules m ON ls.module_id = m.id
            WHERE m.course_id = ?
            ORDER BY m.number ASC, ls.id ASC
        ");
        $stmt->execute([$courseId]);
        return $stmt->fetchAll();
    }

    public static function canAccessLesson(array $user, array $lesson): bool
    {
        $lessonTier = $lesson['tier'] ?? ($lesson['module_tier'] ?? 'free');
        if ($lessonTier === 'free') {
            return true;
        }
        
        $userTier = $user['tier'] ?? 'free';
        $userRole = $user['raw_role'] ?? 'guest';
        return ($userTier === 'pro' || $userRole === 'admin');
    }

    public static function getNextLessonStep(int $currentStepId, int $courseId): ?array
    {
        $allSteps = self::getAllLessonStepsByCourse($courseId);
        $foundCurrent = false;
        foreach ($allSteps as $step) {
            if ($foundCurrent) {
                return $step;
            }
            if ((int)$step['id'] === $currentStepId) {
                $foundCurrent = true;
            }
        }
        return null;
    }

    public static function getPreviousLessonStep(int $currentStepId, int $courseId): ?array
    {
        $allSteps = self::getAllLessonStepsByCourse($courseId);
        $prev = null;
        foreach ($allSteps as $step) {
            if ((int)$step['id'] === $currentStepId) {
                return $prev;
            }
            $prev = $step;
        }
        return null;
    }

    public static function toggleStepCompletion(int $stepId, bool $isComplete): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE lesson_steps SET is_complete = ? WHERE id = ?");
        $success = $stmt->execute([$isComplete ? 1 : 0, $stepId]);

        if ($success) {
            // Recalculate module and course progress
            $step = self::getLessonStepById($stepId);
            if ($step) {
                $courseId = (int)$step['course_id'];
                self::updateCourseProgress($courseId);
            }
        }

        return $success;
    }

    public static function updateCourseProgress(int $courseId): void
    {
        $pdo = Database::getConnection();
        $steps = self::getAllLessonStepsByCourse($courseId);
        $total = count($steps);
        if ($total === 0) return;

        $completed = 0;
        foreach ($steps as $s) {
            if (!empty($s['is_complete'])) {
                $completed++;
            }
        }

        $percentage = (int)round(($completed / $total) * 100);
        $status = ($percentage === 100) ? 'Selesai' : (($percentage > 0) ? 'Berjalan' : 'Belum mulai');

        $stmt = $pdo->prepare("UPDATE courses SET progress = ?, status = ? WHERE id = ?");
        $stmt->execute([$percentage, $status, $courseId]);
    }

    public static function markAllCompleted(int $courseId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE lesson_steps ls
            JOIN modules m ON ls.module_id = m.id
            SET ls.is_complete = 1
            WHERE m.course_id = ?
        ");
        $stmt->execute([$courseId]);

        $stmt2 = $pdo->prepare("UPDATE modules SET is_complete = 1 WHERE course_id = ?");
        $stmt2->execute([$courseId]);

        self::updateCourseProgress($courseId);
    }

    public static function markAllCoursesCompleted(): void
    {
        $pdo = Database::getConnection();
        $pdo->exec("UPDATE lesson_steps SET is_complete = 1");
        $pdo->exec("UPDATE modules SET is_complete = 1");
        $pdo->exec("UPDATE courses SET progress = 100, status = 'Selesai'");
    }

    public static function resetProgress(int $courseId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE lesson_steps ls
            JOIN modules m ON ls.module_id = m.id
            SET ls.is_complete = 0
            WHERE m.course_id = ?
        ");
        $stmt->execute([$courseId]);

        $stmt2 = $pdo->prepare("UPDATE modules SET is_complete = 0 WHERE course_id = ?");
        $stmt2->execute([$courseId]);

        self::updateCourseProgress($courseId);
    }

    public static function resetAllCourses(): void
    {
        $pdo = Database::getConnection();
        $pdo->exec("UPDATE lesson_steps SET is_complete = 0");
        $pdo->exec("UPDATE modules SET is_complete = 0");
        $pdo->exec("UPDATE courses SET progress = 0, status = 'Belum mulai'");
    }

    public static function syncAllCoursesProgress(): void
    {
        $pdo = Database::getConnection();
        $courses = $pdo->query("SELECT id FROM courses")->fetchAll();
        foreach ($courses as $c) {
            self::updateCourseProgress((int)$c['id']);
        }
    }

    public static function getCompletionStats(): array
    {
        $pdo = Database::getConnection();
        $totalLessons = (int)$pdo->query("SELECT COUNT(*) FROM lesson_steps")->fetchColumn();
        $completedLessons = (int)$pdo->query("SELECT COUNT(*) FROM lesson_steps WHERE is_complete = 1")->fetchColumn();
        $totalCourses = (int)$pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
        $completedCourses = (int)$pdo->query("SELECT COUNT(*) FROM courses WHERE progress >= 100")->fetchColumn();
        $activeCourses = (int)$pdo->query("SELECT COUNT(*) FROM courses WHERE progress > 0 AND progress < 100")->fetchColumn();

        return [
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'total_courses' => $totalCourses,
            'completed_courses' => $completedCourses,
            'active_courses' => $activeCourses,
        ];
    }
}
