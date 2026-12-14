CREATE DATABASE IF NOT EXISTS college_db;
USE college_db;

CREATE TABLE IF NOT EXISTS admissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  roll_number VARCHAR(30) NOT NULL UNIQUE,
  dob DATE NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  course VARCHAR(50) NOT NULL,
  mobile VARCHAR(15) NOT NULL,
  hobbies VARCHAR(150) DEFAULT '',
  gender VARCHAR(20) NOT NULL,
  address TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admissions (full_name, roll_number, dob, email, course, mobile, hobbies, gender, address) VALUES
('Aarav Sharma', '2026CSE001', '2006-05-12', 'aarav@example.com', 'B.Tech CSE', '9876543210', 'Coding, Cricket', 'Male', 'Gandhi Nagar, Jammu'),
('Priya Verma', '2026ECE014', '2006-08-21', 'priya@example.com', 'B.Tech ECE', '9876501234', 'Reading, Music', 'Female', 'Trikuta Nagar, Jammu');
