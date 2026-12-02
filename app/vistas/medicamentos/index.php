<?php
if (!defined('ENTRADA')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../../controladores/MedicamentoController.php';

$controlador = new MedicamentoController();
$mensaje = '';
$formas = ['Tableta', 'Cápsula', 'Jarabe', 'Crema', 'Gel', 'Polvo', 'Gotas', 'Inyectable'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $d = [
            'nombre'               => trim($_POST['nombre'] ?? ''),
            'descripcion'          => trim($_POST['descripcion'] ?? ''),
            'precio'               => (float) ($_POST['precio'] ?? 0),
            'precio_blister'       => (float) ($_POST['precio_blister'] ?? 0),
            'precio_caja'          => (float) ($_POST['precio_caja'] ?? 0),
            'unidades_por_blister' => (int) ($_POST['unidades_por_blister'] ?? 0),
            'blisteres_por_caja'   => (int) ($_POST['blisteres_por_caja'] ?? 0),
            'stock_minimo'         => 20,
            'forma'                => $_POST['forma'] ?? 'Tableta'
        ];

        if (
            $d['nombre'] === '' ||
            $d['unidades_por_blister'] < 1 ||
            $d['blisteres_por_caja'] < 1 ||
            $d['stock_minimo'] < 0 ||
            $d['precio'] <= 0 ||
            $d['precio_blister'] < 0 ||
            $d['precio_caja'] < 0
        ) {
            throw new Exception('Completa los datos. Precio cero desactiva una presentación opcional.');
        }

        if (!in_array($d['forma'], $formas)) {
            throw new Exception('Forma inválida.');
        }

        if (!in_array($d['forma'], ['Tableta', 'Cápsula'])) {
            $d['precio_blister'] = 0;
            $d['unidades_por_blister'] = 1;
        }

        if (($_POST['accion'] ?? '') === 'editar') {
            $controlador->actualizar((int) $_POST['id_medicamento'], $d);
        } else {
            $controlador->guardar($d);
        }

        header('Location: ?modulo=medicamentos&ok=1');
        exit;
    } catch (Throwable $e) {
        $mensaje = $e->getMessage();
    }
}

if (isset($_GET['ok'])) {
    $mensaje = 'Medicamento guardado correctamente.';
}

$medicamentos = $controlador->index();
$editar = null;
$idEditar = (int) ($_GET['editar'] ?? 0);

foreach ($medicamentos as $m) {
    if ((int) $m['id_medicamento'] === $idEditar) {
        $editar = $m;
    }
}

function campo($clave, $etiqueta, $editar, $tipo = 'number', $paso = '1')
{
    $defecto = '';
    if (in_array($clave, ['precio_blister', 'precio_caja'])) {
        $defecto = 0;
    } elseif (in_array($clave, ['unidades_por_blister', 'blisteres_por_caja'])) {
        $defecto = 1;
    }

    $valor = htmlspecialchars((string) ($editar[$clave] ?? $defecto), ENT_QUOTES, 'UTF-8');
    $extra = ($tipo === 'number') ? 'min="0" step="' . $paso . '"' : '';

    echo '<label>' . htmlspecialchars($etiqueta);
    echo '<input name="' . $clave . '" type="' . $tipo . '" value="' . $valor . '" ' . $extra . ' required>';
    echo '</label>';
}
?>

<h2>Medicamentos</h2>
<p>Registra los datos, precios y equivalencias. Las existencias solo se ingresan desde Lotes.</p>

<?php if ($mensaje) { ?>
    <p class="mensaje"><?php echo htmlspecialchars($mensaje); ?></p>
<?php } ?>

<?php if ($esAdmin) { ?>
    <form method="post">
        <input type="hidden" name="accion" value="<?php echo $editar ? 'editar' : 'crear'; ?>">

        <?php if ($editar) { ?>
            <input type="hidden" name="id_medicamento" value="<?php echo (int) $editar['id_medicamento']; ?>">
        <?php } ?>

        <?php campo('nombre', 'Nombre', $editar, 'text'); ?>
        <?php campo('descripcion', 'Descripción', $editar, 'text'); ?>

        <label>
            Forma farmacéutica
            <select name="forma">
                <?php foreach ($formas as $forma) { ?>
                    <option <?php if (($editar['forma'] ?? '') == $forma) echo 'selected'; ?>>
                        <?php echo $forma; ?>
                    </option>
                <?php } ?>
            </select>
        </label>

        <?php campo('precio', 'Precio por unidad (S/)', $editar, 'number', '0.01'); ?>
        <?php campo('precio_blister', 'Precio por blíster (S/)', $editar, 'number', '0.01'); ?>
        <?php campo('precio_caja', 'Precio por caja (S/)', $editar, 'number', '0.01'); ?>
        <?php campo('unidades_por_blister', 'Unidades / tabletas por blíster', $editar); ?>
        <?php campo('blisteres_por_caja', 'Blísteres por caja (o unidades base si no hay blíster)', $editar); ?>

        <button><?php echo $editar ? 'Guardar cambios' : 'Registrar medicamento'; ?></button>

        <?php if ($editar) { ?>
            <a href="?modulo=medicamentos">Cancelar</a>
        <?php } ?>
    </form>
<?php } ?>

<h3>Medicamentos registrados</h3>
<div class="tabla">
    <table>
        <tr>
            <th>Medicamento / forma</th>
            <th>Unidad S/</th>
            <th>Blíster S/</th>
            <th>Caja S/</th>
            <th>Equivalencia</th>
            <th>Stock mínimo</th>
            <th>Acción</th>
        </tr>

        <?php foreach ($medicamentos as $m) { ?>
            <tr>
                <td><?php echo htmlspecialchars($m['nombre'] . ' / ' . $m['forma']); ?></td>
                <td><?php echo number_format($m['precio'], 2); ?></td>
                <td><?php echo number_format($m['precio_blister'], 2); ?></td>
                <td><?php echo number_format($m['precio_caja'], 2); ?></td>
                <td>
                    <?php echo (int) $m['unidades_por_blister']; ?> unidades/blíster;
                    <?php echo (int) $m['blisteres_por_caja']; ?> blísteres/caja
                </td>
                <td><?php echo (int) $m['stock_minimo']; ?></td>
                <td>
                    <?php if ($esAdmin) { ?>
                        <a href="?modulo=medicamentos&amp;editar=<?php echo (int) $m['id_medicamento']; ?>">Editar</a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>