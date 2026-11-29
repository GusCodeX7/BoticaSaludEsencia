
<?php
if (!defined('ENTRADA')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../../modelos/Inventario.php';

$inventario = new Inventario();

$stock = $inventario->listarStock();
$vencimientos = $inventario->listarVencimientos();

// Buscar medicamentos con stock bajo
$bajos = [];

foreach ($stock as $m) {
    if ($m['disponible'] <= $m['stock_minimo']) {
        $bajos[] = $m;
    }
}
?>

<h2>Alertas de la botica</h2>

<p>
    Estas alertas se calculan al abrir la página.
    No envían notificaciones automáticas.
</p>

<!-- Alertas de reposición -->

<h3>Alertas de reposición</h3>

<?php if (!$bajos) { ?>

    <p class="aviso">
        No hay medicamentos con stock bajo.
    </p>

<?php } else { ?>

    <p class="advertencia">
        Hay <?php echo count($bajos); ?> medicamento(s) que necesitan reposición.
    </p>

    <div class="tabla">
        <table>
            <tr>
                <th>Medicamento</th>
                <th>Stock disponible</th>
                <th>Stock mínimo</th>
                <th>Acción</th>
            </tr>

            <?php foreach ($bajos as $m) { ?>

                <tr>
                    <td>
                        <?php echo htmlspecialchars($m['nombre']); ?>
                    </td>

                    <td>
                        <?php echo (int)$m['disponible']; ?>
                    </td>

                    <td>
                        <?php echo (int)$m['stock_minimo']; ?>
                    </td>

                    <td>
                        <a class="accion" href="?modulo=lotes&amp;medicamento=<?php echo (int)$m['id_medicamento']; ?>">
                            Reponer
                        </a>
                    </td>
                </tr>

            <?php } ?>

        </table>
    </div>

<?php } ?>

<!-- Alertas de vencimiento -->

<h3>Alertas de vencimiento</h3>

<p>
    Se muestran lotes vencidos y los que vencen dentro de los próximos 30 días.
</p>

<?php if (!$vencimientos) { ?>

    <p class="aviso">
        No hay lotes vencidos ni próximos a vencer con unidades restantes.
    </p>

<?php } else { ?>

    <div class="tabla">
        <table>
            <tr>
                <th>Medicamento</th>
                <th>Lote</th>
                <th>Unidades</th>
                <th>Vencimiento</th>
                <th>Estado</th>
            </tr>

            <?php foreach ($vencimientos as $l) {

                // Verificar el estado del lote
                $dias = (int)$l['dias'];

                if ($dias < 0) {
                    $estado = 'Vencido';
                } elseif ($dias == 0) {
                    $estado = 'Vence hoy';
                } else {
                    $estado = 'Vence en ' . $dias . ' días';
                }
            ?>

                <tr>
                    <td>
                        <?php echo htmlspecialchars($l['medicamento']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($l['codigo_lote']); ?>
                    </td>

                    <td>
                        <?php echo (int)$l['cantidad']; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($l['fecha_vencimiento']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($estado); ?>
                    </td>
                </tr>

            <?php } ?>

        </table>
    </div>

<?php } ?>
