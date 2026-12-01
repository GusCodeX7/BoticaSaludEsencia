
CREATE DATABASE IF NOT EXISTS botica_saludesencia_v2
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE botica_saludesencia_v2;

-- ==========================================
-- CREACION DE TABLAS
-- ==========================================

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL DEFAULT '',
    dni CHAR(8) UNIQUE,
    celular CHAR(9) NOT NULL DEFAULT '',
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo',
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    rol VARCHAR(30) NOT NULL
);

CREATE TABLE medicamentos (
    id_medicamento INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT,
    forma VARCHAR(40) NOT NULL DEFAULT 'Tableta',
    precio DECIMAL(10,2) NOT NULL,
    stock_minimo INT NOT NULL DEFAULT 20,
    precio_blister DECIMAL(10,2) NOT NULL DEFAULT 0,
    precio_caja DECIMAL(10,2) NOT NULL DEFAULT 0,
    unidades_por_blister INT NOT NULL DEFAULT 1,
    blisteres_por_caja INT NOT NULL DEFAULT 1
);

CREATE TABLE lotes (
    id_lote INT AUTO_INCREMENT PRIMARY KEY,
    id_medicamento INT NOT NULL,
    codigo_lote VARCHAR(50) NOT NULL,
    cantidad INT NOT NULL,
    presentacion VARCHAR(20) NOT NULL DEFAULT 'unidad',
    cantidad_presentaciones INT NOT NULL DEFAULT 0,
    unidades_por_presentacion INT NOT NULL DEFAULT 1,
    fecha_vencimiento DATE NOT NULL,
    FOREIGN KEY (id_medicamento)
        REFERENCES medicamentos(id_medicamento)
);

CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_venta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    estado VARCHAR(15) NOT NULL DEFAULT 'Realizada',
    fecha_anulacion DATETIME NULL,
    motivo_anulacion VARCHAR(255) NULL,
    FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
);

CREATE TABLE detalle_ventas (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_medicamento INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    presentacion VARCHAR(20) NOT NULL DEFAULT 'unidad',
    unidades_descontadas INT NOT NULL DEFAULT 0,
    FOREIGN KEY (id_venta)
        REFERENCES ventas(id_venta),
    FOREIGN KEY (id_medicamento)
        REFERENCES medicamentos(id_medicamento)
);

CREATE TABLE venta_lotes (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_detalle INT NOT NULL,
    id_lote INT NOT NULL,
    unidades INT NOT NULL,
    FOREIGN KEY (id_detalle)
        REFERENCES detalle_ventas(id_detalle),
    FOREIGN KEY (id_lote)
        REFERENCES lotes(id_lote)
);

-- ==========================================
-- REGISTRO DEL ADMINISTRADOR
-- ==========================================

START TRANSACTION;

INSERT INTO usuarios
(nombre, usuario, clave, rol)
VALUES
('Administrador de prueba',
 'admin',
 '$2y$12$ZSvDMAh7t9G02sF6Ks0ck.haqDAxBygWXNEivXYHXkIwX5xtpxHb6',
 'Administrador');

-- ==========================================
-- REGISTRO DE 25 MEDICAMENTOS
-- ==========================================

INSERT INTO medicamentos
(nombre, descripcion, forma, precio, stock_minimo,
 precio_blister, precio_caja,
 unidades_por_blister, blisteres_por_caja)
VALUES
('Paracetamol', 'Tabletas 500 mg', 'Tableta', 0.50, 20, 4.50, 40.00, 10, 10),
('Ibuprofeno', '400 mg', 'Tableta', 0.80, 20, 7.00, 65.00, 10, 10),
('Amoxicilina', '500 mg', 'Cápsula', 1.20, 20, 10.00, 90.00, 10, 10),
('Naproxeno', '550 mg', 'Tableta', 1.00, 20, 9.00, 80.00, 10, 10),
('Diclofenaco', '50 mg', 'Tableta', 0.70, 20, 6.00, 55.00, 10, 10),
('Loratadina', '10 mg', 'Tableta', 0.60, 20, 5.00, 45.00, 10, 10),
('Cetirizina', '10 mg', 'Tableta', 0.70, 20, 6.00, 50.00, 10, 10),
('Omeprazol', '20 mg', 'Cápsula', 0.80, 20, 7.00, 60.00, 10, 10),
('Azitromicina', '500 mg', 'Tableta', 3.50, 20, 9.00, 0.00, 3, 1),
('Metformina', '850 mg', 'Tableta', 0.90, 20, 8.00, 70.00, 10, 10),
('Losartan', '50 mg', 'Tableta', 0.80, 20, 7.00, 60.00, 10, 10),
('Enalapril', '10 mg', 'Tableta', 0.60, 20, 5.00, 45.00, 10, 10),
('Salbutamol', 'Jarabe 120 ml', 'Jarabe', 15.00, 20, 0.00, 0.00, 1, 1),
('Ambroxol', 'Jarabe 120 ml', 'Jarabe', 12.00, 20, 0.00, 0.00, 1, 1),
('Paracetamol pediatrico', 'Jarabe 60 ml', 'Jarabe', 10.00, 20, 0.00, 0.00, 1, 1),
('Clotrimazol', 'Crema 20 g', 'Crema', 9.50, 20, 0.00, 0.00, 1, 1),
('Hidrocortisona', 'Crema 15 g', 'Crema', 14.00, 20, 0.00, 0.00, 1, 1),
('Diclofenaco gel', 'Gel 50 g', 'Gel', 16.00, 20, 0.00, 0.00, 1, 1),
('Sales de rehidratacion oral', 'Sobre de 20 g', 'Polvo', 2.50, 20, 0.00, 22.00, 1, 10),
('Acetilcisteina', 'Sobre de 600 mg', 'Polvo', 3.50, 20, 0.00, 30.00, 1, 10),
('Simeticona', 'Gotas 15 ml', 'Gotas', 13.00, 20, 0.00, 0.00, 1, 1),
('Solucion salina nasal', 'Gotas 30 ml', 'Gotas', 8.00, 20, 0.00, 0.00, 1, 1),
('Vitamina C', 'Tabletas 500 mg', 'Tableta', 0.50, 20, 4.00, 35.00, 10, 10),
('Complejo B', 'Tabletas', 'Tableta', 0.80, 20, 7.00, 60.00, 10, 10),
('Sulfato ferroso', '300 mg', 'Tableta', 0.40, 20, 3.50, 30.00, 10, 10);

-- ==========================================
-- REGISTRO DE 30 LOTES
-- ==========================================

INSERT INTO lotes
(id_medicamento, codigo_lote, cantidad,
 fecha_vencimiento, presentacion,
 cantidad_presentaciones, unidades_por_presentacion)
VALUES
(1, 'LOT-001', 100, '2027-12-31', 'caja', 1, 100),
(2, 'LOT-002', 300, '2027-10-20', 'caja', 3, 100),
(3, 'LOT-003', 200, '2027-08-15', 'caja', 2, 100),
(4, 'LOT-004', 150, '2027-06-18', 'blister', 15, 10),
(5, 'LOT-005', 15, '2027-09-25', 'unidad', 15, 1),
(6, 'LOT-006', 100, '2027-11-10', 'caja', 1, 100),
(7, 'LOT-007', 8, '2027-07-20', 'unidad', 8, 1),
(8, 'LOT-008', 200, '2027-12-15', 'caja', 2, 100),
(9, 'LOT-009', 60, '2027-08-25', 'blister', 20, 3),
(10, 'LOT-010', 400, '2028-01-15', 'caja', 4, 100),
(11, 'LOT-011', 18, '2027-06-12', 'unidad', 18, 1),
(12, 'LOT-012', 0, '2027-10-20', 'unidad', 0, 1),
(13, 'LOT-013', 45, '2027-08-15', 'unidad', 45, 1),
(14, 'LOT-014', 60, '2027-09-10', 'unidad', 60, 1),
(15, 'LOT-015', 12, '2027-05-20', 'unidad', 12, 1),
(16, 'LOT-016', 35, '2027-07-15', 'unidad', 35, 1),
(17, 'LOT-017', 5, '2027-08-10', 'unidad', 5, 1),
(18, 'LOT-018', 40, '2027-11-20', 'unidad', 40, 1),
(19, 'LOT-019', 100, '2027-10-15', 'caja', 10, 10),
(20, 'LOT-020', 80, '2027-09-18', 'caja', 8, 10),
(21, 'LOT-021', 10, '2027-08-12', 'unidad', 10, 1),
(22, 'LOT-022', 0, '2027-06-15', 'unidad', 0, 1),
(23, 'LOT-023', 500, '2028-02-20', 'caja', 5, 100),
(24, 'LOT-024', 200, '2027-12-15', 'caja', 2, 100),
(25, 'LOT-025', 16, '2027-10-10', 'unidad', 16, 1),

-- Lotes proximos a vencer y vencidos

(1, 'LOT-026', 50, DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'blister', 5, 10),
(2, 'LOT-027', 30, DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'blister', 3, 10),
(3, 'LOT-028', 20, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'blister', 2, 10),
(14, 'LOT-029', 10, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'unidad', 10, 1),
(16, 'LOT-030', 8, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'unidad', 8, 1);

-- ==========================================
-- REGISTRO DE 15 VENTAS
-- ==========================================

INSERT INTO ventas
(id_usuario, fecha_venta, total, estado)
VALUES
(1, DATE_SUB(NOW(), INTERVAL 25 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 22 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 18 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 15 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 12 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 10 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 8 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 6 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 5 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 4 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 3 DAY), 0, 'Realizada'),
(1, DATE_SUB(NOW(), INTERVAL 1 DAY), 0, 'Realizada'),
(1, NOW(), 0, 'Realizada'),
(1, NOW(), 0, 'Realizada'),
(1, NOW(), 0, 'Realizada');

-- ==========================================
-- DETALLES DE LAS VENTAS
-- ==========================================

INSERT INTO detalle_ventas
(id_venta, id_medicamento, cantidad,
 precio_unitario, subtotal,
 presentacion, unidades_descontadas)
VALUES

-- Venta 1
(1, 1, 2, 4.50, 9.00, 'blister', 20),
(1, 14, 1, 12.00, 12.00, 'unidad', 1),

-- Venta 2
(2, 2, 5, 0.80, 4.00, 'unidad', 5),
(2, 16, 1, 9.50, 9.50, 'unidad', 1),

-- Venta 3
(3, 3, 2, 10.00, 20.00, 'blister', 20),
(3, 19, 3, 2.50, 7.50, 'unidad', 3),

-- Venta 4
(4, 8, 1, 60.00, 60.00, 'caja', 100),

-- Venta 5
(5, 6, 1, 5.00, 5.00, 'blister', 10),
(5, 13, 1, 15.00, 15.00, 'unidad', 1),

-- Venta 6
(6, 4, 4, 1.00, 4.00, 'unidad', 4),
(6, 18, 1, 16.00, 16.00, 'unidad', 1),

-- Venta 7
(7, 23, 2, 4.00, 8.00, 'blister', 20),
(7, 24, 1, 7.00, 7.00, 'blister', 10),

-- Venta 8
(8, 10, 1, 70.00, 70.00, 'caja', 100),

-- Venta 9
(9, 9, 1, 9.00, 9.00, 'blister', 3),
(9, 14, 2, 12.00, 24.00, 'unidad', 2),

-- Venta 10
(10, 19, 5, 2.50, 12.50, 'unidad', 5),
(10, 20, 2, 3.50, 7.00, 'unidad', 2),

-- Venta 11
(11, 1, 1, 4.50, 4.50, 'blister', 10),
(11, 15, 1, 10.00, 10.00, 'unidad', 1),
(11, 21, 1, 13.00, 13.00, 'unidad', 1),

-- Venta 12
(12, 2, 2, 7.00, 14.00, 'blister', 20),
(12, 17, 1, 14.00, 14.00, 'unidad', 1),

-- Venta 13
(13, 1, 5, 0.50, 2.50, 'unidad', 5),
(13, 14, 1, 12.00, 12.00, 'unidad', 1),
(13, 19, 3, 2.50, 7.50, 'unidad', 3),
(13, 16, 1, 9.50, 9.50, 'unidad', 1),

-- Venta 14
(14, 3, 1, 10.00, 10.00, 'blister', 10),
(14, 23, 1, 4.00, 4.00, 'blister', 10),
(14, 18, 1, 16.00, 16.00, 'unidad', 1),

-- Venta 15
(15, 5, 5, 0.70, 3.50, 'unidad', 5),
(15, 13, 1, 15.00, 15.00, 'unidad', 1),
(15, 20, 2, 3.50, 7.00, 'unidad', 2);

-- ==========================================
-- MOVIMIENTOS DE LOS LOTES
-- ==========================================

INSERT INTO venta_lotes
(id_detalle, id_lote, unidades)
VALUES
(1, 1, 20),
(2, 14, 1),
(3, 2, 5),
(4, 16, 1),
(5, 3, 20),
(6, 19, 3),
(7, 8, 100),
(8, 6, 10),
(9, 13, 1),
(10, 4, 4),
(11, 18, 1),
(12, 23, 20),
(13, 24, 10),
(14, 10, 100),
(15, 9, 3),
(16, 14, 2),
(17, 19, 5),
(18, 20, 2),
(19, 1, 10),
(20, 15, 1),
(21, 21, 1),
(22, 2, 20),
(23, 17, 1),
(24, 1, 5),
(25, 14, 1),
(26, 19, 3),
(27, 16, 1),
(28, 3, 10),
(29, 23, 10),
(30, 18, 1),
(31, 5, 5),
(32, 13, 1),
(33, 20, 2);

-- ==========================================
-- ACTUALIZAR LOS TOTALES DE LAS VENTAS
-- ==========================================

UPDATE ventas v
SET v.total = (
    SELECT SUM(d.subtotal)
    FROM detalle_ventas d
    WHERE d.id_venta = v.id_venta
)
WHERE v.id_venta BETWEEN 1 AND 15;

-- ==========================================
-- DESCONTAR LAS EXISTENCIAS VENDIDAS
-- ==========================================

UPDATE lotes l
INNER JOIN (
    SELECT id_lote, SUM(unidades) AS vendido
    FROM venta_lotes
    GROUP BY id_lote
) AS movimiento
ON l.id_lote = movimiento.id_lote
SET l.cantidad = l.cantidad - movimiento.vendido;

COMMIT;

-- ==========================================
-- CONSULTAS DE VERIFICACION
-- ==========================================

SELECT * FROM usuarios;
SELECT * FROM medicamentos;
SELECT * FROM lotes;
SELECT * FROM ventas;
SELECT * FROM detalle_ventas;
SELECT * FROM venta_lotes;
