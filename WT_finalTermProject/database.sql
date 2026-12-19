CREATE DATABASE IF NOT EXISTS simple_db;
USE simple_db;

DROP TABLE IF EXISTS walkin_patients;
DROP TABLE IF EXISTS appointments;

CREATE TABLE walkin_patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientName VARCHAR(100) NOT NULL,
    patientAge INT NOT NULL,
    patientMobile VARCHAR(11) NOT NULL,
    department VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    complaint TEXT NOT NULL,
    status VARCHAR(30) DEFAULT 'Waiting',
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientName VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    appointmentDate DATE NOT NULL,
    appointmentTime VARCHAR(10) NOT NULL,
    status VARCHAR(30) DEFAULT 'Booked'
);
