USE faculty_flow;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    faculty_id VARCHAR(50),
    phone VARCHAR(15),
    designation VARCHAR(50),
    password VARCHAR(255),
    role ENUM('hod','faculty') DEFAULT 'faculty',
    photo VARCHAR(255) DEFAULT NULL
);

CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT,
    name VARCHAR(255),
    branch VARCHAR(100),
    work VARCHAR(255),
    timelimit DATE,
    status ENUM('no','done') DEFAULT 'no',
    FOREIGN KEY (faculty_id) REFERENCES users(id)
);

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    event_date DATE
);
