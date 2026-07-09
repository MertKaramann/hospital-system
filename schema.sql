-- ============================================================
-- Hospital Management System - Database Schema + Seed Data
-- ============================================================
-- NOTE ON SECURITY FIX:
-- The original project stored passwords as plain text
-- (e.g. 'miran123'). This version stores them hashed with PHP's
-- password_hash() (bcrypt). The hashes below all correspond to
-- the SAME demo password: "password123" - just so you can log
-- in and test easily. In a real system every user would of
-- course have their own unique password.
-- ============================================================

CREATE DATABASE IF NOT EXISTS dataproject;
USE dataproject;

-- Foreign keys are temporarily disabled just for this DROP/CREATE
-- block so we don't have to worry about the exact table order when
-- resetting the database (re-running this script is always safe).
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS test;
DROP TABLE IF EXISTS medications;
DROP TABLE IF EXISTS visit;
DROP TABLE IF EXISTS report;
DROP TABLE IF EXISTS laboratory;
DROP TABLE IF EXISTS department;
DROP TABLE IF EXISTS doctor;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS allergies;
DROP TABLE IF EXISTS patient;
DROP TABLE IF EXISTS user;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE user (
  userId INT NOT NULL,
  email VARCHAR(50) DEFAULT NULL,
  password VARCHAR(255) DEFAULT NULL, -- widened for bcrypt hashes
  fullName VARCHAR(100) DEFAULT NULL,
  phone VARCHAR(15) DEFAULT NULL,
  address VARCHAR(200) DEFAULT NULL,
  isPatient BOOLEAN DEFAULT NULL,
  isDoctor BOOLEAN DEFAULT NULL,
  isStaff BOOLEAN DEFAULT NULL,
  PRIMARY KEY (userId)
);

CREATE TABLE patient (
  userId INT NOT NULL,
  birthDate DATE DEFAULT NULL,
  gender VARCHAR(15) DEFAULT NULL,
  insurancePolId INT DEFAULT NULL,
  PRIMARY KEY (userId),
  FOREIGN KEY (userId) REFERENCES user(userId)
);

CREATE TABLE allergies (
  userId INT NOT NULL,
  alId INT NOT NULL,
  allergyName VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (userId, alId),
  FOREIGN KEY (userId) REFERENCES patient(userId)
);

CREATE TABLE staff (
  userId INT NOT NULL,
  role VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (userId),
  FOREIGN KEY (userId) REFERENCES user(userId)
);

CREATE TABLE doctor (
  userId INT NOT NULL,
  specialty VARCHAR(20) DEFAULT NULL,
  workingIn INT DEFAULT NULL,
  PRIMARY KEY (userId),
  FOREIGN KEY (userId) REFERENCES user(userId)
);

CREATE TABLE department (
  DepartmentId INT NOT NULL,
  name VARCHAR(100) DEFAULT NULL,
  specialty VARCHAR(100) DEFAULT NULL,
  adManagerId INT DEFAULT NULL,
  medManagerId INT DEFAULT NULL,
  PRIMARY KEY (DepartmentId)
);

ALTER TABLE doctor
ADD CONSTRAINT workingIn
FOREIGN KEY (workingIn) REFERENCES department(DepartmentId);

CREATE TABLE laboratory (
  LabId INT NOT NULL,
  name VARCHAR(100) DEFAULT NULL,
  connectedDept INT DEFAULT NULL,
  respDoctorID INT DEFAULT NULL,
  respSID INT DEFAULT NULL,
  PRIMARY KEY (LabId),
  FOREIGN KEY (connectedDept) REFERENCES department(DepartmentId),
  FOREIGN KEY (respDoctorID) REFERENCES doctor(userId),
  FOREIGN KEY (respSID) REFERENCES staff(userId)
);

CREATE TABLE report (
  reportId INT NOT NULL,
  diagnosis VARCHAR(100) DEFAULT NULL,
  billing DECIMAL(10,2) DEFAULT NULL,
  PRIMARY KEY (reportId)
);

CREATE TABLE visit (
  patientId INT NOT NULL,
  doctorId INT NOT NULL,
  date DATE NOT NULL,
  time TIME NOT NULL,
  status VARCHAR(100) DEFAULT NULL,
  reportId INT DEFAULT NULL,
  PRIMARY KEY (patientId, doctorId, date, time),
  FOREIGN KEY (patientId) REFERENCES patient(userId),
  FOREIGN KEY (doctorId) REFERENCES doctor(userId),
  FOREIGN KEY (reportId) REFERENCES report(reportId)
);

CREATE TABLE medications (
  prescriptionId INT NOT NULL,
  medicationName VARCHAR(200) NOT NULL,
  dosageInstructions VARCHAR(200) DEFAULT NULL,
  PRIMARY KEY (prescriptionId, medicationName)
);

CREATE TABLE test (
  patientId INT NOT NULL,
  doctorId INT NOT NULL,
  date DATE NOT NULL,
  time TIME NOT NULL,
  name VARCHAR(200) NOT NULL,
  labId INT DEFAULT NULL,
  result VARCHAR(500) DEFAULT NULL,
  prescriptionId INT DEFAULT NULL,
  PRIMARY KEY (patientId, doctorId, date, time, name),
  FOREIGN KEY (labId) REFERENCES laboratory(LabId),
  FOREIGN KEY (prescriptionId) REFERENCES medications(prescriptionId)
);

-- ============================================================
-- Seed data (same as original project, passwords now hashed)
-- All demo accounts use the password: password123
-- Hash generated with PHP: password_hash('password123', PASSWORD_BCRYPT)
-- ============================================================
INSERT INTO user (userId, email, password, fullName, phone, address, isPatient, isDoctor, isStaff) VALUES
(1, 'miran.altekin@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'MiranAltekin', '5115998971', 'şile meşrutiyet', 0, 0, 1),
(2, 'ezgi.baylam@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'EzgiBaylam', '5667112378', 'şile meşrutiyet', 1, 0, 0),
(3, 'yelda.gun@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'YeldaGün', '5897665340', 'maslak 4.Levent', 0, 1, 0),
(4, 'alaranazustacan@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'AlaraNazUstacan', '5789876534', 'süleymanpasa tekirdag', 0, 0, 1),
(5, 'ahmetA@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'AhmetAlsancak', '5678765490', 'zafer lüleburgaz', 1, 0, 0),
(9, 'arasyam@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'ArasYaman', '5477888543', 'çiçek çekmeköy', 0, 1, 0),
(10, 'dideuras@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'DideUras', '5477891011', 'kahve pendik', 0, 1, 0),
(11, 'uzaycan@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'UzayCan', '5337652113', 'selcan Beykoz', 0, 1, 0),
(12, 'emresever@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'EmreSever', '5327881132', 'menekşe şile', 0, 1, 0),
(13, 'miraysevgi@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'MiraySevgi', '5672312731', 'village kizilay', 0, 0, 1),
(14, 'tolgayıldız@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'TolgaYıldız', '5324551891', 'aksu gölcük', 0, 0, 1),
(15, 'görkemalp@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'GörkemAlp', '5382367624', 'şafak maslak', 0, 0, 1),
(16, 'yıldızyılmaz@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'YıldızYılmaz', '5342795465', 'inönü ankara', 0, 1, 0),
(17, 'mehmetdemir@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'MehmetDemir', '5347654589', 'bagdat kadıköy', 0, 1, 0),
(18, 'ayşesahin@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'AyşeSahin', '5386782113', 'talatpaşa şişli', 0, 1, 0),
(19, 'elifkaya@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'ElifKaya', '5312396434', 'yıldız beşiktaş', 0, 1, 0),
(20, 'zeyneparslan@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'ZeynepArslan', '5325660987', 'aydın alanya', 0, 1, 0),
(6, 'senarert@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'SenaErtürk', '5388905411', 'kemal paşa lüleburgaz', 1, 0, 0),
(7, 'efeay@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'EfeAy', '5328762134', 'zafer lüleburgaz', 1, 0, 0),
(8, 'alyaaltekin@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'AlyaAltekin', '5467889437', 'papatya beylikdüzü', 1, 0, 0),
(21, 'ahmetsahin@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'AhmetŞahin', '5314337061', 'istiklal beyoğlu', 1, 0, 0),
(22, 'emirgüven@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'EmirGüven', '5447658971', 'alsancak konak', 1, 0, 0),
(23, 'erdembaylam@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'ErdemBaylam', '5413592832', 'kazımdirik bornova', 1, 0, 0),
(24, 'denizyuce@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'DenizYuce', '5377683245', 'evka bornova', 1, 0, 0),
(25, 'eyluldemir@gmail.com', '$2y$12$MbsopLLbkweax7jI5fkbhuA0LIFOkVGP9nydweEGOkolFITdMPNBW', 'EylulDemir', '5356987123', 'nişantaşı şişli', 1, 0, 0);

INSERT INTO patient (userId, birthDate, gender, insurancePolId) VALUES
(2, '2001-05-01', 'Female', 123456),
(5, '1999-07-18', 'Male', 123457),
(6, '2005-09-11', 'Female', 123458),
(7, '2000-11-11', 'Male', 123459),
(8, '2002-12-08', 'Female', 123460),
(21, '1998-04-12', 'Male', 123461),
(22, '2004-05-05', 'Male', 123462),
(23, '2005-07-14', 'Male', 123463),
(24, '2001-02-17', 'Male', 123464),
(25, '2001-09-04', 'Female', 123465);

INSERT INTO allergies (userId, alId, allergyName) VALUES
(2, 1, 'Peanut'),
(5, 1, 'Pollen'),
(6, 1, 'Shellfish'),
(7, 1, 'Dust'),
(8, 1, 'Penicillin');

INSERT INTO staff (userId, role) VALUES
(1, 'Administrative Manager'),
(4, 'Patient Registration Clerk'),
(13, 'Finance Specialist'),
(14, 'Laboratory Supervisor'),
(15, 'Front Desk Assistant');

INSERT INTO department (DepartmentId, name, specialty, adManagerId, medManagerId) VALUES
(1, 'Cardiology', 'Heart and Vascular Diseases', 1, 3),
(2, 'Gastroenterology', 'Digestive System Disorders', 4, 9),
(3, 'Neurology', 'Nervous System Disorders', 13, 10),
(4, 'Orthopedics', 'Musculoskeletal System', 14, 11),
(5, 'Pediatrics', 'Child Health and Diseases', 15, 12);

INSERT INTO doctor (userId, specialty, workingIn) VALUES
(3, 'Cardiology', 1),
(9, 'Gastroenterology', 2),
(10, 'Neurology', 3),
(11, 'Orthopedics', 4),
(12, 'Pediatrics', 5),
(16, 'Oncology', 4),
(17, 'Radiology', 1),
(18, 'Anesthesiology', 3),
(19, 'Psychiatry', 1),
(20, 'Endocrinology', 5);

INSERT INTO laboratory (LabId, name, connectedDept, respDoctorID, respSID) VALUES
(1, 'Cardiology Lab', 1, 3, 1),
(2, 'Gastroentrology Lab', 2, 9, 4),
(3, 'Neurology Lab', 3, 10, 13),
(4, 'Orthopedics Lab', 4, 11, 14),
(5, 'Pediatrics Lab', 5, 12, 15);

INSERT INTO report (reportId, diagnosis, billing) VALUES
(1, 'Hypertension', 120.00),
(2, 'Gastritis', 90.50),
(3, 'Migraine', 110.75),
(4, 'Fractured Arm', 150.00),
(5, 'Bronchitis', 95.25),
(6, 'Hypertension', 120.00),
(7, 'Gastritis', 90.00),
(8, 'Migraine', 110.00),
(9, 'Fractured Wrist', 200.00),
(10, 'Pediatric Checkup', 70.00);

INSERT INTO visit (patientId, doctorId, date, time, status, reportId) VALUES
(2, 3, '2025-05-01', '10:00:00', 'Completed', 1),
(5, 9, '2025-05-02', '11:30:00', 'Pending', 2),
(6, 10, '2025-05-03', '09:45:00', 'Completed', 3),
(7, 11, '2025-05-04', '14:00:00', 'Cancelled', 4),
(8, 12, '2025-05-05', '08:30:00', 'Completed', 5),
(21, 16, '2025-05-06', '10:30:00', 'Completed', 6),
(22, 17, '2025-05-06', '13:00:00', 'Pending', 7),
(23, 18, '2025-05-07', '15:00:00', 'Completed', 8),
(24, 19, '2025-05-07', '16:30:00', 'No Show', 9),
(25, 20, '2025-05-08', '12:15:00', 'Completed', 10);

INSERT INTO medications (prescriptionId, medicationName, dosageInstructions) VALUES
(1, 'Paracetamol', 'Take 1 tablet every 6 hours after meals'),
(1, 'Vitamin C', 'Take 1 tablet daily in the morning'),
(2, 'Omeprazole', 'Take 1 capsule before breakfast'),
(3, 'Ibuprofen', 'Take 1 tablet every 8 hours with food'),
(4, 'Antibiotic X', 'Complete the full 7-day course as prescribed');

INSERT INTO test (patientId, doctorId, date, time, name, labId, result, prescriptionId) VALUES
(2, 3, '2025-05-01', '10:00:00', 'Blood Test', 1, 'Normal hemoglobin level', 1),
(5, 9, '2025-05-02', '11:30:00', 'Urine Test', 2, 'No infection found', 1),
(6, 10, '2025-05-03', '09:45:00', 'MRI Scan', 3, 'No abnormalities detected', 2),
(7, 11, '2025-05-04', '14:00:00', 'X-Ray', 4, 'Minor fracture on wrist', 3),
(8, 12, '2025-05-05', '08:30:00', 'Allergy Test', 5, 'Positive for pollen allergy', 4);
