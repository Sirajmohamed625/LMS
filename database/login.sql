

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff','student') NOT NULL DEFAULT 'student',
    city VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin with hashed password (123)
INSERT INTO users (username, email, password, role, city)
VALUES (
    'Admin User',
    'admin@example.com',
    '$2y$10$ZlH5Y8G/3kKpFy1ZK7GHjOd1K6HgIzO9xh7hJp/pfL/7dUGsGJf3e',  -- hash of '123'
    'admin',
    'Colombo'
);

-- Optional: insert sample staff and student with password 123
INSERT INTO users (username, email, password, role, city)
VALUES
('Staff User', 'staff@example.com', '$2y$10$ZlH5Y8G/3kKpFy1ZK7GHjOd1K6HgIzO9xh7hJp/pfL/7dUGsGJf3e', 'staff', 'Kandy'),
('Student User', 'student@example.com', '$2y$10$ZlH5Y8G/3kKpFy1ZK7GHjOd1K6HgIzO9xh7hJp/pfL/7dUGsGJf3e', 'student', 'Galle');
