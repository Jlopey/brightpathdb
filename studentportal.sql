w-- Create Students table
CREATE TABLE students (
    student_id VARCHAR(10) PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Create Instructors table
CREATE TABLE instructors (
    instructor_id VARCHAR(10) PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Optional: insert some dummy data
INSERT INTO students (student_id, first_name, last_name, email, password)
VALUES ('ST001', 'Amber', 'Russo', 'amber@example.com', '1234');

INSERT INTO instructors (instructor_id, first_name, last_name, email, password)
VALUES ('IN001', 'John', 'Smith', 'john@example.com', 'abcd');