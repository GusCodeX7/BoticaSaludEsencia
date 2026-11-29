
<?php
if (!defined('ENTRADA')) {
    exit;
}

require_once __DIR__ . '/../../modelos/Inventario.php';
require_once __DIR__ . '/../../modelos/Presentacion.php';

// Buscar medicamentos
$buscar = trim($_GET['buscar'] ?? '');

$modelo = new Inventario();
$filas = $modelo->listarStock($buscar);
?>

<h2>Inventario</h2>

<!-- Formulario de búsqueda -->

<form method="get">

    <input type="hidden" name="modulo" value="inventario">

    <label>
        Buscar medicamento
        <input name="buscar" value="<?php echo htmlspecialchars($buscar); ?>">
    </label>

    <button type="submit">Buscar</button>

</form>

<!-- Tabla de inventario -->

<div class="tabla">
    <table>
        <tr>
            <th>Medicamento</th>
            <th>Forma</th>
            <th>Disponible</th>
            <th>Precios</th>
            <th>Próximo vencimiento</th>
            <th>Estado</th>
        </tr>

        <?php foreach ($filas as $m) { ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($m['nombre']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($m['forma']); ?>
                </td>

                <td>
                    <?php echo $m['disponible'] . ' ' . nombreBase($m['forma']); ?>
                </td>

                <td>
                    <?php
                    foreach (presentaciones($m) as $tipo => $nombre) {
                        $precio = precioPresentacion($m, $tipo);

                        echo $nombre . ' S/ ' . number_format($precio, 2);
                        echo '<br>';
                    }
                    ?>
                </td>

                <td>
                    <?php echo $m['vencimiento'] ?? 'Sin stock'; ?>
                </td>

                <td>
                    <?php
                    if ($m['disponible'] == 0) {
                        echo 'Agotado';
                    } elseif ($m['disponible'] <= 20) {
                        echo 'Stock bajo';
                    } else {
                        echo 'Disponible';
                    }
                    ?>
                </td>
            </tr>

        <?php } ?>

    </table>
</div>
