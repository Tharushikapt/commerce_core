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

        if (isset($_GET['getUserDetails'])) {
            header('Content-Type: application/json');
            $user_id = intval($_GET['id']);
            $user = $this->userModel->getUserById($user_id);
            if ($user) {
                echo json_encode([
                    'success' => true,
                    'user' => $user
                ]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit();
        }

        if (isset($_POST['updateUser'])) {
            header('Content-Type: application/json');
            $user_id = intval($_POST['user_id']);
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['role'] ?? 'student';
            $status = $_POST['status'] ?? 'active';

            if (!empty($username) && !empty($email)) {
                // Check if email already exists (excluding current user)
                $existingUser = $this->userModel->findUserByEmail($email);
                if ($existingUser && $existingUser->user_id != $user_id) {
                    echo json_encode(['success' => false, 'message' => 'Email already in use by another user.']);
                } else {
                    $this->userModel->updateUser($user_id, $username, $email, $role, $status);
                    echo json_encode(['success' => true, 'message' => 'User updated successfully.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Username and email are required.']);
            }
            exit();
        }

        if (isset($_POST['createUser'])) {
            header('Content-Type: application/json');
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role = $_POST['role'] ?? 'student';
            $status = $_POST['status'] ?? 'active';

            if (!empty($username) && !empty($email) && !empty($password)) {
                // Check if email already exists
                $existingUser = $this->userModel->findUserByEmail($email);
                if ($existingUser) {
                    echo json_encode(['success' => false, 'message' => 'Email already in use.']);
                } else {
                    // Hash password
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $this->userModel->createUser($username, $email, $hashedPassword, $role, $status);
                    echo json_encode(['success' => true, 'message' => 'User created successfully.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'All fields are required.']);
            }
            exit();
        }

        $all_users = $this->userModel->getAllUsers();
        
        // Filter out the logged-in admin from the list
        $filtered_users = array_filter($all_users, function($user) {
            return $user->user_id != $_SESSION['user_id'];
        });

        $data = [
            'all_users' => array_values($filtered_users),
            'error' => ''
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

    public function edit($id = null) {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/home/index');
            exit();
        }

        if (!$id && !isset($_POST['user_id'])) {
            header('Location: ' . BASE_URL . '/user/manage');
            exit();
        }

        $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : intval($id);
        $user = $this->userModel->getUserById($user_id);

        if (!$user) {
            header('Location: ' . BASE_URL . '/user/manage');
            exit();
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['role'] ?? $user->role;
            $status = $_POST['status'] ?? ($user->status ?? 'active');

            if (!empty($username) && !empty($email)) {
                // Check if email already exists (excluding current user)
                $existingUser = $this->userModel->findUserByEmail($email);
                if ($existingUser && $existingUser->user_id != $user_id) {
                    $error = "Email already in use by another user.";
                } else {
                    $this->userModel->updateUser($user_id, $username, $email, $role, $status);
                    $success = "User updated successfully.";
                    $user = $this->userModel->getUserById($user_id);
                }
            } else {
                $error = "Username and email are required.";
            }
        }

        $data = [
            'user' => $user,
            'error' => $error,
            'success' => $success
        ];

        $this->view('admin/edit_user', $data);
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
