<?php
require_once __DIR__ . '/Inventario.php';

class Dashboard
{
    public function consultar($periodo)
    {
        $db = Conexion::conectar();

        $condicion = 'DATE(fecha_venta)=CURDATE()';

        if ($periodo == 'semana')
            $condicion = 'YEARWEEK(fecha_venta,1)=YEARWEEK(CURDATE(),1)';

        if ($periodo == 'mes')
            $condicion = 'YEAR(fecha_venta)=YEAR(CURDATE()) AND MONTH(fecha_venta)=MONTH(CURDATE())';

        $resumen = $db->query("SELECT COUNT(*) cantidad, COALESCE(SUM(total),0) ingresos FROM ventas WHERE estado='Realizada' AND $condicion")->fetch();

        $anuladas = $db->query("SELECT COUNT(*) FROM ventas WHERE estado='Anulada' AND $condicion")->fetchColumn();

        $inventario = new Inventario();
        $bajos = 0;

        foreach ($inventario->listarStock() as $m) {
            if ($m['disponible'] <= $m['stock_minimo']) $bajos++;
        }
        return ['resumen' => $resumen, 'anuladas' => $anuladas, 'bajos' => $bajos];
    }
}
