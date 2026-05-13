<?php

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }
        $this->userModel = $this->model('User');
    }

    public function manage() {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/home/index');
            exit();
        }

        if (isset($_GET['delete'])) {
            $delete_id = intval($_GET['delete']);
            $this->userModel->deleteUser($delete_id);
            header("Location: " . BASE_URL . "/user/manage");
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            if (!empty($username) && !empty($email) && !empty($password)) {
                $this->userModel->createAdmin($username, $email, $password);
                header("Location: " . BASE_URL . "/user/manage");
                exit();
            } else {
                $error = "All fields are required to create a new admin.";
            }
        }

        $data = [
            'students' => $this->userModel->getUsersByRole('student'),
            'parents' => $this->userModel->getUsersByRole('parent'),
            'tutors' => $this->userModel->getUsersByRole('tutor'),
            'admins' => $this->userModel->getUsersByRole('admin'),
            'error' => $error
        ];

        $this->view('admin/users', $data);
    }

    public function deactivate() {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/home/index');
            exit();
        }

        $data = [
            'students' => $this->userModel->getOverdueStudents()
        ];

        $this->view('admin/deactivate_accounts', $data);
    }

    public function updateStatus() {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/home/index');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = intval($_POST['user_id']);
            $status = $_POST['status'] === 'active' ? 'active' : 'deactivated';

            $this->userModel->updateUserStatus($user_id, $status);
            header("Location: " . BASE_URL . "/user/deactivate");
            exit();
        }
    }

    public function verifyChild() {
        if ($_SESSION['role'] !== 'parent') {
            header('Location: ' . BASE_URL . '/home/index');
            exit();
        }

        $data = [
            'error_message' => '',
            'success_message' => '',
            'linked_children' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_student'])) {
            $verification_code = trim($_POST['verification_code']);
            $student = $this->userModel->verifyChild($_SESSION['user_id'], $verification_code);

            if ($student) {
                $data['success_message'] = "Successfully verified and linked student: " . htmlspecialchars($student->username);
                
                if (isset($_SESSION['pending_course_payment'])) {
                    $course_id = $_SESSION['pending_course_payment'];
                    unset($_SESSION['pending_course_payment']);
                    header("Location: " . BASE_URL . "/payment/course/" . $course_id);
                    exit();
                }
            } else {
                $data['error_message'] = "Invalid verification code or student already verified.";
            }
        }

        $data['linked_children'] = $this->userModel->getLinkedChildren($_SESSION['user_id']);
        
        // Ensure child session data is updated if children exist
        if (!empty($data['linked_children'])) {
            $_SESSION['child_id'] = $data['linked_children'][0]->user_id;
            $_SESSION['child_email'] = $data['linked_children'][0]->email;
        }

        $this->view('parent/verify_child', $data);
    }
}
