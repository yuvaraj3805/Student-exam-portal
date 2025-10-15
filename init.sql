CREATE DATABASE IF NOT EXISTS studentdb;
USE studentdb;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student'
);

CREATE TABLE IF NOT EXISTS results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  subject VARCHAR(100),
  marks INT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create an admin user (password: adminpass)
INSERT IGNORE INTO users (username, password, role)
VALUES ('admin', '$2y$10$T09d9NpNjZkAWGqebkKqeOrdDryJHrjYSr3qFN5jNAv0LUfGIdQs2', 'admin');
-- Replace X... with generated hash (we'll provide how to generate below)
