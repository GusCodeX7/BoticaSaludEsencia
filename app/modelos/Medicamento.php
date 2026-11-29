<?php
require_once __DIR__ . '/../config/Conexion.php';

class Medicamento
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::conectar();
    }

    public function listar()
    {
        $sql = 'SELECT * FROM medicamentos ORDER BY nombre';
        return $this->db->query($sql)->fetchAll();
    }

    public function registrar($d)
    {
        $sql = 'INSERT INTO medicamentos (
                    nombre, descripcion, forma, precio, precio_blister,
                    precio_caja, unidades_por_blister, blisteres_por_caja, stock_minimo
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $d['nombre'],
            $d['descripcion'],
            $d['forma'],
            $d['precio'],
            $d['precio_blister'],
            $d['precio_caja'],
            $d['unidades_por_blister'],
            $d['blisteres_por_caja'],
            $d['stock_minimo']
        ]);

        return $this->db->lastInsertId();
    }

    public function actualizar($id, $d)
    {
        $stmtActual = $this->db->prepare('SELECT * FROM medicamentos WHERE id_medicamento = ?');
        $stmtActual->execute([$id]);
        $anterior = $stmtActual->fetch();

        $stmtLotes = $this->db->prepare('SELECT COUNT(*) FROM lotes WHERE id_medicamento = ?');
        $stmtLotes->execute([$id]);
        $tieneLotes = $stmtLotes->fetchColumn();

        $cambioEquivalencia = (
            $anterior['forma'] != $d['forma'] ||
            $anterior['unidades_por_blister'] != $d['unidades_por_blister'] ||
            $anterior['blisteres_por_caja'] != $d['blisteres_por_caja']
        );

        if ($tieneLotes && $cambioEquivalencia) {
            throw new Exception('No cambies equivalencias de un medicamento con lotes registrados.');
        }

        $sql = 'UPDATE medicamentos SET
                    nombre = ?, descripcion = ?, forma = ?, precio = ?,
                    precio_blister = ?, precio_caja = ?, unidades_por_blister = ?,
                    blisteres_por_caja = ?, stock_minimo = ?
                WHERE id_medicamento = ?';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $d['nombre'],
            $d['descripcion'],
            $d['forma'],
            $d['precio'],
            $d['precio_blister'],
            $d['precio_caja'],
            $d['unidades_por_blister'],
            $d['blisteres_por_caja'],
            $d['stock_minimo'],
            $id
        ]);
    }
}