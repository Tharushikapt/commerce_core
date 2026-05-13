<?php

class HomeController extends Controller {
    public function __construct() {
    }

    public function index() {
        // Redirect to login if user is not logged in, or show a landing page
        if(isset($_SESSION['user_id'])) {
            // Already logged in, redirect based on role
            $this->redirectBasedOnRole();
        } else {
            // Not logged in, redirect to login
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }
    }

    private function redirectBasedOnRole() {
        if($_SESSION['role'] == 'tutor') {
            header('Location: ' . BASE_URL . '/tutor/dashboard');
        } else {
            switch ($_SESSION['role']) {
                case 'admin':
                    header('Location: ' . BASE_URL . '/admin/dashboard');
                    break;
                case 'student':
                    header('Location: ' . BASE_URL . '/student/dashboard');
                    break;
                case 'parent':
                    header('Location: ' . BASE_URL . '/parent/verify_child');
                    break;
                default:
                    header('Location: ' . BASE_URL . '/auth/login');
            }
        }
        exit();
    }
}
