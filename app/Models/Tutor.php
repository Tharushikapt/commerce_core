<?php

class Tutor {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Find tutor by email
    public function findTutorByEmail($email) {
        $this->db->query('SELECT * FROM tutor WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Check row
        if($this->db->rowCount() > 0) {
            return $row;
        } else {
            return false;
        }
    }

    // Register Tutor
    public function register($data) {
        $this->db->query('INSERT INTO tutor (tutor_id, username, email, password) VALUES (:tutor_id, :username, :email, :password)');
        // Bind values
        $this->db->bind(':tutor_id', $data['tutor_id']);
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);

        // Execute
        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
