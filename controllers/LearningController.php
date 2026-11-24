<?php
/**
 * Learning Modules Controller
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Validator;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\LearningModule;
use EnriKlassroom\Models\LearningCategory;
use EnriKlassroom\Models\AuditLog;
use EnriKlassroom\Middleware\RoleMiddleware;

class LearningController
{
    /**
     * Display Learning Hub Catalog
     */
    public static function index(): array
    {
        $categoryId = isset($_GET['category']) && is_scalar($_GET['category']) ? (int)$_GET['category'] : null;
        $difficulty = isset($_GET['difficulty']) && is_string($_GET['difficulty']) ? trim($_GET['difficulty']) : null;
        $search = isset($_GET['search']) && is_string($_GET['search']) ? trim($_GET['search']) : null;

        $categories = LearningCategory::allWithCounts();
        $modules = LearningModule::filter($categoryId, $search, $difficulty);

        return [
            'categories'        => $categories,
            'modules'           => $modules,
            'selected_category' => $categoryId,
            'selected_diff'     => $difficulty,
            'search_term'       => $search
        ];
    }

    /**
     * Display a specific Learning Module
     */
    public static function show(int|string $idOrSlug): array
    {
        if (is_numeric($idOrSlug)) {
            $module = LearningModule::findById((int)$idOrSlug);
        } else {
            $module = LearningModule::findBySlug((string)$idOrSlug);
        }

        if (!$module || ($module['publication_status'] !== 'published' && !Auth::isTeacher() && !Auth::isAdmin())) {
            Response::abort(404, 'The requested learning module could not be found.');
        }

        $relatedQuizzes = LearningModule::getRelatedQuizzes((int)$module['module_id'], (int)$module['category_id']);
        $relatedSheets = LearningModule::getRelatedSheets((int)$module['category_id']);

        return [
            'module'          => $module,
            'related_quizzes' => $relatedQuizzes,
            'related_sheets'  => $relatedSheets
        ];
    }

    /**
     * Save Module (Create or Update — Teacher or Administrator only)
     */
    public static function save(): void
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        $isFromAdmin = (!empty($_POST['redirect_to']) && $_POST['redirect_to'] === 'admin-dashboard.php' && Auth::isAdmin());
        $formRedirect = $isFromAdmin ? 'teacher-dashboard.php?return_to=admin-dashboard.php#moduleForm' : 'teacher-dashboard.php';
        $successRedirect = $isFromAdmin ? 'admin-dashboard.php#adminModuleManager' : 'teacher-dashboard.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect($formRedirect);
        }

        if (!CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token invalid.');
            Response::redirect($formRedirect);
        }

        $validator = Validator::make($_POST)
            ->required('title')
            ->required('category_id')
            ->required('description')
            ->required('learning_objectives')
            ->required('content');

        if ($validator->fails()) {
            Session::setFlash('error', 'All module fields are required.');
            Response::redirect($formRedirect);
        }

        $categoryId = (int)$_POST['category_id'];
        if (LearningCategory::findById($categoryId) === null) {
            Session::setFlash('error', 'Selected curriculum category does not exist.');
            Response::redirect($formRedirect);
        }

        $moduleId = !empty($_POST['module_id']) ? (int)$_POST['module_id'] : null;

        $title = trim($_POST['title']);
        $slug = trim($_POST['slug'] ?? '');
        if ($slug === '') {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        }
        if ($slug === '') {
            $slug = 'module-' . time();
        }

        // Prevent duplicate slug collisions across different modules
        $existingBySlug = LearningModule::findBySlug($slug);
        if ($existingBySlug && (int)$existingBySlug['module_id'] !== (int)$moduleId) {
            $slug .= '-' . ($moduleId ?: substr((string)time(), -4));
        }

        $allowedStatuses = ['published', 'draft', 'archived'];
        $pubStatus = in_array($_POST['publication_status'] ?? '', $allowedStatuses, true)
            ? $_POST['publication_status']
            : 'published';

        $allowedDiffs = ['Beginner', 'Intermediate', 'Advanced'];
        $difficulty = in_array($_POST['difficulty_level'] ?? '', $allowedDiffs, true)
            ? $_POST['difficulty_level']
            : 'Beginner';

        $data = [
            'category_id'         => $categoryId,
            'created_by_user_id'  => Auth::id(),
            'title'               => $title,
            'slug'                => $slug,
            'description'         => trim($_POST['description']),
            'learning_objectives' => trim($_POST['learning_objectives']),
            'content'             => trim($_POST['content']),
            'difficulty_level'    => $difficulty,
            'estimated_duration'  => trim($_POST['estimated_duration'] ?? '15 mins'),
            'publication_status'  => $pubStatus
        ];

        if ($moduleId) {
            LearningModule::update($moduleId, $data);
            AuditLog::record(Auth::id(), 'MODULE_UPDATED', 'MODULE', $moduleId, "Updated module: {$title}");
            Session::setFlash('success', "Learning module \"{$title}\" updated successfully.");
        } else {
            $newId = LearningModule::create($data);
            AuditLog::record(Auth::id(), 'MODULE_CREATED', 'MODULE', $newId, "Created module: {$title}");
            Session::setFlash('success', "New learning module \"{$title}\" published successfully.");
        }

        Response::redirect($successRedirect);
    }

    /**
     * Delete / Remove Module (Teacher or Administrator only)
     */
    public static function delete(int $id): void
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        $allowedRedirects = ['teacher-dashboard.php', 'admin-dashboard.php', 'learning-hub.php'];
        $redirectTo = (!empty($_POST['redirect_to']) && in_array($_POST['redirect_to'], $allowedRedirects, true))
            ? $_POST['redirect_to']
            : 'teacher-dashboard.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token invalid.');
            Response::redirect($redirectTo);
        }

        if ($id <= 0) {
            Session::setFlash('error', 'Invalid learning module selected for removal.');
            Response::redirect($redirectTo);
        }

        $module = LearningModule::findById($id);
        if (!$module) {
            Session::setFlash('error', 'Learning module could not be found or was already removed.');
            Response::redirect($redirectTo);
        }

        $title = $module['title'];
        LearningModule::delete($id);
        AuditLog::record(Auth::id(), 'MODULE_DELETED', 'MODULE', $id, "Removed module: {$title} (ID: {$id})");

        Session::setFlash('success', "Learning module \"{$title}\" removed successfully.");
        Response::redirect($redirectTo);
    }
}

