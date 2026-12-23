<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\QuestDatabase;

class QuestController extends BaseController
{
    public function workspace(): void
    {
        // Don't use the standard layout for the quest workspace
        // since it has a completely different UI (like the manga mockup)
        $this->renderWithoutLayout('quest/workspace', [
            'pageTitle' => 'SQL Manga Quest'
        ]);
    }

    public function executeSql(): void
    {
        // Must be a POST request for JSON API
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'Method Not Allowed']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $sql = $input['sql'] ?? '';

        if (empty(trim($sql))) {
            echo json_encode(['success' => false, 'error' => 'Query SQL tidak boleh kosong.']);
            exit;
        }

        $result = QuestDatabase::executeQuery($sql);
        
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }

    public function dashboardApi(): void
    {
        header('Content-Type: application/json');
        $courses = \App\Models\Course::getAllCourses();
        $stats = \App\Models\Course::getCompletionStats();

        echo json_encode([
            'success' => true,
            'stats' => $stats,
            'courses' => $courses,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        exit;
    }
}
