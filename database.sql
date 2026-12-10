-- Implemented by: Melissa Haciani (A3)

CREATE DATABASE IF NOT EXISTS attendance;
USE attendance;


CREATE TABLE IF NOT EXISTS user_account (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role ENUM('student', 'prof', 'admin') NOT NULL
);

-- Demo accounts password of the three accounts: password123.
INSERT IGNORE INTO user_account (username, password, email, role) VALUES
('student1', '$2y$10$emIlaLbDLvYEMqISHZNhxOVjsrY02pzTQGRj1S4cGv6IFPh536iuq', 'student1@example.com', 'student'),
('professor1', '$2y$10$diUGvwrolovxe3Ai2btqCuNyiO8cqM3p2leFKH/.F/p3KVkr.oVVO', 'professor1@example.com', 'prof'),
('admin1', '$2y$10$HhvYsXPdegDzH7zDYwYstu4lY092S/LnRxEBJITCdkHXBlpAhZHZa', 'admin1@example.com', 'admin');

CREATE TABLE IF NOT EXISTS session_attendance (
    attendance_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    session_id INT NOT NULL,
    present TINYINT NOT NULL DEFAULT 0,
    participated TINYINT NOT NULL DEFAULT 0,
    UNIQUE (student_id, session_id)
);
