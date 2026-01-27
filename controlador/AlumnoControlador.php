<?php
require_once __DIR__ . '/../modelo/AlumnoModelo.php';

class AlumnoControlador {

    // REPORTE: buscar + registrar + listar
    public function consultar() {
        $modelo = new AlumnoModelo();

        $busqueda = $_GET['busqueda'] ?? null;

        if ($busqueda) {
            $alumnos = $modelo->buscarPorNombreApellido($busqueda);
        } else {
            $alumnos = $modelo->obtenerTodos();
        }

        $cantidad = count($alumnos);

        require_once __DIR__ . '/../vista/layout/header.php';
        require_once __DIR__ . '/../vista/listadoAlumnos.php';
        require_once __DIR__ . '/../vista/layout/footer.php';
    }

    // ALUMNOS → Crear
    public function crear() {
        require_once __DIR__ . '/../vista/layout/header.php';
        require_once __DIR__ . '/../vista/RegistrarAlumno.php';
        require_once __DIR__ . '/../vista/layout/footer.php';
    }

    // ALUMNOS → Listar
    public function listar() {
        $modelo = new AlumnoModelo();
        $alumnos = $modelo->obtenerTodos();
        $cantidad = count($alumnos);

        require_once __DIR__ . '/../vista/layout/header.php';
        require_once __DIR__ . '/../vista/listadoAlumnos.php';
        require_once __DIR__ . '/../vista/layout/footer.php';
    }

    public function guardar() {
        if ($_POST) {
            $modelo = new AlumnoModelo();
            $modelo->insertar($_POST);
            header("Location: index.php?accion=reporte");
            exit;
        }
    }
}
