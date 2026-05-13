<?php

class CourseController extends Controller {
    private $courseModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }
        $this->courseModel = $this->model('Course');
    }

    public function manage() {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/home/index');
            exit();
        }

        // Handle delete via GET
        if (isset($_GET['delete'])) {
            $delete_id = intval($_GET['delete']);
            $this->courseModel->deleteCourse($delete_id);
            header("Location: " . BASE_URL . "/course/manage");
            exit();
        }

        // AJAX: Get course details
        if (isset($_GET['getCourseDetails'])) {
            header('Content-Type: application/json');
            $course_id = intval($_GET['id']);
            $course = $this->courseModel->getCourseById($course_id);
            if ($course) {
                echo json_encode([
                    'success' => true,
                    'course' => $course
                ]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit();
        }

        // AJAX: Update course
        if (isset($_POST['updateCourse'])) {
            header('Content-Type: application/json');
            $course_id = intval($_POST['course_id']);
            $course_name = trim($_POST['course_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $fee = floatval($_POST['fee'] ?? 0);
            $duration = trim($_POST['duration'] ?? '');
            $status = $_POST['status'] ?? 'active';
            $tutor_id = !empty($_POST['tutor_id']) ? intval($_POST['tutor_id']) : null;

            if (!empty($course_name)) {
                // Check if name already exists (excluding current course)
                $existing = $this->courseModel->findCourseByName($course_name);
                if ($existing && $existing->course_id != $course_id) {
                    echo json_encode(['success' => false, 'message' => 'Course name already exists.']);
                } else {
                    $this->courseModel->updateCourse($course_id, [
                        'course_name' => $course_name,
                        'description' => $description,
                        'fee' => $fee,
                        'duration' => $duration,
                        'status' => $status,
                        'tutor_id' => $tutor_id
                    ]);
                    echo json_encode(['success' => true, 'message' => 'Course updated successfully.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Course name is required.']);
            }
            exit();
        }

        // AJAX: Create course
        if (isset($_POST['createCourse'])) {
            header('Content-Type: application/json');
            $course_name = trim($_POST['course_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $fee = floatval($_POST['fee'] ?? 0);
            $duration = trim($_POST['duration'] ?? '');
            $status = $_POST['status'] ?? 'active';
            $tutor_id = !empty($_POST['tutor_id']) ? intval($_POST['tutor_id']) : null;

            if (!empty($course_name)) {
                $existing = $this->courseModel->findCourseByName($course_name);
                if ($existing) {
                    echo json_encode(['success' => false, 'message' => 'Course name already exists.']);
                } else {
                    $this->courseModel->createCourse([
                        'course_name' => $course_name,
                        'description' => $description,
                        'fee' => $fee,
                        'duration' => $duration,
                        'status' => $status,
                        'tutor_id' => $tutor_id
                    ]);
                    echo json_encode(['success' => true, 'message' => 'Course created successfully.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Course name is required.']);
            }
            exit();
        }

        // AJAX: Assign tutor
        if (isset($_POST['assignTutor'])) {
            header('Content-Type: application/json');
            $course_id = intval($_POST['course_id']);
            $tutor_id = !empty($_POST['tutor_id']) ? intval($_POST['tutor_id']) : null;

            $this->courseModel->assignTutor($course_id, $tutor_id);
            echo json_encode(['success' => true, 'message' => 'Tutor assigned successfully.']);
            exit();
        }

        $all_courses = $this->courseModel->getAllCourses();
        $all_tutors = $this->courseModel->getAllTutors();

        $data = [
            'all_courses' => $all_courses,
            'all_tutors' => $all_tutors,
            'error' => ''
        ];

        $this->view('admin/courses', $data);
    }
}
