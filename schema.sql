-- Employee Management System - Database Schema
CREATE DATABASE IF NOT EXISTS ems_db;
USE ems_db;

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    color VARCHAR(20) DEFAULT '#3B82F6'
);

CREATE TABLE designations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    department_id INT,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    department_id INT,
    designation_id INT,
    email VARCHAR(150),
    phone VARCHAR(20),
    photo VARCHAR(255) DEFAULT NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    hire_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (designation_id) REFERENCES designations(id)
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT,
    attendance_date DATE NOT NULL,
    status ENUM('Present','Absent','Leave') DEFAULT 'Present',
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);

-- Sample data
INSERT INTO departments (name, color) VALUES
('Engineering', '#3B82F6'),
('HR', '#10B981'),
('Sales', '#F59E0B'),
('Marketing', '#EF4444'),
('Finance', '#8B5CF6'),
('Others', '#06B6D4');

INSERT INTO designations (title, department_id) VALUES
('Software Developer', 1),
('HR Manager', 2),
('Sales Executive', 3),
('Marketing Specialist', 4),
('Accountant', 5);

INSERT INTO employees (emp_code, name, department_id, designation_id, email, phone, status, hire_date) VALUES
('EMP001', 'Rahul Sharma', 1, 1, 'rahul.sharma@email.com', '9876543210', 'Active', '2024-01-15'),
('EMP002', 'Priya Singh', 2, 2, 'priya.singh@email.com', '9876543211', 'Active', '2024-02-10'),
('EMP003', 'Amit Kumar', 3, 3, 'amit.kumar@email.com', '9876543212', 'Active', '2024-03-05'),
('EMP004', 'Neha Patel', 4, 4, 'neha.patel@email.com', '9876543213', 'Active', '2024-04-20'),
('EMP005', 'Sandeep Yadav', 5, 5, 'sandeep.yadav@email.com', '9876543214', 'Active', '2024-05-11');
