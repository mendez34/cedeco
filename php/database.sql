-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS odes_db;
USE odes_db;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    documento VARCHAR(20) UNIQUE NOT NULL,
    telefono VARCHAR(20),
    contrasena VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de doctores
CREATE TABLE doctores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    especialidad VARCHAR(100),
    licencia VARCHAR(50),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de exámenes
CREATE TABLE examenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT,
    doctor_id INT,
    tipo_examen VARCHAR(100) NOT NULL,
    fecha DATE NOT NULL,
    resultados TEXT,
    archivo_adjunto VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES usuarios(id),
    FOREIGN KEY (doctor_id) REFERENCES doctores(id)
);

-- Tabla de historias clínicas
CREATE TABLE historias_clinicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT,
    fecha DATE NOT NULL,
    motivo_consulta TEXT,
    antecedentes TEXT,
    diagnostico TEXT,
    tratamiento TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES usuarios(id)
);

-- Tabla de entradas de historia clínica
CREATE TABLE entradas_historia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    historia_id INT,
    fecha DATE NOT NULL,
    notas TEXT,
    doctor_id INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (historia_id) REFERENCES historias_clinicas(id),
    FOREIGN KEY (doctor_id) REFERENCES doctores(id)
);

-- Índices para optimizar búsquedas
CREATE INDEX idx_examenes_paciente ON examenes(paciente_id);
CREATE INDEX idx_examenes_fecha ON examenes(fecha);
CREATE INDEX idx_historias_paciente ON historias_clinicas(paciente_id);
CREATE INDEX idx_historias_fecha ON historias_clinicas(fecha);
