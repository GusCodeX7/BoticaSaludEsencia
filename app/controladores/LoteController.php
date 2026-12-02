<?php
require_once __DIR__ . '/../modelos/Lote.php';
require_once __DIR__ . '/../modelos/Medicamento.php';
require_once __DIR__ . '/../modelos/Presentacion.php';

class LoteController
{
    public function listarMedicamentos()
    {
        return (new Medicamento())->listar();
    }

    public function listarLotes()
    {
        return (new Lote())->listar();
    }

    public function guardarDesdeFormulario($datos)
    {
        $partes = explode(':', $datos['producto'] ?? '');
        $id = (int)$partes[0];
        $tipo = $partes[1] ?? '';
        $cantidad = filter_var($datos['cantidad_presentaciones'] ?? '', FILTER_VALIDATE_INT);
        $codigo = trim($datos['codigo_lote'] ?? '');
        $fecha = $datos['fecha_vencimiento'] ?? '';
        $fechaValida = DateTime::createFromFormat('!Y-m-d', $fecha);

        if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha) {
            throw new Exception('Ingresa una fecha válida.');
        }

        foreach ($this->listarMedicamentos() as $m) {
            if ((int)$m['id_medicamento'] !== $id) {
                continue;
            }
            if (!isset(presentaciones($m)[$tipo])) {
                break;
            }
            $factor = 1;
            if ($tipo === 'blister') {
                $factor = (int)$m['unidades_por_blister'];
            } elseif ($tipo === 'caja') {
                $factor = (int)$m['unidades_por_blister'] * (int)$m['blisteres_por_caja'];
            }
            return (new Lote())->registrar($id, $codigo, (int)$cantidad, $fecha, $tipo, $factor);
        }
        throw new Exception('Selecciona una presentación válida.');
    }
}
