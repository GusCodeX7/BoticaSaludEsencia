<?php
require_once __DIR__ . '/../config/Conexion.php';

class Lote {
    private PDO $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function listar(): array {
        $sql = 'SELECT l.*, m.nombre AS medicamento 
                FROM lotes l 
                JOIN medicamentos m ON m.id_medicamento = l.id_medicamento 
                ORDER BY l.id_lote DESC';
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(int $id, string $codigo, int $cantidad, string $fecha, string $presentacion, int $unidadesPor): bool {
        $codigo = trim($codigo);

        if ($id < 1 || $cantidad < 1 || $unidadesPor < 1) {
            throw new Exception('La cantidad debe ser mayor a 0.');
        }
        if ($codigo === '') {
            throw new Exception('Ingresa el código del lote.');
        }
        if ($fecha <= date('Y-m-d')) {
            throw new Exception('La fecha de vencimiento debe ser mayor a hoy.');
        }

        // Evitar códigos repetidos para el mismo medicamento
        $check = $this->db->prepare('SELECT COUNT(*) FROM lotes WHERE id_medicamento = ? AND codigo_lote = ?');
        $check->execute([$id, $codigo]);
        if ($check->fetchColumn() > 0) {
            throw new Exception('Este código de lote ya existe para este medicamento.');
        }

        $totalUnidades = $cantidad * $unidadesPor;

        $sql = 'INSERT INTO lotes (id_medicamento, codigo_lote, cantidad, fecha_vencimiento, presentacion, cantidad_presentaciones, unidades_por_presentacion) 
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$id, $codigo, $totalUnidades, $fecha, $presentacion, $cantidad, $unidadesPor]);
    }
}