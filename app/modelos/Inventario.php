<?php
require_once __DIR__ . '/../config/Conexion.php';
class Inventario
{
    private PDO $db;
    public function __construct() { $this->db = Conexion::conectar(); }

    // Suma solo las cantidades de lotes no vencidos.
    public function listarStock($buscar = ""): array
    {
        $sql = "SELECT m.*, MIN(CASE WHEN l.cantidad > 0 AND l.fecha_vencimiento > CURDATE() THEN l.fecha_vencimiento END) AS vencimiento,
                COALESCE(SUM(CASE WHEN l.fecha_vencimiento > CURDATE()
                THEN l.cantidad ELSE 0 END), 0) AS disponible
                FROM medicamentos m LEFT JOIN lotes l
                ON m.id_medicamento = l.id_medicamento
                WHERE m.nombre LIKE ? OR m.forma LIKE ?
                GROUP BY m.id_medicamento
                ORDER BY m.nombre";
        $q = $this->db->prepare($sql);
        $q->execute(["%$buscar%", "%$buscar%"]);
        return $q->fetchAll();
    }

    // Lotes vencidos o próximos a vencer (30 días), con unidades restantes.
    public function listarVencimientos(): array
    {
        $sql = "SELECT l.id_lote, l.codigo_lote, l.cantidad, l.fecha_vencimiento,
                m.nombre AS medicamento, DATEDIFF(l.fecha_vencimiento, CURDATE()) AS dias
                FROM lotes l INNER JOIN medicamentos m
                ON l.id_medicamento = m.id_medicamento
                WHERE l.cantidad > 0 AND l.fecha_vencimiento <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                ORDER BY l.fecha_vencimiento ASC";
        return $this->db->query($sql)->fetchAll();
    }
}
