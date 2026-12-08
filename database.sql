-- Campus Event Registration System
CREATE DATABASE IF NOT EXISTS campus_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_events;

DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS events;

CREATE TABLE events (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    venue       VARCHAR(100) NOT NULL,
    event_date  DATE NOT NULL,
    event_time  TIME NOT NULL,
    capacity    INT NOT NULL DEFAULT 50
);

CREATE TABLE registrations (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    event_id      INT NOT NULL,
    student_name  VARCHAR(100) NOT NULL,
    student_id    VARCHAR(20)  NOT NULL,
    email         VARCHAR(120) NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY uq_event_student (event_id, student_id)
);

CREATE TABLE admins (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

-- Default admin account: username "admin", password "admin123" (change it after first login)
INSERT INTO admins (username, password_hash) VALUES ('admin', '$2y$10$.xEemGh.SVu7.kTIpnt4wu.TQL3SUR/5mxK4sZVzsRwihc1pf.KHS');

INSERT INTO events (title, description, venue, event_date, event_time, capacity) VALUES
('Intra-University Programming Contest', 'Team-based problem solving contest open to all CSE students.', 'Lab 301', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '10:00:00', 60),
('Career Fair 2026', 'Meet representatives from leading companies and submit your CV.', 'Main Auditorium', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '09:30:00', 200),
('Workshop: Intro to Web Security', 'A hands-on workshop on common web vulnerabilities and safe coding.', 'Room 502', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '14:00:00', 40),
('Cultural Night', 'An evening of music, dance and food stalls organised by the student club.', 'University Ground', DATE_ADD(CURDATE(), INTERVAL 21 DAY), '17:00:00', 300);
