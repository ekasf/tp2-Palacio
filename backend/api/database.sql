DROP DATABASE IF EXISTS tp2_veterinaria;
CREATE DATABASE tp2_veterinaria CHARACTER SET utf8mb4;
USE tp2_veterinaria;

CREATE TABLE duenos (
    dueno_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    direccion VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE veterinarios (
    veterinario_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    matricula VARCHAR(20) NOT NULL,
    especialidad VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mascotas (
    mascota_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    especie VARCHAR(20) NOT NULL,
    edad INT NOT NULL,
    dueno_id INT NOT NULL,
    FOREIGN KEY (dueno_id) REFERENCES duenos (dueno_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO duenos (nombre, apellido, email, telefono, direccion) VALUES
('Ana',    'Gomez',    'ana.gomez@mail.com',    '3434123456', 'San Martin 120'),
('Bruno',  'Perez',    'bruno.perez@mail.com',  '3434654321', 'Belgrano 455'),
('Carla',  'Ramirez',  'carla.ramirez@mail.com','3434111222', 'Urquiza 890'),
('Diego',  'Sosa',     'diego.sosa@mail.com',   '3434333444', 'Rivadavia 33'),
('Elena',  'Molina',   'elena.molina@mail.com', '3434555666', 'Almafuerte 210');

-- Veterinarios (5)
INSERT INTO veterinarios (nombre, apellido, email, matricula, especialidad) VALUES
('Lucia',  'Fernandez', 'lucia.f@vet.com',  'MP-1024', 'Clinica general'),
('Martin', 'Aguirre',   'martin.a@vet.com', 'MP-2048', 'Cirugia'),
('Sofia',  'Benitez',   'sofia.b@vet.com',  'MP-3072', 'Dermatologia'),
('Jorge',  'Ledesma',   'jorge.l@vet.com',  'MP-4096', 'Exoticos'),
('Paula',  'Vera',      'paula.v@vet.com',  'MP-5120', 'Oftalmologia');


INSERT INTO mascotas (nombre, especie, edad, dueno_id) VALUES
('Toby',   'perro',   4, 1),
('Michi',  'gato',    2, 2),
('Pico',   'ave',     1, 3),
('Rex',    'perro',   7, 4),
('Luna',   'gato',    3, 5),
('Kiwi',   'ave',     2, 1),
('Igu',    'exotico', 5, 2),
('Negro',  'perro',   9, 3);

SELECT * FROM duenos;
SELECT * FROM veterinarios;
SELECT * FROM mascotas;
