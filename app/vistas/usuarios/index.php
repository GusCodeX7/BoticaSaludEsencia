
<?php
if (!defined('ENTRADA')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../../controladores/UsuarioController.php';

$controlador = new UsuarioController();
$mensaje = '';

// Registrar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar_usuario') {

    $dni = trim($_POST['dni'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $celular = trim($_POST['celular'] ?? '');
    $estado = $_POST['estado'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = $_POST['clave'] ?? '';
    $rol = $_POST['rol'] ?? '';

    // Validar los datos ingresados
    if (
        !preg_match('/^[0-9]{8}$/', $dni) ||
        !preg_match('/^[0-9]{9}$/', $celular) ||
        $apellidos === '' ||
        !in_array($estado, ['Activo', 'Inactivo']) ||
        $nombre === '' ||
        $usuario === '' ||
        strlen($clave) < 6 ||
        !in_array($rol, ['Administrador', 'Vendedor'], true)
    ) {
        $mensaje = 'Completa los datos. La contraseña debe tener al menos 6 caracteres.';
    } else {
        try {
            $controlador->guardar(
                $nombre,
                $usuario,
                $clave,
                $rol,
                $dni,
                $apellidos,
                $celular,
                $estado
            );

            header('Location: ?modulo=usuarios&ok=1');
            exit;

        } catch (PDOException $e) {
            $mensaje = 'No se pudo registrar el usuario. Revisa si el nombre de usuario ya existe.';
        }
    }
}

// Mensaje de registro correcto
if (isset($_GET['ok'])) {
    $mensaje = 'Usuario registrado correctamente.';
}

// Obtener los usuarios registrados
$usuarios = $controlador->index();
?>

<h2>Usuarios</h2>
<p>Registro y consulta de usuarios del sistema.</p>

<?php if ($mensaje) { ?>
    <p class="mensaje">
        <?php echo htmlspecialchars($mensaje); ?>
    </p>
<?php } ?>

<!-- Formulario de registro -->

<h3>Registrar usuario</h3>

<form method="post" action="?modulo=usuarios">

    <input type="hidden" name="accion" value="guardar_usuario">

    <label>
        DNI
        <input name="dni" pattern="[0-9]{8}" maxlength="8" required>
    </label>

    <label>
        Apellidos
        <input name="apellidos" required maxlength="100">
    </label>

    <label>
        Celular
        <input name="celular" pattern="[0-9]{9}" maxlength="9" required>
    </label>

    <label>
        Estado
        <select name="estado">
            <option>Activo</option>
            <option>Inactivo</option>
        </select>
    </label>

    <label>
        Nombres
        <input name="nombre" required maxlength="100" placeholder="Nombre completo">
    </label>

    <label>
        Usuario
        <input name="usuario" required maxlength="50" placeholder="Nombre de usuario">
    </label>

    <label>
        Contraseña
        <input name="clave" type="password" required minlength="6" placeholder="Mínimo 6 caracteres">
    </label>

    <label>
        Rol
        <select name="rol">
            <option value="Administrador">Administrador</option>
            <option value="Vendedor">Vendedor</option>
        </select>
    </label>

    <button type="submit">Guardar usuario</button>

</form>

<!-- Lista de usuarios -->

<h3>Usuarios registrados</h3>

<table>
    <tr>
        <th>ID</th>
        <th>DNI</th>
        <th>Nombres y apellidos</th>
        <th>Celular</th>
        <th>Estado</th>
        <th>Usuario</th>
        <th>Rol</th>
    </tr>

    <?php foreach ($usuarios as $u) { ?>
        <tr>
            <td><?php echo (int)$u['id_usuario']; ?></td>
            <td><?php echo htmlspecialchars($u['dni'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($u['nombre'] . ' ' . $u['apellidos']); ?></td>
            <td><?php echo htmlspecialchars($u['celular']); ?></td>
            <td><?php echo htmlspecialchars($u['estado']); ?></td>
            <td><?php echo htmlspecialchars($u['usuario']); ?></td>
            <td><?php echo htmlspecialchars($u['rol']); ?></td>
        </tr>
    <?php } ?>
</table>
