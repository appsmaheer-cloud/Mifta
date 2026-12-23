<?php
declare(strict_types=1);

// Simple autoloader for App namespace
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    
    // Map App\Models to models/, App\Controllers to controllers/
    $pathParts = explode('\\', $relative_class);
    $pathParts[0] = strtolower($pathParts[0]);
    $file = $base_dir . implode('/', $pathParts) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Global helper functions
if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('page_url')) {
    function page_url(string $page, array $params = []): string
    {
        return '?' . http_build_query(['page' => $page] + $params);
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Router
$page = $_GET['page'] ?? 'landing';

switch ($page) {
    case 'landing':
        (new \App\Controllers\LandingController())->index();
        break;
    case 'login':
        (new \App\Controllers\AuthController())->login();
        break;
    case 'login_process':
        (new \App\Controllers\AuthController())->processLogin();
        break;
    case 'register':
        (new \App\Controllers\AuthController())->register();
        break;
    case 'register_process':
        (new \App\Controllers\AuthController())->processRegister();
        break;
    case 'logout':
        (new \App\Controllers\AuthController())->logout();
        break;
    case 'upgrade_tier':
        (new \App\Controllers\AuthController())->upgradeTier();
        break;
    case 'catalog':
        (new \App\Controllers\CourseController())->catalog();
        break;
    case 'course':
        (new \App\Controllers\CourseController())->detail();
        break;
    case 'lesson':
        (new \App\Controllers\CourseController())->lesson();
        break;
    case 'toggle_step':
        (new \App\Controllers\CourseController())->toggleComplete();
        break;
    case 'download_syllabus':
    case 'download_ppt':
        (new \App\Controllers\CourseController())->downloadSyllabus();
        break;
    case 'download_sample':
        (new \App\Controllers\CourseController())->downloadSample();
        break;
    case 'complete_all':
        (new \App\Controllers\CourseController())->completeAll();
        break;
    case 'reset_course':
        (new \App\Controllers\CourseController())->resetProgress();
        break;
    case 'admin_courses':
        (new \App\Controllers\AdminController())->courses();
        break;
    case 'admin_users':
        (new \App\Controllers\AdminController())->users();
        break;
    case 'admin_users_tier':
        (new \App\Controllers\AdminController())->updateUserTier();
        break;
    case 'admin_courses_create':
        (new \App\Controllers\AdminController())->createCourse();
        break;
    case 'admin_courses_store':
        (new \App\Controllers\AdminController())->storeCourse();
        break;
    case 'admin_courses_edit':
        (new \App\Controllers\AdminController())->editCourse();
        break;
    case 'admin_courses_update':
        (new \App\Controllers\AdminController())->updateCourse();
        break;
    case 'admin_courses_delete':
        (new \App\Controllers\AdminController())->deleteCourse();
        break;
    case 'dashboard':
        (new \App\Controllers\DashboardController())->index();
        break;
    case 'quest_execute':
        (new \App\Controllers\QuestController())->executeSql();
        break;
    case 'quest_api_dashboard':
        (new \App\Controllers\QuestController())->dashboardApi();
        break;
    case 'quest':
        (new \App\Controllers\QuestController())->workspace();
        break;
    case 'visual_studio':
        (new \App\Controllers\VisualController())->index();
        break;
    case 'lab':
        (new \App\Controllers\LabController())->index();
        break;
    case 'cv':
        (new \App\Controllers\CvController())->index();
        break;
    default:
        http_response_code(404);
        (new \App\Controllers\LandingController())->index();
        break;
}
