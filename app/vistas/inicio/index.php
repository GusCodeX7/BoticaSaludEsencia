
<?php
if (!defined('ENTRADA')) exit;

require_once __DIR__ . '/../../modelos/Inventario.php';

$db = Conexion::conectar();

$periodo = $_GET['periodo'] ?? 'dia';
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
    if ($m['disponible'] <= 20) $bajos++;
}
?>

<h2>Panel de administración</h2>

<form method="get">

    <input type="hidden" name="modulo" value="inicio">

    <label>
        Periodo

        <select name="periodo">

            <?php foreach (['dia' => 'Hoy', 'semana' => 'Semana', 'mes' => 'Mes'] as $k => $v) { ?>

                <option value="<?php echo $k; ?>" <?php if ($periodo == $k) echo 'selected'; ?>>
                    <?php echo $v; ?>
                </option>

            <?php } ?>

        </select>
    </label>

    <button>Consultar</button>

</form>

<div class="indicadores">

    <article>
        Ingresos
        <h2>S/ <?php echo number_format($resumen['ingresos'], 2); ?></h2>
    </article>

    <article>
        Ventas realizadas
        <h2><?php echo $resumen['cantidad']; ?></h2>
    </article>

    <article>
        Ventas anuladas
        <h2><?php echo $anuladas; ?></h2>
    </article>

    <article>
        Stock bajo o agotado
        <h2><?php echo $bajos; ?></h2>
    </article>

</div>
