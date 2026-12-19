CREATE DATABASE IF NOT EXISTS simple_db;
USE simple_db;

CREATE TABLE walkin_patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL,
    age INT NOT NULL,
    mobile VARCHAR(11) NOT NULL,
    department VARCHAR(50) NOT NULL,
    doctor VARCHAR(60) NOT NULL,
    complaint TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(60) NOT NULL,
    department VARCHAR(50) NOT NULL,
    doctor VARCHAR(60) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);r