CREATE DATABASE internship_tracking_1;
USE internship_tracking_1;

-- Students Table
CREATE TABLE Student (
    student_id VARCHAR(20) PRIMARY KEY,
    st_name VARCHAR(50) NOT NULL,
    st_surname VARCHAR(50) NOT NULL,
    st_email VARCHAR(100) UNIQUE NOT NULL,
    st_department VARCHAR(100) NOT NULL,
    st_GPA DECIMAL(3,2)
);

-- Companies Table
CREATE TABLE Company (
    company_id INT AUTO_INCREMENT PRIMARY KEY,
    cm_name VARCHAR(100) NOT NULL,
    cm_sector VARCHAR(50),
    cm_location VARCHAR(100),
    cm_contact_email VARCHAR(100) UNIQUE NOT NULL
);

-- Supervisors Table
CREATE TABLE Supervisor (
    supervisor_id INT AUTO_INCREMENT PRIMARY KEY,
    sp_name VARCHAR(50) NOT NULL,
    sp_surname VARCHAR(50) NOT NULL,
    sp_email VARCHAR(100) UNIQUE NOT NULL,
    sp_department VARCHAR(100)
);

-- Internships Table
CREATE TABLE Internship (
    internship_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20),
    company_id INT,
    supervisor_id INT,
    in_start_date DATE,
    in_end_date DATE,
    in_status VARCHAR(20) DEFAULT 'pending', -- pending, approved, rejected
    in_report_submitted TINYINT(1) DEFAULT 0,
    FOREIGN KEY (student_id) REFERENCES Student(student_id) ON DELETE CASCADE,
    FOREIGN KEY (company_id) REFERENCES Company(company_id) ON DELETE SET NULL,
    FOREIGN KEY (supervisor_id) REFERENCES Supervisor(supervisor_id) ON DELETE SET NULL
);

-- Evaluations Table
CREATE TABLE Evaluation (
    evaluation_id INT AUTO_INCREMENT PRIMARY KEY,
    internship_id INT,
    supervisor_id INT,
    ev_grade VARCHAR(5),
    ev_comments TEXT,
    ev_date DATE,
    FOREIGN KEY (internship_id) REFERENCES Internship(internship_id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES Supervisor(supervisor_id) ON DELETE SET NULL
);