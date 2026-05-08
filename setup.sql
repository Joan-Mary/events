-- CREATE database events;

USE events;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(200) NOT NULL,
    category VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Event RSVPs table (students registering for events)
CREATE TABLE IF NOT EXISTS event_rsvps (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    rsvp_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_rsvp (event_id, user_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@gmail.com', '$2a$12$TnbqI.uPCwstfSmKZa2JSuLAlIQLsKghWNjywSeeZe/BOIRnRxKOW', 'admin');

-- Insert sample student user (password: student123)
INSERT INTO users (name, email, password, role) VALUES 
('Mary Jane', 'student@gmail.com', '$2y$10$4tRTl0E7q6aPbGJM0c/D/uZn5ZrXqJ0lQ5n5vY5kzZq2X0b.mPGTa', 'student');
UPDATE users
SET password = '$2a$12$TnbqI.uPCwstfSmKZa2JSuLAlIQLsKghWNjywSeeZe/BOIRnRxKOW'
WHERE email = 'admin@gmail.com';