<?php

class DashboardController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }
    }

    public function index() {
        $role = $_SESSION['role'] ?? null;
        
        switch ($role) {
            case 'admin':
                $this->admin();
                break;
            case 'student':
                $this->student();
                break;
            case 'parent':
                $this->parent();
                break;
            case 'tutor':
                $this->tutor();
                break;
            default:
                header('Location: ' . BASE_URL . '/auth/login');
                exit();
        }
    }

    public function admin() {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit();
        }
        $this->view('dashboards/admin');
    }

    public function student() {
        if ($_SESSION['role'] !== 'student') {
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit();
        }
        $this->view('dashboards/student');
    }

    public function parent() {
        if ($_SESSION['role'] !== 'parent') {
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit();
        }
        $this->view('dashboards/parent');
    }

    public function tutor() {
        if ($_SESSION['role'] !== 'tutor') {
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit();
        }
        $this->view('dashboards/tutor');
    }
}
