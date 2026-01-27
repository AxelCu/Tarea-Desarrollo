<?php 
session_start();

require_once __DIR__ . '/controlador/LoginControlador.php';
require_once __DIR__ . '/controlador/AlumnoControlador.php';

$loginCtrl = new LoginControlador();
$alumnoCtrl = new AlumnoControlador();

$accion = $_GET['accion'] ?? 'default';

switch ($accion) {

    case 'login':
        $loginCtrl->login();
        break;

    case 'reporte':
        $alumnoCtrl->consultar(); // Reporte general
        break;

    case 'guardar':
        $alumnoCtrl->guardar();
        break;

    case 'crear':
        $alumnoCtrl->crear();
        break;

    case 'listar':
        $alumnoCtrl->listar();
        break;

    case 'inicio':
        require_once __DIR__ . '/vista/layout/header.php';
        echo '
        <div class="container mt-5">
            <h2 class="text-center">¡Bienvenido al sistema de alumnos!</h2>
        </div>';
        require_once __DIR__ . '/vista/layout/footer.php';
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php");
        exit;

    default:
        $loginCtrl->mostrarFormulario();
        break;
}
