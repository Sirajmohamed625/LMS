CREATE TABLE IF NOT EXISTS student_payment_receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    month DATE NOT NULL,                   -- store first day of the month, e.g., '2025-09-01'
    amount DECIMAL(10,2) NOT NULL,
    receipt_file VARCHAR(255) NOT NULL,   -- path to uploaded receipt file
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);
