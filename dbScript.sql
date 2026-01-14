CREATE DATABASE IF NOT EXISTS sermesa_hta DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sermesa_hta;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO roles (nombre) VALUES ('ADMIN'), ('MEDICO'), ('PACIENTE');

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre_completo VARCHAR(120) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    estado ENUM('ACTIVO','INACTIVO') DEFAULT 'ACTIVO',
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id)
);

INSERT INTO usuarios (id_rol, nombre_completo, correo, password_hash) 
VALUES (1, 'Administrador General', 'admin@sermesa.com', 'Sermesa2026*');

INSERT INTO usuarios (id_rol, nombre_completo, correo, password_hash) 
VALUES (2, 'Camilo Fernando Núñez Gutiérrez', 'camilo.med@sermesa.com', 'Enero2026*');
INSERT INTO medicos (id_usuario, especialidad, telefono)
VALUES (2, 'Cardiología', '+505 8888-8888');

INSERT INTO usuarios (id_rol, nombre_completo, correo, password_hash) 
VALUES (2, 'Hazel de los Angeles Gomez Gomez', 'hazel.med@sermesa.com', 'Diciembre2026*');
INSERT INTO medicos (id_usuario, especialidad, telefono)
VALUES (3, 'Cardiología', '+505 4873-8224');

INSERT INTO usuarios (id_rol, nombre_completo, correo, password_hash) 
VALUES (3, 'Kevin Garcia', 'kevin.garcia@email.com', 'Mayo2026*');
INSERT INTO pacientes (id_usuario, fecha_nacimiento, sexo, peso, tipo_sangre, telefono, direccion, patologias, fecha_diagnostico_hta) 
VALUES (4, '1964-03-08', 'M', 75.5, 'O+', '+505 7544-3407', 'Barrio Primero de Mayo, Casa D-123', '- Diabetes Tipo 2\n- Asma leve', '2025-12-28');

INSERT INTO usuarios (id_rol, nombre_completo, correo, password_hash) 
VALUES (3, 'Shelroy Taylor', 'shelroy.taylor@email.com', 'Junio2026*');
INSERT INTO pacientes (id_usuario, fecha_nacimiento, sexo, peso, tipo_sangre, telefono, direccion, patologias, fecha_diagnostico_hta) 
VALUES (5, '1961-06-12', 'M', 80.7, 'A+', '+505 5763-8856', 'Barrio Hugo Chavez, Casa D-527', 'Diabetes Tipo 2', '2025-12-25');

CREATE TABLE medicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    especialidad VARCHAR(100) DEFAULT 'Medicina interna',
    telefono VARCHAR(30),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);

CREATE TABLE pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_nacimiento DATE,
    sexo ENUM('M','F') NULL,
	peso DECIMAL(5,2) NULL,
	tipo_sangre VARCHAR(5) NULL,
    telefono VARCHAR(30),
    direccion VARCHAR(255),
	patologias TEXT NULL,
    fecha_diagnostico_hta DATE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);

CREATE TABLE medico_paciente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_medico INT NOT NULL,
    id_paciente INT NOT NULL,
    fecha_inicio DATE DEFAULT (CURRENT_DATE),
    estado ENUM('ACTIVO','INACTIVO') DEFAULT 'ACTIVO',
    FOREIGN KEY (id_medico) REFERENCES medicos(id),
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id)
);

INSERT INTO medico_paciente (id_medico, id_paciente, fecha_inicio, estado) VALUES
(1, 1, CURRENT_DATE, 'ACTIVO'),
(1, 2, CURRENT_DATE, 'ACTIVO');

CREATE TABLE registros_presion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    sistolica INT NOT NULL,
    diastolica INT NOT NULL,
    frecuencia_cardiaca INT NULL,
    sintomas VARCHAR(255) NULL,
    nota_paciente VARCHAR(255) NULL,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id)
);

CREATE TABLE citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_medico INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    motivo VARCHAR(255) NOT NULL,
    estado ENUM('PROGRAMADA','REALIZADA','CANCELADA') DEFAULT 'PROGRAMADA',
    observaciones TEXT NULL,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id),
    FOREIGN KEY (id_medico) REFERENCES medicos(id)
);

INSERT INTO citas (id_paciente, id_medico, fecha_hora, motivo, estado) VALUES
(1, 1, '2026-01-15 12:30:00', 'Chequeo general', 'PROGRAMADA'),
(2, 1, '2026-01-17 09:30:00', 'Chequeo general', 'PROGRAMADA'),
(1, 2, '2026-01-19 07:00:00', 'Chequeo general', 'PROGRAMADA');

CREATE TABLE planes_medicacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_medico INT NOT NULL,
    nombre_medicamento VARCHAR(120) NOT NULL,
    dosis VARCHAR(100) NOT NULL,
    frecuencia VARCHAR(100) NOT NULL,
    horario_referencia TIME NULL,
    fecha_inicio DATE,
    fecha_fin DATE NULL,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id),
    FOREIGN KEY (id_medico) REFERENCES medicos(id)
);

CREATE TABLE comentarios_seguimiento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_registro_presion INT NOT NULL,
    id_medico INT NOT NULL,
    fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    comentario TEXT NOT NULL,
    FOREIGN KEY (id_registro_presion) REFERENCES registros_presion(id),
    FOREIGN KEY (id_medico) REFERENCES medicos(id)
);

CREATE TABLE notificaciones_email (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_registro_presion INT NOT NULL,
    id_medico INT NOT NULL,
    fecha_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('ENVIADO','ERROR') DEFAULT 'ENVIADO',
    detalle_error VARCHAR(255) NULL,
    FOREIGN KEY (id_registro_presion) REFERENCES registros_presion(id),
    FOREIGN KEY (id_medico) REFERENCES medicos(id)
);