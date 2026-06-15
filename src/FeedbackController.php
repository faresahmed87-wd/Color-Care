<?php
/**
 * Feedback Controller
 * Handles form submission from /feedback and admin inbox at /admin/feedback.
 * Feedback is stored in data/feedback.json via the Feedback class.
 */

class FeedbackController
{
    /** POST: Validate and save feedback. Requires login. Redirects back with error or success. */
    public static function submit()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(baseUrl('feedback'));
        }

        if (!isLoggedIn()) {
            redirect(baseUrl('signin') . '?next=feedback');
        }

        $user = getCurrentUser();
        $name = trim((string)($user['name'] ?? ''));
        $email = trim((string)($user['email'] ?? ''));
        $type = trim($_POST['type'] ?? 'opinion');
        $message = trim($_POST['message'] ?? '');

        if ($name === '') {
            redirect(baseUrl('feedback?error=name'));
        }
        if ($email === '') {
            redirect(baseUrl('feedback?error=email'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            redirect(baseUrl('feedback?error=email'));
        }
        if (!in_array($type, ['opinion', 'complaint'], true)) {
            $type = 'opinion';
        }
        if ($message === '') {
            redirect(baseUrl('feedback?error=message'));
        }

        Feedback::add($name, $email, $type, $message);
        redirect(baseUrl('feedback?sent=1'));
    }

    /** Render admin feedback inbox. Handles bulk pin/unpin/delete via POST. Admin-only. */
    public static function adminIndex()
    {
        if (!isAdmin()) {
            // Hide the page from normal users
            http_response_code(404);
            $viewFile = VIEWS_PATH . '/404.php';
            if (file_exists($viewFile)) {
                require_once $viewFile;
            } else {
                echo 'Not found';
            }
            exit;
        }
        // Handle admin actions (pin/delete)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $id = $_POST['id'] ?? '';
            $ids = $_POST['ids'] ?? [];
            // Bulk actions
            if (!empty($ids) && is_array($ids)) {
                if ($action === 'delete_many') {
                    Feedback::deleteMany($ids);
                } elseif ($action === 'pin_many') {
                    foreach ($ids as $one) {
                        Feedback::setPinned($one, true);
                    }
                } elseif ($action === 'unpin_many') {
                    foreach ($ids as $one) {
                        Feedback::setPinned($one, false);
                    }
                }
            } elseif ($id !== '') {
                // Single actions (fallback)
                if ($action === 'delete') {
                    Feedback::deleteById($id);
                } elseif ($action === 'toggle_pin') {
                    Feedback::togglePin($id); 
                }
            }

            redirect(baseUrl('admin/feedback'));
        }

        // Mark all feedback as seen when admin views the page
        Feedback::markAllAsSeen();

        $items = Feedback::all();
        $items = array_values($items);

        extract(['items' => $items]);
        require_once VIEWS_PATH . '/admin-feedback.php';
        exit;
    }
}

