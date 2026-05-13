<?php

class AuthController extends Controller {
    private $userModel;
    private $tutorModel;

    public function __construct() {
        $this->userModel = $this->model('User');
        $this->tutorModel = $this->model('Tutor');
    }

    public function login() {
        // Check for POST
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            // Init data
            $data =[
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => '',
                'error_message' => ''
            ];

            // Validate Email
            if(empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            }

            // Validate Password
            if(empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            }

            // Make sure errors are empty
            if(empty($data['email_err']) && empty($data['password_err'])) {
                // Validated
                // Check and set logged in user
                $loggedInUser = null;
                $isTutor = false;
                
                // First check tutor
                $tutor = $this->tutorModel->findTutorByEmail($data['email']);
                if ($tutor) {
                    $isTutor = true;
                    if(password_verify($data['password'], $tutor->password)) {
                        $loggedInUser = $tutor;
                    }
                } else {
                    // Check user
                    $user = $this->userModel->findUserByEmail($data['email']);
                    if ($user) {
                        if(password_verify($data['password'], $user->password)) {
                            $loggedInUser = $user;
                        }
                    } else {
                        $data['error_message'] = 'No account found with this email.';
                    }
                }

                if($loggedInUser) {
                    // Create Session
                    $this->createUserSession($loggedInUser, $isTutor);
                } else {
                    if (empty($data['error_message'])) {
                        $data['error_message'] = 'Password incorrect';
                    }
                    $this->view('auth/login', $data);
                }
            } else {
                // Load view with errors
                $data['error_message'] = 'Please fill in all fields.';
                $this->view('auth/login', $data);
            }

        } else {
            // Init data
            $data =[
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => '',
                'error_message' => ''
            ];

            // Load view
            $this->view('auth/login', $data);
        }
    }

    public function createUserSession($user, $isTutor) {
        if ($isTutor) {
            $_SESSION['user_id'] = $user->tutor_id;
            $_SESSION['username'] = $user->username;
            $_SESSION['email'] = $user->email;
            $_SESSION['role'] = 'tutor';
            $_SESSION['status'] = $user->status;
            
            if ($user->status === 'inactive') {
                session_destroy();
                header('Location: ' . BASE_URL . '/auth/login?error=account_inactive');
                exit();
            }
            header('Location: ' . BASE_URL . '/dashboard/tutor');
        } else {
            $_SESSION['user_id'] = $user->user_id;
            $_SESSION['username'] = $user->username;
            $_SESSION['email'] = $user->email;
            $_SESSION['role'] = $user->role;

            switch ($user->role) {
                case 'admin':
                    header('Location: ' . BASE_URL . '/dashboard/admin');
                    break;
                case 'student':
                    header('Location: ' . BASE_URL . '/dashboard/student');
                    break;
                case 'parent':
                    header('Location: ' . BASE_URL . '/dashboard/parent');
                    break;
                default:
                    header('Location: ' . BASE_URL . '/home/index');
            }
        }
        exit();
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['email']);
        unset($_SESSION['role']);
        session_destroy();
        header('Location: ' . BASE_URL . '/auth/login');
        exit();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'username' => trim($_POST['username']),
                'email' => trim($_POST['email']),
                'role' => trim($_POST['role']),
                'password' => $_POST['password'],
                'confirm_password' => $_POST['confirm_password'],
                'error_message' => ''
            ];

            if (!preg_match("/^[A-Za-z\s]+$/", $data['username'])) {
                $data['error_message'] = "Name can only contain letters and spaces.";
            } elseif (strlen($data['password']) < 8) {
                $data['error_message'] = "Password must be at least 8 characters long.";
            } elseif ($data['password'] !== $data['confirm_password']) {
                $data['error_message'] = "Passwords do not match.";
            } else {
                $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

                if ($data['role'] === 'tutor') {
                    if ($this->tutorModel->findTutorByEmail($data['email'])) {
                        $data['error_message'] = "Email is already registered as a tutor.";
                    } else {
                        $tutor_id = 'TUT' . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
                        if ($this->tutorModel->register([
                            'tutor_id' => $tutor_id,
                            'username' => $data['username'],
                            'email' => $data['email'],
                            'password' => $hashed_password
                        ])) {
                            $to = $data['email'];
                            $subject = "Welcome to Smart Commerce Core - Tutor Registration";
                            $message = "Dear {$data['username']},\n\nWelcome to Smart Commerce Core!\nYour registration as a tutor was successful.\nYour Tutor ID is: $tutor_id\n\nBest regards,\nSmart Commerce Core Team";
                            $headers = "From: noreply@smartcommercecore.com";
                            @mail($to, $subject, $message, $headers);
                            
                            header('Location: ' . BASE_URL . '/auth/login?registration=success&role=tutor');
                            exit();
                        } else {
                            $data['error_message'] = "Tutor registration failed. Please try again.";
                        }
                    }
                } else {
                    if ($this->userModel->findUserByEmail($data['email'])) {
                        $data['error_message'] = "Email is already registered.";
                    } else {
                        if ($this->userModel->register([
                            'username' => $data['username'],
                            'email' => $data['email'],
                            'password' => $hashed_password,
                            'role' => $data['role'],
                            'parent_of' => null
                        ])) {
                            header('Location: ' . BASE_URL . '/auth/login?registration=success');
                            exit();
                        } else {
                            $data['error_message'] = "Registration failed. Please try again.";
                        }
                    }
                }
            }

            if (!empty($data['error_message'])) {
                $this->view('auth/register', $data);
            }
        } else {
            $data = [
                'username' => '',
                'email' => '',
                'role' => isset($_GET['role']) ? $_GET['role'] : '',
                'password' => '',
                'confirm_password' => '',
                'error_message' => ''
            ];
            $this->view('auth/register', $data);
        }
    }

    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Mock logic
            $data = ['message' => 'If an account with that email exists, a password reset link has been sent.'];
            $this->view('auth/forgotpassword', $data);
        } else {
            $this->view('auth/forgotpassword');
        }
    }
}
