<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

abstract class BaseController
{
    /**
     * Helper to render view with header and footer
     */
    protected function render(string $viewName, array $data = []): void
    {
        // Extract data so it's available as variables in views
        extract($data);
        
        // Add current user to view variables
        $currentUser = User::getCurrentUser();
        
        // Inject page variable for sidebar active state
        $page = $_GET['page'] ?? 'landing';

        require __DIR__ . '/../partials/app-header.php';
        require __DIR__ . '/../views/' . $viewName . '.php';
        require __DIR__ . '/../partials/app-footer.php';
    }

    /**
     * Helper to render view without layout (e.g. login page)
     */
    protected function renderWithoutLayout(string $viewName, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/' . $viewName . '.php';
    }

    /**
     * Escape string for HTML
     */
    protected function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
