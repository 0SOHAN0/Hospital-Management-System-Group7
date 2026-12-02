-- ============================================================
-- HOSPITAL MANAGEMENT DATABASE SYSTEM
-- CSE303 Lab Mini Project - Task 6
-- Group 7, Section 7
-- ============================================================

DROP DATABASE IF EXISTS hospital_management;
CREATE DATABASE hospital_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE hospital_management;

-- ------------------------------------------------------------
-- 1. DEPARTMENT
-- ------------------------------------------------------------
CREATE TABLE Department (
    Department_Id        INT AUTO_INCREMENT PRIMARY KEY,
    Department_Name      VARCHAR(50)  NOT NULL UNIQUE,
    Location             VARCHAR(100),
    Contact_Number       VARCHAR(15),
    Head_Of_Department   INT NULL           -- FK added later (circular with Doctor)
);

-- ------------------------------------------------------------
-- 2. DOCTOR
-- ------------------------------------------------------------
CREATE TABLE Doctor (
    Doctor_Id            INT AUTO_INCREMENT PRIMARY KEY,
    Full_Name            VARCHAR(50)  NOT NULL,
    Specialization       VARCHAR(50),
    Phone_Number         VARCHAR(15)  NOT NULL UNIQUE,
    Email                VARCHAR(50)  UNIQUE,
    Qualification        VARCHAR(50),
    Joining_Date         DATE,
    Consultation_Fee     DECIMAL(10,2) DEFAULT 0.00,
    Employment_Status    VARCHAR(20)  DEFAULT 'Active',
    Department_Id        INT NOT NULL,
    CONSTRAINT fk_doctor_dept
        FOREIGN KEY (Department_Id) REFERENCES Department(Department_Id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- Now add the circular FK: Department.Head_Of_Department -> Doctor.Doctor_Id
ALTER TABLE Department
    ADD CONSTRAINT fk_dept_head
    FOREIGN KEY (Head_Of_Department) REFERENCES Doctor(Doctor_Id)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- ------------------------------------------------------------
-- 3. PATIENT
-- ------------------------------------------------------------
CREATE TABLE Patient (
    Patient_Id           INT AUTO_INCREMENT PRIMARY KEY,
    Full_Name            VARCHAR(50)  NOT NULL,
    Gender               CHAR(1)      CHECK (Gender IN ('M','F','O')),
    Date_Of_Birth        DATE,
    Blood_Group          VARCHAR(5),
    Address              VARCHAR(150),
    Phone_Number         VARCHAR(15)  NOT NULL UNIQUE,
    Emergency_Contact    VARCHAR(15),
    Registration_Date    DATE         DEFAULT (CURRENT_DATE)
);

-- ------------------------------------------------------------
-- 4. APPOINTMENT
-- ------------------------------------------------------------
CREATE TABLE Appointment (
    Appointment_Id       INT AUTO_INCREMENT PRIMARY KEY,
    Appointment_Date     DATE NOT NULL,
    Appointment_Time     TIME NOT NULL,
    Purpose              VARCHAR(100),
    Status               VARCHAR(20) DEFAULT 'Scheduled'
                          CHECK (Status IN ('Scheduled','Completed','Cancelled','NoShow')),
    Consultation_Notes   TEXT,
    Patient_Id           INT NOT NULL,
    Doctor_Id            INT NOT NULL,
    CONSTRAINT fk_appt_patient
        FOREIGN KEY (Patient_Id) REFERENCES Patient(Patient_Id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_appt_doctor
        FOREIGN KEY (Doctor_Id) REFERENCES Doctor(Doctor_Id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 5. TREATMENT
-- ------------------------------------------------------------
CREATE TABLE Treatment (
    Treatment_Id             INT AUTO_INCREMENT PRIMARY KEY,
    Diagnosis_Details        TEXT,
    Prescribed_Medicines     TEXT,
    Treatment_Date           DATE NOT NULL,
    Follow_up_Instructions   TEXT,
    Patient_Id               INT NOT NULL,
    Doctor_Id                INT NOT NULL,
    CONSTRAINT fk_treat_patient
        FOREIGN KEY (Patient_Id) REFERENCES Patient(Patient_Id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_treat_doctor
        FOREIGN KEY (Doctor_Id) REFERENCES Doctor(Doctor_Id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 6. NURSE
-- ------------------------------------------------------------
CREATE TABLE Nurse (
    Nurse_Id         INT AUTO_INCREMENT PRIMARY KEY,
    Nurse_FullName   VARCHAR(100) NOT NULL,
    Phone_Number     VARCHAR(100) NOT NULL UNIQUE,
    Department_Id    INT NOT NULL,
    CONSTRAINT fk_nurse_dept
        FOREIGN KEY (Department_Id) REFERENCES Department(Department_Id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 7. MEDICINE  (improved: Medicine_Id PK, Name UNIQUE)
-- ------------------------------------------------------------
CREATE TABLE Medicine (
    Medicine_Id        INT AUTO_INCREMENT PRIMARY KEY,
    Medicine_Name      VARCHAR(50)  NOT NULL UNIQUE,
    Medicine_Price     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    Medicine_Strength  INT
);

-- ------------------------------------------------------------
-- 8. BILLING
-- ------------------------------------------------------------
CREATE TABLE Billing (
    Bill_Id          INT AUTO_INCREMENT PRIMARY KEY,
    Patient_Id       INT NOT NULL,
    Bill_Date        DATE NOT NULL,
    Total_Charge     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    Discount         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    Tax              DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    Final_Amount     DECIMAL(10,2) GENERATED ALWAYS AS
                     (Total_Charge - Discount + Tax) STORED,
    Payment_Method   VARCHAR(30),                -- fixed: was DECIMAL in report
    Payment_Status   VARCHAR(20) DEFAULT 'Pending',  -- fixed: was DECIMAL in report
    CONSTRAINT fk_billing_patient
        FOREIGN KEY (Patient_Id) REFERENCES Patient(Patient_Id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 9. ROOM
-- ------------------------------------------------------------
CREATE TABLE Room (
    Room_Id              INT AUTO_INCREMENT PRIMARY KEY,
    Room_Number          VARCHAR(10) NOT NULL UNIQUE,
    Room_Type            VARCHAR(30),
    Capacity             INT DEFAULT 1,
    Daily_Charge         DECIMAL(10,2) DEFAULT 0.00,
    Availability_Status  VARCHAR(20) DEFAULT 'Available'  -- fixed: was DECIMAL
                          CHECK (Availability_Status IN ('Available','Unavailable'))
);

-- ------------------------------------------------------------
-- 10. PRESCRIPTION
-- ------------------------------------------------------------
CREATE TABLE Prescription (
    Prescription_Id  INT AUTO_INCREMENT PRIMARY KEY,
    Treatment_Id     INT NOT NULL,
    Medicine_Id      INT NOT NULL,
    Dosage           INT,
    Duration_Days    INT,
    CONSTRAINT fk_presc_treatment
        FOREIGN KEY (Treatment_Id) REFERENCES Treatment(Treatment_Id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_presc_medicine
        FOREIGN KEY (Medicine_Id) REFERENCES Medicine(Medicine_Id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 11. ADMISSION
-- ------------------------------------------------------------
CREATE TABLE Admission (
    Admission_Id       INT AUTO_INCREMENT PRIMARY KEY,
    Patient_Id         INT NOT NULL,
    Room_Id            INT NOT NULL,
    Admission_Date     DATE NOT NULL,
    Discharge_Date     DATE NULL,
    Admission_Status   VARCHAR(20) DEFAULT 'Admitted'
                        CHECK (Admission_Status IN ('Admitted','Discharged')),
    CONSTRAINT fk_adm_patient
        FOREIGN KEY (Patient_Id) REFERENCES Patient(Patient_Id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_adm_room
        FOREIGN KEY (Room_Id) REFERENCES Room(Room_Id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 12. APPOINTMENT_LOG  (for delete trigger)
-- ------------------------------------------------------------
CREATE TABLE Appointment_Log (
    Log_Id              INT AUTO_INCREMENT PRIMARY KEY,
    Appointment_Id      INT NOT NULL,
    Appointment_Date    DATE NOT NULL,
    Appointment_Time    TIME NOT NULL,
    Purpose             VARCHAR(100),
    Status              VARCHAR(20) NOT NULL,
    Consultation_Notes  TEXT,
    Deletion_DateTime   DATETIME NOT NULL
);

-- ============================================================
-- TRIGGERS (Task 2)
-- ============================================================

DELIMITER //

-- Trigger A: prevent admission to unavailable room
CREATE TRIGGER Check_Room_Availability
BEFORE INSERT ON Admission
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1 FROM Room
        WHERE Room_Id = NEW.Room_Id
          AND Availability_Status = 'Unavailable'
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Room is unavailable. Admission cannot be completed.';
    END IF;
END //

-- Trigger B: recalculate Final_Amount on update of Billing
-- (Final_Amount is a STORED generated column in MySQL 5.7+;
--  we keep a soft version for MySQL 5.6 compatibility, but in
--  MySQL 8 the generated column does it automatically.
--  To avoid conflict, we skip this trigger on MySQL 8.)
-- NOTE: This trigger only runs on MySQL 5.6 / MariaDB if you
--       changed Final_Amount to a plain DECIMAL column.
--       We are using MySQL 8 generated column, so this trigger
--       is included only as documentation. Uncomment only if
--       you replace the generated column with a plain one.

-- CREATE TRIGGER Recalculate_Final_Amount
-- BEFORE UPDATE ON Billing
-- FOR EACH ROW
-- BEGIN
--     SET NEW.Final_Amount = NEW.Total_Charge + NEW.Tax - NEW.Discount;
-- END //

-- Trigger C: log deleted appointments
CREATE TRIGGER Log_Deleted_Appointment
AFTER DELETE ON Appointment
FOR EACH ROW
BEGIN
    INSERT INTO Appointment_Log
        (Appointment_Id, Appointment_Date, Appointment_Time,
         Purpose, Status, Consultation_Notes, Deletion_DateTime)
    VALUES
        (OLD.Appointment_Id, OLD.Appointment_Date, OLD.Appointment_Time,
         OLD.Purpose, OLD.Status, OLD.Consultation_Notes, NOW());
END //

DELIMITER ;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Departments (Head_Of_Department will be set after doctors)
INSERT INTO Department (Department_Name, Location, Contact_Number) VALUES
('Cardiology',   'Block A, 2nd Floor', '01711111111'),
('Neurology',    'Block B, 3rd Floor', '01722222222'),
('Orthopedics',  'Block C, 1st Floor', '01733333333'),
('Pediatrics',   'Block A, 1st Floor', '01744444444'),
('Emergency',    'Ground Floor',       '01755555555');

-- Doctors
INSERT INTO Doctor
    (Full_Name, Specialization, Phone_Number, Email, Qualification,
     Joining_Date, Consultation_Fee, Employment_Status, Department_Id)
VALUES
('Dr. Rahman Ahmed',    'Cardiologist',   '01811111111', 'rahman@hosp.com',  'MBBS, FCPS', '2015-03-10', 1500.00, 'Active', 1),
('Dr. Sadia Karim',     'Neurologist',    '01822222222', 'sadia@hosp.com',   'MBBS, MD',   '2016-07-21', 1200.00, 'Active', 2),
('Dr. Imran Hossain',   'Orthopedic',     '01833333333', 'imran@hosp.com',   'MBBS, MS',   '2014-01-15',  900.00, 'Active', 3),
('Dr. Nusrat Jahan',    'Pediatrician',   '01844444444', 'nusrat@hosp.com',  'MBBS, DCH',  '2017-09-05', 1000.00, 'Active', 4),
('Dr. Tanvir Islam',    'Emergency Med.', '01855555555', 'tanvir@hosp.com',  'MBBS',       '2018-02-11', 1100.00, 'Active', 5),
('Dr. Farhana Akter',   'Cardiologist',   '01866666666', 'farhana@hosp.com', 'MBBS, FCPS', '2019-11-30', 1800.00, 'Active', 1),
('Dr. Rafiq Uddin',     'Neurologist',    '01877777777', 'rafiq@hosp.com',   'MBBS, MD',   '2020-06-15', 1300.00, 'Active', 2);

-- Set Head of Department
UPDATE Department SET Head_Of_Department = 1 WHERE Department_Id = 1;
UPDATE Department SET Head_Of_Department = 2 WHERE Department_Id = 2;
UPDATE Department SET Head_Of_Department = 3 WHERE Department_Id = 3;
UPDATE Department SET Head_Of_Department = 4 WHERE Department_Id = 4;
UPDATE Department SET Head_Of_Department = 5 WHERE Department_Id = 5;

-- Patients
INSERT INTO Patient
    (Full_Name, Gender, Date_Of_Birth, Blood_Group, Address, Phone_Number,
     Emergency_Contact, Registration_Date)
VALUES
('Md. Rakib Rahman',   'M', '1990-05-12', 'O+',  'Mirpur, Dhaka',    '01911111111', '01910000001', '2026-01-05'),
('Sumaiya Rahman',     'F', '1995-08-22', 'A+',  'Dhanmondi, Dhaka', '01922222222', '01910000002', '2026-02-11'),
('Abdul Karim',        'M', '1980-12-01', 'B+',  'Uttara, Dhaka',    '01933333333', '01910000003', '2026-03-20'),
('Fatema Begum',       'F', '1972-03-14', 'AB+', 'Gulshan, Dhaka',   '01944444444', '01910000004', '2026-04-01'),
('Hasan Mahmud',       'M', '2000-07-09', 'O-',  'Banani, Dhaka',    '01955555555', '01910000005', '2026-05-15'),
('Jannatul Ferdous',   'F', '1998-11-30', 'A-',  'Mohammadpur',      '01966666666', '01910000006', '2026-06-10'),
('Sadia Rahman',       'F', '2002-02-18', 'B-',  'Bashundhara',      '01977777777', '01910000007', '2026-07-22'),
('Kazi Nazrul Islam',  'M', '1988-04-25', 'O+',  'Wari, Dhaka',      '01988888888', '01910000008', '2026-08-30');

-- Rooms
INSERT INTO Room (Room_Number, Room_Type, Capacity, Daily_Charge, Availability_Status) VALUES
('101', 'General',     2, 1500.00, 'Available'),
('102', 'General',     2, 1500.00, 'Available'),
('201', 'Cabin',       1, 4000.00, 'Available'),
('202', 'Cabin',       1, 4000.00, 'Available'),
('301', 'ICU',         1, 8000.00, 'Available');

-- Admissions
INSERT INTO Admission (Patient_Id, Room_Id, Admission_Date, Discharge_Date, Admission_Status) VALUES
(1, 1, '2026-10-01', '2026-10-05', 'Discharged'),
(2, 2, '2026-10-10', NULL,         'Admitted'),
(3, 3, '2026-10-15', NULL,         'Admitted'),
(4, 4, '2026-10-20', '2026-10-25', 'Discharged');

-- Mark occupied rooms
UPDATE Room SET Availability_Status = 'Unavailable' WHERE Room_Id IN (2, 3);

-- Nurses
INSERT INTO Nurse (Nurse_FullName, Phone_Number, Department_Id) VALUES
('Rina Sultana',   '01611111111', 1),
('Mina Akter',     '01622222222', 2),
('Shirin Akter',   '01633333333', 3);

-- Medicines
INSERT INTO Medicine (Medicine_Name, Medicine_Price, Medicine_Strength) VALUES
('Napa',        2.00,   500),
('Seclo',      10.00,   20),
('Monas',     120.00,   10),
('Ace',         5.00,   500);

-- Appointments
INSERT INTO Appointment
    (Appointment_Date, Appointment_Time, Purpose, Status, Consultation_Notes, Patient_Id, Doctor_Id)
VALUES
('2026-12-05', '10:00:00', 'Chest pain',       'Scheduled', NULL,                 1, 1),
('2026-12-05', '11:30:00', 'Follow-up',        'Scheduled', NULL,                 2, 2),
('2026-12-06', '09:00:00', 'Knee pain',        'Scheduled', NULL,                 3, 3),
('2026-12-07', '14:00:00', 'Fever',            'Scheduled', NULL,                 4, 4),
('2026-12-08', '16:30:00', 'Emergency checkup', 'Completed', 'Stable, discharged', 5, 5),
('2026-12-09', '12:00:00', 'Headache',         'Completed', 'Prescribed rest',    7, 2);

-- Treatments
INSERT INTO Treatment
    (Diagnosis_Details, Prescribed_Medicines, Treatment_Date, Follow_up_Instructions, Patient_Id, Doctor_Id)
VALUES
('Mild hypertension',        'Napa, Seclo',      '2026-11-01', 'Recheck in 2 weeks', 1, 1),
('Migraine',                 'Monas',            '2026-11-05', 'Avoid stress',       2, 2),
('Fracture (left tibia)',    'Ace, Seclo',       '2026-11-10', 'Physiotherapy',      3, 3),
('Viral fever',              'Napa',             '2026-11-15', 'Rest 3 days',        4, 4),
('Cardiac checkup',          'Monas',            '2026-11-20', 'ECG next visit',     7, 2);

-- Prescriptions
INSERT INTO Prescription (Treatment_Id, Medicine_Id, Dosage, Duration_Days) VALUES
(1, 1, 1, 7),
(1, 2, 1, 5),
(2, 3, 1, 10),
(3, 4, 2, 14),
(4, 1, 1, 3);

-- Bills
INSERT INTO Billing
    (Patient_Id, Bill_Date, Total_Charge, Discount, Tax, Payment_Method, Payment_Status)
VALUES
(1, '2026-11-01', 5000.00,  200.00, 250.00, 'Cash',   'Paid'),
(2, '2026-11-05', 3000.00,  100.00, 150.00, 'Card',   'Paid'),
(3, '2026-11-10', 8000.00,  500.00, 400.00, 'bKash',  'Pending'),
(4, '2026-11-15', 2000.00,    0.00, 100.00, 'Cash',   'Paid'),
(7, '2026-11-20', 4500.00,  300.00, 225.00, 'Card',   'Pending');

-- ============================================================
-- VERIFY
-- ============================================================
SELECT 'Database created successfully!' AS Status;
SELECT COUNT(*) AS Departments FROM Department;
SELECT COUNT(*) AS Doctors     FROM Doctor;
SELECT COUNT(*) AS Patients    FROM Patient;
SELECT COUNT(*) AS Appointments FROM Appointment;
SELECT COUNT(*) AS Bills       FROM Billing;