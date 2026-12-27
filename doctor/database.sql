-- Run this in phpMyAdmin (or MySQL) after creating the database:
-- CREATE DATABASE healthcare_db;
-- USE healthcare_db;

-- Tables shared with the Patient Portal (skipped if they already exist)
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientName VARCHAR(100) NOT NULL,
    patientEmail VARCHAR(100) NOT NULL,
    patientMobile VARCHAR(11) NOT NULL,
    patientAge INT NOT NULL
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientName VARCHAR(100) NOT NULL,
    patientEmail VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    appointmentDate DATE NOT NULL,
    appointmentTime TIME NOT NULL,
    reason TEXT NOT NULL,
    status VARCHAR(30) DEFAULT 'Booked'
);

-- New tables for the Doctor Portal
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctorName VARCHAR(100) NOT NULL,
    doctorEmail VARCHAR(100) NOT NULL,
    doctorMobile VARCHAR(11) NOT NULL,
    specialization VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS doctor_availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctorId INT NOT NULL UNIQUE,
    availableDays VARCHAR(255) NOT NULL,
    startTime TIME NOT NULL,
    endTime TIME NOT NULL,
    FOREIGN KEY (doctorId) REFERENCES doctors(id)
);

CREATE TABLE IF NOT EXISTS prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctorId INT NOT NULL,
    patientName VARCHAR(100) NOT NULL,
    diagnosis TEXT NOT NULL,
    medicine VARCHAR(100) NOT NULL,
    dosage VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctorId) REFERENCES doctors(id)
);

-- Sample data for demonstration
INSERT INTO doctors (doctorName, doctorEmail, doctorMobile, specialization)
VALUES ('Dr. Sarah Ahmed', 'sarah@gmail.com', '01712345678', 'Cardiology');

INSERT INTO doctor_availability (doctorId, availableDays, startTime, endTime)
VALUES (1, 'Saturday,Sunday,Monday', '09:00:00', '14:00:00');

INSERT INTO patients (patientName, patientEmail, patientMobile, patientAge) VALUES
('Rahim Ahmed', 'rahim@gmail.com', '01711111111', 25),
('Karim Hasan', 'karim@gmail.com', '01822222222', 40),
('Nusrat Jahan', 'nusrat@gmail.com', '01933333333', 32);

-- Past visits
INSERT INTO appointments (patientName, patientEmail, department, doctor, appointmentDate, appointmentTime, reason, status) VALUES
('Rahim Ahmed', 'rahim@gmail.com', 'Cardiology', 'Dr. Sarah Ahmed', '2026-10-10', '09:00:00', 'General checkup', 'Completed'),
('Karim Hasan', 'karim@gmail.com', 'Cardiology', 'Dr. Sarah Ahmed', '2026-09-05', '10:00:00', 'Chest discomfort', 'Completed'),
('Nusrat Jahan', 'nusrat@gmail.com', 'Cardiology', 'Dr. Sarah Ahmed', '2026-08-15', '11:00:00', 'Follow-up consultation', 'Completed');

-- Today's appointments (so Today's Schedule is not empty)
INSERT INTO appointments (patientName, patientEmail, department, doctor, appointmentDate, appointmentTime, reason, status) VALUES
('Rahim Ahmed', 'rahim@gmail.com', 'Cardiology', 'Dr. Sarah Ahmed', CURDATE(), '09:00:00', 'Regular Checkup', 'Booked'),
('Karim Hasan', 'karim@gmail.com', 'Cardiology', 'Dr. Sarah Ahmed', CURDATE(), '10:00:00', 'Chest Pain', 'Booked'),
('Nusrat Jahan', 'nusrat@gmail.com', 'Cardiology', 'Dr. Sarah Ahmed', CURDATE(), '11:00:00', 'Follow-up', 'Completed');
