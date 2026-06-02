-- Sistema de Citas Médicas - Database Schema (PostgreSQL)
-- Basado en "Skills Cerebro" V3.0 + Flujo Triage Avanzado

-- 1. Limpieza Inicial y Extensiones
DROP TABLE IF EXISTS activity_log CASCADE;
DROP TABLE IF EXISTS appointments CASCADE;
DROP TABLE IF EXISTS doctors CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS patients CASCADE;
DROP TABLE IF EXISTS specialties CASCADE;
DROP TABLE IF EXISTS roles CASCADE;

CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- 2. Tabla de Roles
CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO roles (name, description) VALUES 
('admin', 'Administrador total del sistema'),
('doctor', 'Personal médico especializado'),
('patient', 'Paciente / Usuario final'),
('receptionist', 'Personal de recepción y gestión de citas'),
('nurse', 'Personal de enfermería para triaje');

-- 3. Tabla de Especialidades (Modular)
CREATE TABLE specialties (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3.1 Tabla de Pacientes (Registro Clínico)
CREATE TABLE patients (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    dni VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    birth_date DATE,
    gender VARCHAR(20),
    phone VARCHAR(50),
    address TEXT,
    medical_history_id SERIAL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Tabla de Usuarios
CREATE TABLE users (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role_id INTEGER REFERENCES roles(id),
    specialty_id INTEGER REFERENCES specialties(id),
    profile_data JSONB,
    security_question TEXT,
    security_answer VARCHAR(255),
    last_profile_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Tabla de Médicos
CREATE TABLE doctors (
    id SERIAL PRIMARY KEY,
    user_id UUID REFERENCES users(id) ON DELETE CASCADE,
    specialty_id INTEGER REFERENCES specialties(id),
    license_number VARCHAR(50) UNIQUE,
    biography TEXT,
    availability JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Tabla de Citas (Pipeline Avanzado)
CREATE TABLE appointments (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    patient_record_id UUID REFERENCES patients(id) ON DELETE CASCADE,
    doctor_id INTEGER REFERENCES doctors(id),
    appointment_date TIMESTAMP NOT NULL,
    check_in_time TIMESTAMP,
    
    -- Flujo de Estados: scheduled, triage, consultation, treatment, completed, cancelled
    status VARCHAR(20) DEFAULT 'scheduled', 
    
    -- Datos de Triaje (Enfermería)
    vitals_signs JSONB, -- BP, Temp, HR, Weight
    triage_notes TEXT,
    symptoms_checklist JSONB,
    nurse_pre_diagnosis TEXT,
    nurse_id UUID REFERENCES users(id),
    
    -- Datos de Consulta (Médico)
    doctor_diagnosis TEXT,
    doctor_indications TEXT,
    prescription_data JSONB,
    
    -- Otros
    notes TEXT,
    cancellation_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. Registro de Actividad
CREATE TABLE activity_log (
    id BIGSERIAL PRIMARY KEY,
    user_id UUID REFERENCES users(id),
    action VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_appointments_date ON appointments(appointment_date);
CREATE INDEX idx_appointments_status ON appointments(status);
CREATE INDEX idx_users_role ON users(role_id);
CREATE INDEX idx_doctors_specialty ON doctors(specialty_id);

-- 8. Datos de Prueba Base (Seed)
-- Password para todos: 123456
INSERT INTO specialties (name, description) VALUES 
('Medicina General', 'Atención médica primaria'),
('Pediatría', 'Atención infantil');

INSERT INTO users (username, password, full_name, role_id) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin General', (SELECT id FROM roles WHERE name='admin')),
('reception', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Recepción Central', (SELECT id FROM roles WHERE name='receptionist')),
('nurse', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Enfermería', (SELECT id FROM roles WHERE name='nurse')),
('doctor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Prueba', (SELECT id FROM roles WHERE name='doctor'));

-- Vincular doctor con especialidad
INSERT INTO doctors (user_id, specialty_id, license_number) 
SELECT id, (SELECT id FROM specialties LIMIT 1), 'MED-0001' FROM users WHERE username = 'doctor';

-- 9. Datos de Ejemplo (UAT / Piloto)
INSERT INTO patients (id, dni, full_name, birth_date, gender, phone, address) VALUES
('a1111111-1111-1111-1111-111111111111', 'V-12345678', 'Carlos Pérez', '1985-05-15', 'M', '0412-1112233', 'Caracas, Venezuela'),
('b2222222-2222-2222-2222-222222222222', 'V-87654321', 'María González', '1992-08-20', 'F', '0414-4445566', 'Maracaibo, Venezuela'),
('c3333333-3333-3333-3333-333333333333', 'V-11223344', 'Juan Rodríguez', '1970-12-10', 'M', '0424-9998877', 'Valencia, Venezuela'),
('d4444444-4444-4444-4444-444444444444', 'V-55667788', 'Ana Martínez', '2015-03-04', 'F', '0416-5556677', 'Barquisimeto, Venezuela');

-- Citas en distintos estados del flujo clínico
-- 1. Cita Agendada (Scheduled) para Recepción
INSERT INTO appointments (id, patient_record_id, doctor_id, appointment_date, status) VALUES
('e5555555-5555-5555-5555-555555555555', 'a1111111-1111-1111-1111-111111111111', 1, CURRENT_DATE + TIME '08:00:00', 'scheduled');

-- 2. Cita en espera de Triaje (Triage) para Enfermería
INSERT INTO appointments (id, patient_record_id, doctor_id, appointment_date, check_in_time, status) VALUES
('f6666666-6666-6666-6666-666666666666', 'b2222222-2222-2222-2222-222222222222', 1, CURRENT_DATE + TIME '09:00:00', CURRENT_TIMESTAMP - INTERVAL '15 minutes', 'triage');

-- 3. Cita en espera de Consulta (Consultation) para Médico (con triaje listo)
INSERT INTO appointments (id, patient_record_id, doctor_id, appointment_date, check_in_time, status, vitals_signs, symptoms_checklist, triage_notes, nurse_pre_diagnosis, nurse_id) VALUES
('77777777-7777-7777-7777-777777777777', 'c3333333-3333-3333-3333-333333333333', 1, CURRENT_DATE + TIME '10:00:00', CURRENT_TIMESTAMP - INTERVAL '30 minutes', 'consultation', 
'{"bp_sys": "120", "bp_dia": "80", "temp": "36.8", "hr": "72", "weight": "75", "height": "1.75", "urgency": "yellow", "pain": "3"}',
'["Fiebre", "Tos", "Dolor de cabeza"]',
'Paciente refiere malestar general y dolor de cabeza leve.',
'Sospecha de síndrome febril agudo.',
(SELECT id FROM users WHERE username = 'nurse'));

-- 4. Cita en espera de Tratamiento (Treatment) para Enfermería (con indicación del doctor)
INSERT INTO appointments (id, patient_record_id, doctor_id, appointment_date, check_in_time, status, vitals_signs, symptoms_checklist, triage_notes, nurse_pre_diagnosis, nurse_id, doctor_diagnosis, doctor_indications) VALUES
('88888888-8888-8888-8888-888888888888', 'd4444444-4444-4444-4444-444444444444', 1, CURRENT_DATE + TIME '11:00:00', CURRENT_TIMESTAMP - INTERVAL '45 minutes', 'treatment',
'{"bp_sys": "110", "bp_dia": "70", "temp": "38.5", "hr": "95", "weight": "18", "height": "1.10", "urgency": "red", "pain": "6"}',
'["Fiebre", "Dificultad para respirar"]',
'Paciente pediátrico con fiebre alta persistente de 2 días.',
'Sospecha de bronquiolitis.',
(SELECT id FROM users WHERE username = 'nurse'),
'Bronquiolitis Aguda',
'Administrar micronebulización con solución salina hipertónica y monitorear saturación.');

