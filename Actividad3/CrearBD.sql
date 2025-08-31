-- Base de datos: INSTITUTO
CREATE DATABASE IF NOT EXISTS INSTITUTO;
USE INSTITUTO;

CREATE TABLE IF NOT EXISTS USUARIOS (
    IDUsuario VARCHAR(10) PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    ApellidoPaterno VARCHAR(100) NOT NULL,
    ApellidoMaterno VARCHAR(100) NOT NULL,
    Edad INT,
    Sexo ENUM('M','F') DEFAULT 'M',
    Email VARCHAR(150),
    Telefono VARCHAR(50),
    TipoUsuario ENUM('ES','CE') NOT NULL,
    Password VARCHAR(255) NOT NULL
);

-- Usuarios para evaluación: contraseñas en texto plano aquí; ejecutar setup_passwords.php UNA VEZ para convertir a hashes
INSERT IGNORE INTO USUARIOS (IDUsuario, Nombre, ApellidoPaterno, ApellidoMaterno, Edad, Sexo, Email, Telefono, TipoUsuario, Password) VALUES
('0000', 'Alumno', 'Demo', 'Estudiante', 20, 'M', 'alumno@example.com', '5550000000', 'ES', 'Progweb2#'),
('9999', 'Control', 'Escolar', 'Admin', 35, 'F', 'control@example.com', '5559999999', 'CE', 'Progweb2#');

CREATE TABLE IF NOT EXISTS EXAMENES (
    FolioExamen INT AUTO_INCREMENT PRIMARY KEY,
    IDUsuario VARCHAR(10),
    Asignatura VARCHAR(150),
    DocenteAsignatura VARCHAR(150),
    FechaAplicacion DATE,
    HoraAplicacion TIME,
    AulaAplicacion VARCHAR(50),
    FOREIGN KEY (IDUsuario) REFERENCES USUARIOS(IDUsuario)
);