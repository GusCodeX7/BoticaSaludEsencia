<?php
if (!defined('ENTRADA')) { http_response_code(403); exit; }

require_once __DIR__ . '/../../controladores/LoteController.php';

$controller = new LoteController();
$mensaje = isset($_GET['ok']) ? 'Lote registrado; stock actualizado.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $controller->guardarDesdeFormulario($_POST);
        header('Location: ?modulo=lotes&ok=1');
        exit;
    } catch (Throwable $e) {
        $mensaje = $e->getMessage();
    }
}

$medicamentos = $controller->listarMedicamentos();
$lotes = $controller->listarLotes();
$pre = (int)($_GET['medicamento'] ?? 0);
$hoy = date('Y-m-d');
$en30Dias = date('Y-m-d', strtotime('+30 days'));
?>

<h2>Registrar lote</h2>
<p>Selecciona un medicamento existente. Cada entrega nueva lleva su código real y fecha de vencimiento.</p>

<?php if ($mensaje): ?>
    <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post">
    <label>Medicamento y presentación
        <select name="producto" required>
            <option value="">Seleccionar</option>
            <?php foreach ($medicamentos as $m): ?>
                <?php foreach (presentaciones($m) as $tipo => $nombre): ?>
                    <option value="<?= $m['id_medicamento'] . ':' . $tipo ?>" <?= $pre === (int)$m['id_medicamento'] && $tipo === 'unidad' ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nombre'] . ' - ' . $nombre) ?>
                    </option>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Código del lote
        <input name="codigo_lote" maxlength="50" required>
    </label>

    <label>Cantidad de presentaciones recibidas
        <input type="number" min="1" name="cantidad_presentaciones" required>
    </label>

    <p>Las unidades por blíster y los blísteres por caja se toman de Medicamentos. El stock se guarda en unidades individuales.</p>

    <label>Fecha de vencimiento
        <input type="date" name="fecha_vencimiento" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
    </label>

    <button>Registrar lote</button>
</form>

<h3>Lotes registrados</h3>
<div class="tabla">
    <table>
        <tr>
            <th>Medicamento</th>
            <th>Lote</th>
            <th>Ingreso</th>
            <th>Unidades restantes</th>
            <th>Vencimiento</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($lotes as $l): ?>
            <?php
            $estado = 'Vigente';
            if ($l['fecha_vencimiento'] <= $hoy) {
                $estado = 'Vencido / inactivo';
            } elseif ($l['fecha_vencimiento'] <= $en30Dias) {
                $estado = 'Próximo a vencer';
            }
            ?>
            <tr>
                <td><?= htmlspecialchars($l['medicamento']) ?></td>
                <td><?= htmlspecialchars($l['codigo_lote']) ?></td>
                <td><?= (int)$l['cantidad_presentaciones'] . ' ' . htmlspecialchars($l['presentacion']) ?>(s)</td>
                <td><?= (int)$l['cantidad'] ?></td>
                <td><?= htmlspecialchars($l['fecha_vencimiento']) ?></td>
                <td><?= $estado ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
