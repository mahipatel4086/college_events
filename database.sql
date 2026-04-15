CREATE DATABASE IF NOT EXISTS college_events;
USE college_events;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(200) NOT NULL,
    max_seats INT NOT NULL DEFAULT 100,
    fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    event_id INT NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (student_id, event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL DEFAULT 'card',
    transaction_id VARCHAR(100) NOT NULL,
    paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_id) REFERENCES registrations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin account (password: admin123)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$8KzQNHgz0wJGqFpVbOIeve1O8RIhGRQjk7F3lXFnYK/0RaEES.WI2');

-- Sample events
INSERT INTO events (title, description, event_date, event_time, location, max_seats, fee) VALUES
('Tech Fest 2026', 'Annual technology festival with workshops, hackathons, and tech talks.', '2026-05-15', '09:00:00', 'Main Auditorium', 200, 50.00),
('Cultural Night', 'An evening of music, dance, and drama performances by students.', '2026-05-20', '18:00:00', 'Open Air Theatre', 500, 20.00),
('Career Fair', 'Meet top employers and explore internship and job opportunities.', '2026-06-01', '10:00:00', 'Exhibition Hall', 300, 0.00),
('Sports Day', 'Inter-department sports competition with various athletic events.', '2026-06-10', '08:00:00', 'Sports Ground', 400, 10.00),
('AI Workshop', 'Hands-on workshop on artificial intelligence and machine learning.', '2026-05-25', '14:00:00', 'Computer Lab 1', 50, 75.00);
