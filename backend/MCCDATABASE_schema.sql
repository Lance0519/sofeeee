-- ======================================================
-- COMPLETE DATABASE SCHEMA FOR MCCDATABASE
-- M.C DENTAL CLINIC Appointment System
-- WITH AUDIT LOG SYSTEM
-- ======================================================

USE MCCDATABASE;
GO

-- Drop existing tables if they exist (in correct order due to foreign keys)
IF OBJECT_ID('trg_patients_insert', 'TR') IS NOT NULL DROP TRIGGER trg_patients_insert;
IF OBJECT_ID('trg_patients_update', 'TR') IS NOT NULL DROP TRIGGER trg_patients_update;
IF OBJECT_ID('trg_patients_delete', 'TR') IS NOT NULL DROP TRIGGER trg_patients_delete;
IF OBJECT_ID('trg_doctors_insert', 'TR') IS NOT NULL DROP TRIGGER trg_doctors_insert;
IF OBJECT_ID('trg_doctors_update', 'TR') IS NOT NULL DROP TRIGGER trg_doctors_update;
IF OBJECT_ID('trg_doctors_delete', 'TR') IS NOT NULL DROP TRIGGER trg_doctors_delete;
IF OBJECT_ID('trg_services_insert', 'TR') IS NOT NULL DROP TRIGGER trg_services_insert;
IF OBJECT_ID('trg_services_update', 'TR') IS NOT NULL DROP TRIGGER trg_services_update;
IF OBJECT_ID('trg_services_delete', 'TR') IS NOT NULL DROP TRIGGER trg_services_delete;
IF OBJECT_ID('trg_appointments_insert', 'TR') IS NOT NULL DROP TRIGGER trg_appointments_insert;
IF OBJECT_ID('trg_appointments_update', 'TR') IS NOT NULL DROP TRIGGER trg_appointments_update;
IF OBJECT_ID('trg_appointments_delete', 'TR') IS NOT NULL DROP TRIGGER trg_appointments_delete;

IF OBJECT_ID('session_images', 'U') IS NOT NULL DROP TABLE session_images;
IF OBJECT_ID('medical_history', 'U') IS NOT NULL DROP TABLE medical_history;
IF OBJECT_ID('promotions', 'U') IS NOT NULL DROP TABLE promotions;
IF OBJECT_ID('clinic_schedule', 'U') IS NOT NULL DROP TABLE clinic_schedule;
IF OBJECT_ID('appointments', 'U') IS NOT NULL DROP TABLE appointments;
IF OBJECT_ID('schedules', 'U') IS NOT NULL DROP TABLE schedules;
IF OBJECT_ID('services', 'U') IS NOT NULL DROP TABLE services;
IF OBJECT_ID('doctors', 'U') IS NOT NULL DROP TABLE doctors;
IF OBJECT_ID('patients', 'U') IS NOT NULL DROP TABLE patients;
IF OBJECT_ID('users', 'U') IS NOT NULL DROP TABLE users;
IF OBJECT_ID('audit_log', 'U') IS NOT NULL DROP TABLE audit_log;
GO

-- ======================================================
-- USERS TABLE
-- ======================================================
CREATE TABLE users (
    id VARCHAR(50) PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('admin', 'staff')),
    email VARCHAR(255) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE()
);

-- ======================================================
-- PATIENTS TABLE
-- ======================================================
CREATE TABLE patients (
    id VARCHAR(50) PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'patient',
    email VARCHAR(255) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    date_of_birth DATE,
    address NVARCHAR(MAX),
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE()
);

-- ======================================================
-- DOCTORS TABLE
-- ======================================================
CREATE TABLE doctors (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    specialty VARCHAR(255) NOT NULL,
    available BIT DEFAULT 1,
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE()
);

-- ======================================================
-- SERVICES TABLE
-- ======================================================
CREATE TABLE services (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description NVARCHAR(MAX),
    duration VARCHAR(50),
    price VARCHAR(100),
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE()
);

-- ======================================================
-- APPOINTMENTS TABLE
-- ======================================================
CREATE TABLE appointments (
    id VARCHAR(50) PRIMARY KEY,
    patient_id VARCHAR(50) NOT NULL,
    doctor_id VARCHAR(50) NOT NULL,
    service_id VARCHAR(50) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status VARCHAR(20) DEFAULT 'pending' CHECK (status IN ('pending', 'confirmed', 'completed', 'cancelled')),
    notes NVARCHAR(MAX),
    treatment NVARCHAR(MAX),
    remarks NVARCHAR(MAX),
    created_by VARCHAR(50),
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- ======================================================
-- SCHEDULES TABLE
-- ======================================================
CREATE TABLE schedules (
    id VARCHAR(50) PRIMARY KEY,
    doctor_id VARCHAR(50) NOT NULL,
    day_of_week VARCHAR(20) NOT NULL CHECK (day_of_week IN ('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')),
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- ======================================================
-- MEDICAL HISTORY TABLE
-- ======================================================
CREATE TABLE medical_history (
    id VARCHAR(50) PRIMARY KEY,
    patient_id VARCHAR(50) NOT NULL,
    service_id VARCHAR(50),
    doctor_id VARCHAR(50),
    service_name VARCHAR(255),
    doctor_name VARCHAR(255),
    record_date DATE NOT NULL,
    record_time TIME NOT NULL,
    treatment NVARCHAR(MAX) NOT NULL,
    remarks NVARCHAR(MAX),
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL
);

-- ======================================================
-- SESSION IMAGES TABLE
-- ======================================================
CREATE TABLE session_images (
    id VARCHAR(50) PRIMARY KEY,
    patient_id VARCHAR(50) NOT NULL,
    session_id VARCHAR(50),
    session_title VARCHAR(255),
    image_url NVARCHAR(MAX) NOT NULL,
    photo_date DATE NOT NULL,
    procedure VARCHAR(255),
    dentist VARCHAR(255),
    photo_type VARCHAR(50),
    label VARCHAR(255),
    description NVARCHAR(MAX),
    uploaded_at DATETIME DEFAULT GETDATE()
);

-- ======================================================
-- PROMOTIONS TABLE
-- ======================================================
CREATE TABLE promotions (
    id VARCHAR(50) PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description NVARCHAR(MAX),
    discount VARCHAR(100),
    original_price VARCHAR(100),
    promo_price VARCHAR(100),
    valid_until DATE,
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE()
);

-- ======================================================
-- CLINIC SCHEDULE TABLE
-- ======================================================
CREATE TABLE clinic_schedule (
    id INT IDENTITY(1,1) PRIMARY KEY,
    day_of_week VARCHAR(20) UNIQUE NOT NULL CHECK (day_of_week IN ('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')),
    is_open BIT DEFAULT 1,
    start_time TIME,
    end_time TIME,
    updated_at DATETIME DEFAULT GETDATE()
);

-- ======================================================
-- AUDIT LOG TABLE
-- ======================================================
CREATE TABLE audit_log (
    id INT IDENTITY(1,1) PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    action_type VARCHAR(50) NOT NULL CHECK (action_type IN ('INSERT', 'UPDATE', 'DELETE', 'LOGIN', 'LOGOUT')),
    table_name VARCHAR(100) NOT NULL,
    record_id VARCHAR(50),
    description NVARCHAR(MAX),
    ip_address VARCHAR(50),
    timestamp DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ======================================================
-- INDEXES
-- ======================================================
CREATE INDEX idx_appointments_patient ON appointments(patient_id);
CREATE INDEX idx_appointments_doctor ON appointments(doctor_id);
CREATE INDEX idx_appointments_date ON appointments(appointment_date);
CREATE INDEX idx_schedules_doctor ON schedules(doctor_id);
CREATE INDEX idx_medical_history_patient ON medical_history(patient_id);
CREATE INDEX idx_session_images_patient ON session_images(patient_id);
GO

-- ======================================================
-- DEFAULT DATA
-- ======================================================
INSERT INTO clinic_schedule (day_of_week, is_open, start_time, end_time) VALUES
('Monday', 1, '09:00', '18:00'),
('Tuesday', 1, '09:00', '18:00'),
('Wednesday', 1, '09:00', '18:00'),
('Thursday', 1, '09:00', '18:00'),
('Friday', 1, '09:00', '18:00'),
('Saturday', 1, '09:00', '18:00'),
('Sunday', 0, '09:00', '18:00');
GO

INSERT INTO users (id, username, password, role, email, full_name) VALUES
('admin001', 'admin', 'admin123', 'admin', 'admin@clinic.com', 'System Administrator'),
('staff001', 'staff', 'staff123', 'staff', 'staff@clinic.com', 'Jane Smith');
GO

INSERT INTO patients (id, username, password, role, email, full_name, phone, date_of_birth, address) VALUES
('pat001', 'patient', 'patient123', 'patient', 'patient@example.com', 'John Doe', '555-0100', '1990-01-01', '123 Main St');
GO

INSERT INTO doctors (id, name, specialty, available) VALUES
('doc001', 'Dr. Maria Cruz', 'General Dentistry', 1),
('doc002', 'Dr. Carlos Santos', 'Orthodontics', 1),
('doc003', 'Dr. Ana Reyes', 'Oral Surgery', 1);
GO

INSERT INTO services (id, name, description, duration, price) VALUES
('srv001', 'Metallic Braces', 'Traditional metal braces for teeth alignment', '60 mins', '₱25,000 - ₱40,000'),
('srv002', 'Ceramic Braces', 'Tooth-colored braces for a more aesthetic look', '60 mins', '₱35,000 - ₱50,000'),
('srv003', 'Veneers', 'Thin shells to improve tooth appearance', '90 mins', '₱8,000 - ₱15,000 per tooth'),
('srv004', 'Fixed Bridge', 'Permanent dental bridge to replace missing teeth', '60 mins', '₱15,000 - ₱25,000'),
('srv005', 'Jacket Crown', 'Full coverage crown for damaged teeth', '45 mins', '₱8,000 - ₱12,000'),
('srv006', 'Oral Surgery', 'Surgical procedures for dental issues', '90 mins', '₱5,000 - ₱20,000'),
('srv007', 'Restoration', 'Dental fillings and tooth restoration', '30 mins', '₱1,500 - ₱3,000'),
('srv008', 'Dentures', 'Complete or partial removable dentures', '60 mins', '₱15,000 - ₱30,000'),
('srv009', 'Flexi Dentures', 'Flexible, comfortable partial dentures', '60 mins', '₱18,000 - ₱35,000'),
('srv010', 'Root Canal', 'Treatment for infected tooth pulp', '90 mins', '₱5,000 - ₱12,000'),
('srv011', 'Teeth Whitening', 'Professional teeth bleaching service', '60 mins', '₱8,000 - ₱15,000'),
('srv012', 'Panoramic X-Ray', 'Full mouth X-ray imaging', '15 mins', '₱800 - ₱1,500'),
('srv013', 'Periapical X-Ray', 'Detailed X-ray of specific tooth', '10 mins', '₱300 - ₱500'),
('srv014', 'Tooth Extraction', 'Removal of damaged or problematic teeth', '30 mins', '₱1,000 - ₱5,000');
GO

-- ======================================================
-- AUDIT LOG TRIGGERS
-- ======================================================

-- Patients
CREATE TRIGGER trg_patients_insert ON patients AFTER INSERT
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'INSERT', 'patients', id, 'Inserted new patient record' FROM inserted;
END;
GO

CREATE TRIGGER trg_patients_update ON patients AFTER UPDATE
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'UPDATE', 'patients', id, 'Updated patient record' FROM inserted;
END;
GO

CREATE TRIGGER trg_patients_delete ON patients AFTER DELETE
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'DELETE', 'patients', id, 'Deleted patient record' FROM deleted;
END;
GO

-- Doctors
CREATE TRIGGER trg_doctors_insert ON doctors AFTER INSERT
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'INSERT', 'doctors', id, 'Inserted new doctor record' FROM inserted;
END;
GO

CREATE TRIGGER trg_doctors_update ON doctors AFTER UPDATE
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'UPDATE', 'doctors', id, 'Updated doctor record' FROM inserted;
END;
GO

CREATE TRIGGER trg_doctors_delete ON doctors AFTER DELETE
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'DELETE', 'doctors', id, 'Deleted doctor record' FROM deleted;
END;
GO

-- Services
CREATE TRIGGER trg_services_insert ON services AFTER INSERT
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'INSERT', 'services', id, 'Inserted new service record' FROM inserted;
END;
GO

CREATE TRIGGER trg_services_update ON services AFTER UPDATE
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'UPDATE', 'services', id, 'Updated service record' FROM inserted;
END;
GO

CREATE TRIGGER trg_services_delete ON services AFTER DELETE
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'DELETE', 'services', id, 'Deleted service record' FROM deleted;
END;
GO

-- Appointments
CREATE TRIGGER trg_appointments_insert ON appointments AFTER INSERT
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'INSERT', 'appointments', id, 'Inserted new appointment' FROM inserted;
END;
GO

CREATE TRIGGER trg_appointments_update ON appointments AFTER UPDATE
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'UPDATE', 'appointments', id, 'Updated appointment record' FROM inserted;
END;
GO

CREATE TRIGGER trg_appointments_delete ON appointments AFTER DELETE
AS
BEGIN
    INSERT INTO audit_log (user_id, action_type, table_name, record_id, description)
    SELECT SYSTEM_USER, 'DELETE', 'appointments', id, 'Deleted appointment record' FROM deleted;
END;
GO

PRINT 'Database schema and audit log system created successfully!';
PRINT 'All main tables now have automatic audit tracking for insert, update, and delete actions.';
GO
