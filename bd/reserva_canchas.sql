CREATE DATABASE reserva_canchas;
USE reserva_canchas;

CREATE TABLE usuarios(
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100),
correo VARCHAR(100) UNIQUE,
password VARCHAR(255),
rol ENUM('admin','usuario') DEFAULT 'usuario'
);

CREATE TABLE canchas(
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100),
tipo VARCHAR(50),
precio DECIMAL(10,2)
);

CREATE TABLE reservas(
id INT AUTO_INCREMENT PRIMARY KEY,
usuario_id INT,
cancha_id INT,
fecha DATE,
hora_inicio TIME,
hora_fin TIME,
estado VARCHAR(20),
FOREIGN KEY(usuario_id) REFERENCES usuarios(id),
FOREIGN KEY(cancha_id) REFERENCES canchas(id)
);

INSERT INTO usuarios(nombre,correo,password,rol)
VALUES(
'Administrador',
'admin@admin.com',
'$2y$10$abcdefghijklmnopqrstuv',
'admin'
);

INSERT INTO canchas(nombre,tipo,precio)
VALUES
('Cancha Futbol 5','Futbol',80),
('Cancha Futbol 7','Futbol',120),
('Cancha Basquet','Basquet',70),
('Cancha Voley','Voley',60);