<?php
session_start();
ob_start();
define('ENTRADA', true);
$modulo = $_GET['modulo'] ?? 'inicio';
$error = '';

if ($modulo === 'salir') {
    $_SESSION = [];
    session_destroy();
    header('Location: ?modulo=login');
    exit;
}

if (!isset($_SESSION['id_usuario'])) {
    $modulo = 'login';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'entrar') {
        require_once __DIR__ . '/../app/controladores/LoginController.php';
        try {
            $login = new LoginController();
            if ($login->entrar(trim($_POST['usuario'] ?? ''), $_POST['clave'] ?? '')) {
                header('Location: ?modulo=inicio');
                exit;
            }
            $error = 'Usuario o contraseña incorrectos.';
        } catch (PDOException $e) {
            $error = 'No se pudo conectar a la base de datos. Revisa config.php.';
        }
    }
} else {
    $esAdmin = $_SESSION['rol'] === 'Administrador';
    if (!$esAdmin && $modulo === 'inicio') { $modulo = 'ventas'; }
    if ($esAdmin) {
        $permitidos = ['inicio', 'usuarios', 'medicamentos', 'lotes', 'inventario', 'alertas', 'ventas'];
    } else {
        $permitidos = ['inventario', 'ventas'];
    }
    if (!in_array($modulo, $permitidos, true)) {
        http_response_code(403);
        $modulo = 'sin_permiso';
    }
    // Los vendedores no pueden guardar medicamentos, usuarios ni lotes.
    if (!$esAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && $modulo !== 'ventas') {
        http_response_code(403);
        $modulo = 'sin_permiso';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Botica SaludEsencia</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header><h1>Botica SaludEsencia</h1><p>Sistema de inventario y ventas</p></header>
<?php if (isset($_SESSION['id_usuario'])) { ?>
<nav>
    <?php if ($esAdmin) { ?><a href="?modulo=inicio">Inicio</a>
    <a href="?modulo=medicamentos">Medicamentos</a><?php } ?>
    <?php if ($esAdmin) { ?>
<a href="?modulo=lotes">Lotes</a><?php } ?>
    <a href="?modulo=inventario">Inventario</a>
    <?php if ($esAdmin) { ?>
<a href="?modulo=alertas">Alertas</a><?php } ?>
    <a href="?modulo=ventas">Ventas</a>
    <?php if ($esAdmin) { ?>
<a href="?modulo=usuarios">Usuarios</a><?php } ?>
    <a href="?modulo=salir">Cerrar sesión</a>
</nav>
<?php } ?>
<main>
<?php
if ($modulo === 'login') {
    require __DIR__ . '/../app/vistas/login.php';
} elseif ($modulo === 'sin_permiso') {
    echo '<h2>Acceso no permitido</h2><p>No tienes permiso para este módulo.</p>';
} elseif ($modulo === 'inicio') {
    require __DIR__ . '/../app/vistas/inicio/index.php';
} else {
    $archivo = __DIR__ . '/../app/vistas/' . $modulo . '/index.php';
    try {
        if (file_exists($archivo)) { require $archivo; }
    } catch (PDOException $e) {
        echo '<p class="error">Revisa la conexión con MySQL.</p>';
    }
}
?>
</main>
<footer>Proyecto académico · Lenguaje de Programación II</footer>
</body>
</html>
