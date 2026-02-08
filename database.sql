-- Creo la base de datos
CREATE DATABASE IF NOT EXISTS tienda;
USE tienda;

-- Creo la tabla productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserto datos de prueba 
INSERT INTO productos (nombre, descripcion, precio, stock) VALUES 
('Laptop HP', 'Laptop de 15 pulgadas, 8GB RAM', 650.00, 10),
('Mouse Logitech', 'Mouse inalámbrico ergonómico', 25.50, 50),
('Teclado Mecánico', 'Teclado RGB switch azul', 45.00, 20),
('Monitor Samsung', 'Monitor 24 pulgadas FHD', 180.00, 15),
('Auriculares Sony', 'Auriculares con cancelación de ruido', 120.00, 5);