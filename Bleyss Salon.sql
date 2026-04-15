DROP DATABASE IF EXISTS SalonBleyss;
CREATE DATABASE SalonBleyss;
USE SalonBleyss;

CREATE TABLE especialidades (
    idEspecialidades INT PRIMARY KEY AUTO_INCREMENT,
    Nom_especialidad VARCHAR(100),
    Descrip_especialidad VARCHAR(45)
);

CREATE TABLE estilista (
    idEstilista INT PRIMARY KEY AUTO_INCREMENT,
    Nombre_estilista VARCHAR(15),
    Telefono_estilista VARCHAR(15),
    Estado TINYINT(1),
    Especialidades_idEspecialidades INT,
    FOREIGN KEY (Especialidades_idEspecialidades) REFERENCES especialidades(idEspecialidades)
);

CREATE TABLE cliente (
    idCliente INT PRIMARY KEY AUTO_INCREMENT,
    Nombre_clientee VARCHAR(15), -- Se mantiene error tipográfico del diagrama
    Apellido_cliente VARCHAR(15),
    Telefono_cliente VARCHAR(15),
    Estado TINYINT(1)
);

CREATE TABLE servicio (
    idServicio INT PRIMARY KEY AUTO_INCREMENT,
    Nombre_servicio VARCHAR(15),
    Drescrip_servicio VARCHAR(100), -- Se mantiene error tipográfico del diagrama
    Duracion_min TIME,
    Prerin_aprox DECIMAL(10,2),
    Estado TINYINT(1)
);

CREATE TABLE citas (
    idCitas INT PRIMARY KEY AUTO_INCREMENT,
    Fecha DATE,
    hora_Inicio TIME,
    Hora_fin TIME,
    Observacion VARCHAR(100),
    Estado TINYINT(1),
    Servicio_idServicio INT,
    Estilista_idEstilista INT,
    Cliente_idCliente INT,
    FOREIGN KEY (Servicio_idServicio) REFERENCES servicio(idServicio),
    FOREIGN KEY (Estilista_idEstilista) REFERENCES estilista(idEstilista),
    FOREIGN KEY (Cliente_idCliente) REFERENCES cliente(idCliente)
);

CREATE TABLE usuarios (
    idUsuarios INT PRIMARY KEY AUTO_INCREMENT,
    Nombre_user VARCHAR(50),
    Email_user VARCHAR(50),
    Password VARCHAR(300),
    Rol VARCHAR(45),
    Fecha_creacion_user DATETIME,
    Estado TINYINT(1)
);

INSERT INTO especialidades (Nom_especialidad, Descrip_especialidad) VALUES 
('Peluquería Integral', 'Cortes, peinados y salud capilar'),
('Colorimetría', 'Tintes y tratamientos de color'),
('Maquillaje Profesional', 'Maquillaje para eventos y fotografía'),
('Manicura', 'Cuidado y estética de manos');

INSERT INTO estilista (Nombre_estilista, Telefono_estilista, Estado, Especialidades_idEspecialidades) VALUES 
('Cristy', '5544-1122', 1, 1), 
('Julia', '4433-2211', 1, 3);

INSERT INTO servicio (Nombre_servicio, Drescrip_servicio, Duracion_min, Prerin_aprox, Estado) VALUES 
('Corte Dama', 'Servicio estándar de corte y lavado', '01:00:00', 150.00, 1),
('Peinado Social', 'Peinado elaborado para eventos', '02:00:00', 250.00, 1),
('Maquillaje', 'Maquillaje profesional larga duración', '01:00:00', 300.00, 1),
('Tinte', 'Color global con hidratación', '02:30:00', 450.00, 1),
('Corte Hombre', 'Corte clásico o moderno', '00:45:00', 75.00, 1);

INSERT INTO cliente (Nombre_clientee, Apellido_cliente, Telefono_cliente, Estado) VALUES 
('María', 'García', '5012-3456', 1), ('Ana', 'Pérez', '4023-4567', 1),
('Estela', 'Cifuentes', '3034-5678', 1), ('Karla', 'Méndez', '2045-6789', 1),
('Patricia', 'Solares', '5056-7890', 1), ('Brenda', 'Ruiz', '4067-8901', 1),
('Julia', 'López', '3078-9012', 1), ('Marta', 'Vásquez', '2089-0123', 1),
('Sofía', 'Estrada', '5090-1234', 1), ('Elena', 'Gómez', '4001-2345', 1);

INSERT INTO usuarios (Nombre_user, Email_user, Password, Rol, Fecha_creacion_user, Estado) VALUES 
('Dueña_Bleyss', 'gerencia@bleyss.com', 'admin_secure', 'Dueña', NOW(), 1),
('Admin_Citas', 'recepcion@bleyss.com', 'staff_secure', 'Administrador', NOW(), 1),
('Asistente_1', 'asistente1@bleyss.com', 'asist1_secure', 'Administrador', NOW(), 1),
('Asistente_2', 'asistente2@bleyss.com', 'asist2_secure', 'Administrador', NOW(), 1),
('Soporte_IT', 'soporte@tecnico.com', 'tech_secure', 'Soporte', NOW(), 1);

INSERT INTO citas (Fecha, hora_Inicio, Hora_fin, Observacion, Estado, Servicio_idServicio, Estilista_idEstilista, Cliente_idCliente) VALUES 
('2024-05-15', '09:00:00', '10:00:00', 'Confirmada telefónicamente', 1, 1, 1, 1),
('2024-05-15', '10:30:00', '12:30:00', 'Cita para evento nocturno', 1, 2, 1, 2),
('2024-05-15', '09:00:00', '10:00:00', 'Maquillaje de novia', 1, 3, 2, 3),
('2024-05-16', '14:00:00', '15:00:00', 'Validación vía WhatsApp', 1, 1, 1, 4),
('2024-05-16', '15:15:00', '17:45:00', 'Tratamiento de color', 1, 4, 2, 5),
('2024-05-17', '08:00:00', '08:45:00', 'Corte matutino urgente', 1, 5, 1, 6),
('2024-05-17', '10:00:00', '12:00:00', 'Peinado elaborado', 1, 2, 1, 7),
('2024-05-18', '11:00:00', '12:00:00', 'Maquillaje social', 1, 3, 2, 8),
('2024-05-18', '13:00:00', '14:00:00', 'Corte dama clásico', 1, 1, 1, 9),
('2024-05-18', '15:00:00', '15:45:00', 'Mantenimiento hombre', 1, 5, 2, 10);

USE SalonBleyss;

SELECT 
    c.idCitas AS 'ID',
    c.Fecha,
    c.hora_Inicio AS 'Inicia',
    c.Hora_fin AS 'Termina',
    cl.Nombre_clientee AS 'Cliente',
    s.Nombre_servicio AS 'Servicio',
    e.Nombre_estilista AS 'Estilista',
    c.Observacion
FROM citas c
JOIN cliente cl ON c.Cliente_idCliente = cl.idCliente
JOIN servicio s ON c.Servicio_idServicio = s.idServicio
JOIN estilista e ON c.Estilista_idEstilista = e.idEstilista
ORDER BY c.Fecha, c.hora_Inicio;

SELECT Nombre_clientee, Apellido_cliente, Telefono_cliente 
FROM cliente 
WHERE Estado = 1;

SELECT Nombre_servicio, Drescrip_servicio, Duracion_min, Prerin_aprox 
FROM servicio 
WHERE Estado = 1;

SELECT e.Nombre_estilista, esp.Nom_especialidad 
FROM estilista e
JOIN especialidades esp ON e.Especialidades_idEspecialidades = esp.idEspecialidades;

SELECT hora_Inicio, Hora_fin, Observacion 
FROM citas 
WHERE Fecha = '2024-05-15';

SELECT SUM(s.Prerin_aprox) AS 'Ingreso Total Proyectado'
FROM citas c
JOIN servicio s ON c.Servicio_idServicio = s.idServicio;

SELECT * FROM salonbleyss.cliente;

SELECT Nombre_clienteE, Apellido_cliente, Telefono_cliente FROM salonbleyss.cliente;

SELECT * FROM salonbleyss.cliente WHERE Estado = 1;

SELECT * FROM salonbleyss.cliente WHERE idCliente > 5;

SELECT * FROM salonbleyss.cliente WHERE idCliente BETWEEN 10 AND 30;

INSERT INTO cliente (Nombre_clientee, Apellido_cliente, Telefono_cliente, Estado) VALUES 
('Juan', 'Pérez', '5544-2211', 1),
('José', 'López', '4433-1100', 1),
('Carlos', 'Ramírez', '3020-5060', 1),
('Ricardo', 'Méndez', '4050-6070', 1),
('Fernando', 'Chávez', '5566-7788', 1),
('Jorge', 'Castillo', '3322-1144', 1),
('Luis', 'Gómez', '4455-6677', 1),
('Mario', 'Estrada', '2233-4455', 1),
('Javier', 'Sosa', '5588-9900', 1),
('Roberto', 'Vásquez', '4411-2233', 1);

SELECT * FROM salonbleyss.cliente WHERE idCliente > 10;

SELECT * FROM salonbleyss.cliente WHERE Nombre_clientee = 'Juan';

SELECT * FROM salonbleyss.cliente ORDER BY Nombre_clientee ASC;

SELECT * FROM salonbleyss.cliente ORDER BY Apellido_cliente DESC;

UPDATE salonbleyss.cliente SET Estado = 1 WHERE idCliente > 0;

UPDATE salonbleyss.cliente SET Estado = 0 WHERE idCliente <= 6;

SELECT Estado, COUNT(*) AS Cantidad FROM cliente GROUP BY Estado;

SELECT * FROM salonbleyss.cliente WHERE Estado IN (1, 0);

SELECT * FROM salonbleyss.cliente WHERE Estado = 1 AND idCliente > 10;

SELECT COUNT(*) AS Total_clientes FROM salonbleyss.cliente;

SELECT Estado, COUNT(*) AS Cantidad FROM cliente GROUP BY Estado;

SELECT * FROM salonbleyss.cliente WHERE Telefono_cliente > '50000000';

SELECT * FROM cliente WHERE Apellido_cliente = 'Lopez' OR Apellido_cliente = 'Perez';

SELECT * FROM cliente ORDER BY Estado, Nombre_clientee;

SELECT * FROM cliente WHERE idCliente BETWEEN 5 AND 15 AND Estado = 1;

SELECT * FROM salonbleyss.cliente LIMIT 3;

SELECT * FROM cliente ORDER BY idCliente DESC LIMIT 1;

SET SQL_SAFE_UPDATES = 0;

UPDATE cliente 
SET Telefono_cliente = '' 
WHERE idCliente BETWEEN 8 AND 15;

SET SQL_SAFE_UPDATES = 1;

SELECT * FROM salonbleyss.cliente WHERE Telefono_cliente IS NULL OR Telefono_cliente = '';

SELECT * FROM salonbleyss.cliente WHERE Nombre_clientee LIKE 'J%';

SELECT * FROM salonbleyss.cliente;

ALTER TABLE salonbleyss.cliente
CHANGE Nombre_clientee Nombre_cliente varchar(15);

SELECT * FROM salonbleyss.usuarios; 

SELECT * FROM salonbleyss.servicio; 

DESCRIBE salonbleyss.servicio;

ALTER TABLE salonbleyss.servicio
CHANGE Prerin_aprox Precio_aprox decimal(10,2);

ALTER TABLE salonbleyss.servicio
CHANGE Drescrip_servicio Descrip_servicio varchar(200);

DESCRIBE salonbleyss.servicio;
