
-- Author      : Le Thi Khanh Linh
-- Student ID  : 23070477
-- Assignment  : University Course Registration Database Schema (INS3064)
-- Date        : 2026-12-18
-- Notes       : Idempotent MySQL script using InnoDB, foreign keys, and sample data.


DROP DATABASE IF EXISTS university_db;
CREATE DATABASE university_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE university_db;

-- Drop tables in reverse dependency order for safe re-execution
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS instructors;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS departments;

-- 1. Academic departments (no foreign keys)
CREATE TABLE departments (
    department_id   INT AUTO_INCREMENT PRIMARY KEY,               
    department_code VARCHAR(15)  NOT NULL UNIQUE,                 
    department_name VARCHAR(120) NOT NULL UNIQUE,                 
    office_location VARCHAR(100) DEFAULT NULL,                    
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB COMMENT='Academic departments';

-- 2. Semesters / academic terms (no foreign keys)
CREATE TABLE semesters (
    semester_id INT AUTO_INCREMENT PRIMARY KEY,                  
    semester_code VARCHAR(20) NOT NULL UNIQUE,                   
    semester_name VARCHAR(80) NOT NULL,                        
    start_date    DATE        NOT NULL,                          
    end_date      DATE        NOT NULL,                          
    created_at    DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_semester_dates CHECK (end_date > start_date)   
) ENGINE=InnoDB COMMENT='Academic semesters';

-- 3. Instructors linked to a department (1:N from departments)
CREATE TABLE instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,                   -- Unique instructor identifier
    staff_code    VARCHAR(20)  NOT NULL UNIQUE,                   -- Employee ID
    full_name     VARCHAR(120) NOT NULL,                          -- Instructor full name
    email         VARCHAR(120) NOT NULL UNIQUE,                   -- Unique institutional email
    gender        ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Other',
    department_id INT          NOT NULL,                          -- Primary department reference
    hire_date     DATE         NOT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_instructors_department
        FOREIGN KEY (department_id) REFERENCES departments (department_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='University instructors';

-- 4. Students linked to a major department (1:N from departments)
CREATE TABLE students (
    student_id     INT AUTO_INCREMENT PRIMARY KEY,                  -- Internal PK
    student_code   VARCHAR(20)   NOT NULL UNIQUE,                 -- Public student ID (e.g. 23070477)
    full_name      VARCHAR(120)  NOT NULL,                        -- Vietnamese full name
    email          VARCHAR(120)  NOT NULL UNIQUE,                 -- Unique student email
    gender         ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Other',
    date_of_birth  DATE          NOT NULL,
    gpa            DECIMAL(3, 2) NOT NULL DEFAULT 0.00,           -- Cumulative GPA (0.00 - 4.00)
    department_id  INT           NOT NULL,                        -- Major department reference
    enrolled_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_students_gpa CHECK (gpa >= 0.00 AND gpa <= 4.00),
    CONSTRAINT fk_students_department
        FOREIGN KEY (department_id) REFERENCES departments (department_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Enrolled university students';

-- 5. Courses linked to department and instructor (1:N each)
CREATE TABLE courses (
    course_id      INT AUTO_INCREMENT PRIMARY KEY,                  -- Unique course identifier
    course_code    VARCHAR(20)  NOT NULL UNIQUE,                  -- e.g. INS3064
    course_name    VARCHAR(150) NOT NULL,                         -- Course title
    description    TEXT         DEFAULT NULL,                     -- Course syllabus summary
    credits        INT          NOT NULL DEFAULT 3,               -- Credit hours
    department_id  INT          NOT NULL,                         -- Owning department
    instructor_id  INT          NOT NULL,                         -- Assigned instructor
    created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_courses_credits CHECK (credits BETWEEN 1 AND 10),
    CONSTRAINT fk_courses_department
        FOREIGN KEY (department_id) REFERENCES departments (department_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_courses_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors (instructor_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Catalog of university courses';

-- 6. Enrollments join table (M:N between students, courses, semesters)
CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,                   -- Unique enrollment record ID
    student_id    INT           NOT NULL,                         -- FK -> students
    course_id     INT           NOT NULL,                         -- FK -> courses
    semester_id   INT           NOT NULL,                         -- FK -> semesters
    status        ENUM('Enrolled', 'Completed', 'Dropped') NOT NULL DEFAULT 'Enrolled',
    score         DECIMAL(4, 2) DEFAULT NULL,                     -- Numeric score (0.00 - 100.00)
    letter_grade  ENUM('A', 'B', 'C', 'D', 'F', 'IP') NOT NULL DEFAULT 'IP',
    enrolled_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_enrollments_score CHECK (score IS NULL OR (score >= 0.00 AND score <= 100.00)),
    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id) REFERENCES students (student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_id) REFERENCES courses (course_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_semester
        FOREIGN KEY (semester_id) REFERENCES semesters (semester_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id, semester_id) -- Prevent duplicate registration
) ENGINE=InnoDB COMMENT='Student course registrations and grades';

-- ============================================================================
-- Sample Data (>= 5 records per core table, >= 10 enrollments)
-- ============================================================================

INSERT INTO departments (department_code, department_name, office_location) VALUES
    ('CS',   'Khoa Khoa học Máy tính',              'Building E3, Room 201'),
    ('IS',   'Khoa Hệ thống Thông tin',              'Building E3, Room 305'),
    ('BA',   'Khoa Quản trị Kinh doanh',             'Building C1, Room 104'),
    ('MATH', 'Khoa Toán - Cơ - Tin học',             'Building T2, Room 402'),
    ('LANG', 'Khoa Ngôn ngữ và Văn hóa Quốc tế',    'Building A2, Room 110');

INSERT INTO semesters (semester_code, semester_name, start_date, end_date) VALUES
    ('2024-FALL',   'Mùa thu 2024', '2024-09-02', '2024-12-20'),
    ('2025-SPRING', 'Mùa xuân 2025', '2025-01-13', '2025-05-16'),
    ('2025-FALL',   'Mùa thu 2025', '2025-09-01', '2025-12-19'),
    ('2026-SPRING', 'Mùa xuân 2026', '2026-01-12', '2026-05-15'),
    ('2026-FALL',   'Mùa thu 2026', '2026-08-31', '2026-12-20');

INSERT INTO instructors (staff_code, full_name, email, gender, department_id, hire_date) VALUES
    ('GV001', 'TS. Nguyễn Văn Minh',    'minh.nv@uni.edu.vn',   'Male',   1, '2016-09-01'),
    ('GV002', 'ThS. Phạm Thị Thanh Thủy','thuy.ptt@uni.edu.vn', 'Female', 2, '2018-03-15'),
    ('GV003', 'PGS. Trần Quốc Bảo',     'bao.tq@uni.edu.vn',    'Male',   3, '2014-08-20'),
    ('GV004', 'TS. Lê Thu Hà',          'ha.lt@uni.edu.vn',     'Female', 4, '2017-10-10'),
    ('GV005', 'ThS. Đỗ Hoàng Nam',      'nam.dh@uni.edu.vn',    'Male',   5, '2020-02-01');

INSERT INTO students (student_code, full_name, email, gender, date_of_birth, gpa, department_id) VALUES
    ('23070477', 'Lê Thị Khánh Linh',  'linh.ltk@uni.edu.vn',  'Female', '2005-11-06', 3.65, 2),
    ('23070112', 'Nguyễn Ngọc Hải Nam','nam.nnh@uni.edu.vn',   'Male',   '2005-04-18', 3.40, 1),
    ('23070205', 'Trần Quỳnh Anh',     'anh.tq@uni.edu.vn',    'Female', '2005-07-22', 3.80, 3),
    ('23070319', 'Phạm Minh Đức',      'duc.pm@uni.edu.vn',    'Male',   '2005-01-30', 2.95, 4),
    ('23070408', 'Hoàng Thảo Vy',      'vy.ht@uni.edu.vn',     'Female', '2005-09-12', 3.25, 5);

INSERT INTO courses (course_code, course_name, description, credits, department_id, instructor_id) VALUES
    ('INS3064',  'Thiết kế Đa phương tiện và Phát triển Web', 'PHP, HTML/CSS, SQL, and web workflows', 3, 2, 2),
    ('CS2041',   'Cấu trúc Dữ liệu và Giải thuật',           'Trees, graphs, hashing, and complexity', 4, 1, 1),
    ('BA2010',   'Nguyên lý Quản trị và Marketing',          'Market analysis and brand strategy',     3, 3, 3),
    ('MAT1050',  'Xác suất và Thống kê Ứng dụng',            'Distributions, estimation, and testing', 3, 4, 4),
    ('LNG1020',  'Tiếng Anh Học thuật và Giao tiếp',         'Academic writing and presentations',   2, 5, 5);

INSERT INTO enrollments (student_id, course_id, semester_id, status, score, letter_grade) VALUES
    (1, 1, 5, 'Enrolled',  NULL,  'IP'),
    (1, 4, 3, 'Completed', 91.50, 'A'),
    (2, 2, 5, 'Enrolled',  NULL,  'IP'),
    (2, 1, 4, 'Completed', 84.00, 'B'),
    (3, 3, 5, 'Enrolled',  NULL,  'IP'),
    (3, 5, 2, 'Completed', 94.00, 'A'),
    (4, 4, 4, 'Completed', 73.50, 'C'),
    (4, 2, 3, 'Completed', 65.00, 'D'),
    (5, 5, 5, 'Enrolled',  NULL,  'IP'),
    (5, 3, 1, 'Completed', 82.00, 'B'),
    (1, 3, 2, 'Dropped',   NULL,  'IP');
