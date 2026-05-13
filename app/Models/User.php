<?php

class User {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Find user by email
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Check row
        if($this->db->rowCount() > 0) {
            return $row;
        } else {
            return false;
        }
    }

    // Register User
    public function register($data) {
        $this->db->query('INSERT INTO users (username, email, password, role, parent_of, created_at) VALUES (:username, :email, :password, :role, :parent_of, NOW())');
        // Bind values
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':role', $data['role']);
        $this->db->bind(':parent_of', $data['parent_of']);

        // Execute
        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getUsersByRole($role) {
        $this->db->query('SELECT * FROM users WHERE role = :role');
        $this->db->bind(':role', $role);
        return $this->db->resultSet();
    }

    public function deleteUser($id) {
        $this->db->query('DELETE FROM users WHERE user_id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function createAdmin($username, $email, $password) {
        $this->db->query('INSERT INTO users (username, email, password, role, created_at) VALUES (:username, :email, :password, "admin", NOW())');
        $this->db->bind(':username', $username);
        $this->db->bind(':email', $email);
        $this->db->bind(':password', password_hash($password, PASSWORD_DEFAULT));
        return $this->db->execute();
    }

    public function updateUserStatus($id, $status) {
        $this->db->query('UPDATE users SET status = :status WHERE user_id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getOverdueStudents() {
        $this->db->query("
            SELECT u.user_id, u.username, u.email, u.status,
                   MAX(p.paid_at) AS last_payment_date
            FROM users u
            LEFT JOIN payments p ON u.user_id = p.student_id
            WHERE u.role = 'student'
            GROUP BY u.user_id
            HAVING last_payment_date IS NULL OR last_payment_date < DATE_SUB(CURDATE(), INTERVAL 2 MONTH)
            ORDER BY last_payment_date ASC
        ");
        return $this->db->resultSet();
    }

    public function verifyChild($parent_id, $verification_code) {
        $this->db->query("
            SELECT sv.student_id, u.username, u.email
            FROM student_verification sv
            JOIN users u ON u.user_id = sv.student_id
            WHERE sv.verification_code = :code 
            AND sv.is_verified = 0
            AND u.parent_id IS NULL
        ");
        $this->db->bind(':code', $verification_code);
        $student = $this->db->single();

        if ($student) {
            $this->db->query('UPDATE users SET parent_id = :parent_id WHERE user_id = :student_id');
            $this->db->bind(':parent_id', $parent_id);
            $this->db->bind(':student_id', $student->student_id);
            $this->db->execute();

            $this->db->query('UPDATE student_verification SET is_verified = 1, verified_at = NOW() WHERE student_id = :student_id');
            $this->db->bind(':student_id', $student->student_id);
            $this->db->execute();

            return $student;
        }
        return false;
    }

    public function getLinkedChildren($parent_id) {
        $this->db->query("
            SELECT u.user_id, u.username, u.email, sv.verification_code, sv.verified_at
            FROM users u
            LEFT JOIN student_verification sv ON sv.student_id = u.user_id
            WHERE u.parent_id = :parent_id AND u.role = 'student'
            ORDER BY sv.verified_at DESC
        ");
        $this->db->bind(':parent_id', $parent_id);
        return $this->db->resultSet();
    }

    public function getAllUsers() {
        $this->db->query('SELECT * FROM users ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function getUserById($id) {
        $this->db->query('SELECT * FROM users WHERE user_id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateUser($id, $username, $email, $role, $status) {
        $this->db->query('UPDATE users SET username = :username, email = :email, role = :role, status = :status WHERE user_id = :id');
        $this->db->bind(':username', $username);
        $this->db->bind(':email', $email);
        $this->db->bind(':role', $role);
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function createUser($username, $email, $password, $role, $status) {
        $this->db->query('INSERT INTO users (username, email, password, role, status, created_at) VALUES (:username, :email, :password, :role, :status, NOW())');
        $this->db->bind(':username', $username);
        $this->db->bind(':email', $email);
        $this->db->bind(':password', $password);
        $this->db->bind(':role', $role);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }
}
