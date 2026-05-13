<?php

class Course {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Get all courses with assigned tutor info
    public function getAllCourses() {
        $this->db->query('
            SELECT c.*, u.username AS tutor_name, u.email AS tutor_email
            FROM courses c
            LEFT JOIN users u ON c.tutor_id = u.user_id
            ORDER BY c.created_at DESC
        ');
        return $this->db->resultSet();
    }

    // Get single course by ID
    public function getCourseById($id) {
        $this->db->query('
            SELECT c.*, u.username AS tutor_name, u.email AS tutor_email
            FROM courses c
            LEFT JOIN users u ON c.tutor_id = u.user_id
            WHERE c.course_id = :id
        ');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Create a new course
    public function createCourse($data) {
        $this->db->query('
            INSERT INTO courses (course_name, description, fee, duration, status, tutor_id, created_at)
            VALUES (:course_name, :description, :fee, :duration, :status, :tutor_id, NOW())
        ');
        $this->db->bind(':course_name', $data['course_name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':fee', $data['fee']);
        $this->db->bind(':duration', $data['duration']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':tutor_id', !empty($data['tutor_id']) ? $data['tutor_id'] : null);
        return $this->db->execute();
    }

    // Update an existing course
    public function updateCourse($id, $data) {
        $this->db->query('
            UPDATE courses 
            SET course_name = :course_name, 
                description = :description, 
                fee = :fee, 
                duration = :duration, 
                status = :status, 
                tutor_id = :tutor_id
            WHERE course_id = :id
        ');
        $this->db->bind(':course_name', $data['course_name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':fee', $data['fee']);
        $this->db->bind(':duration', $data['duration']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':tutor_id', !empty($data['tutor_id']) ? $data['tutor_id'] : null);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Delete a course
    public function deleteCourse($id) {
        $this->db->query('DELETE FROM courses WHERE course_id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Get all available tutors (users with role = 'tutor')
    public function getAllTutors() {
        $this->db->query("SELECT user_id, username, email FROM users WHERE role = 'tutor' AND (status = 'active' OR status IS NULL) ORDER BY username ASC");
        return $this->db->resultSet();
    }

    // Assign a tutor to a course
    public function assignTutor($course_id, $tutor_id) {
        $this->db->query('UPDATE courses SET tutor_id = :tutor_id WHERE course_id = :course_id');
        $this->db->bind(':tutor_id', !empty($tutor_id) ? $tutor_id : null);
        $this->db->bind(':course_id', $course_id);
        return $this->db->execute();
    }

    // Check if course name already exists
    public function findCourseByName($name) {
        $this->db->query('SELECT * FROM courses WHERE course_name = :name');
        $this->db->bind(':name', $name);
        $row = $this->db->single();
        if ($this->db->rowCount() > 0) {
            return $row;
        }
        return false;
    }
}
