<?php
require_once __DIR__ . '/../modelo/AlumnoModelo.php';

class AlumnoControlador {

    public function consultar(){
        $alumnoModelo = new AlumnoModelo();
        $alumnos = $alumnoModelo->obtenerTodos();
        $cantidad = count($alumnos);

        require_once __DIR__ . '/../vista/listadoAlumnos.php';
    }

    public function guardar(){
        if ($_POST) {
            $modelo = new AlumnoModelo();
            $modelo->insertar($_POST);
            header("Location: index.php?accion=reporte");
            exit;
        }
    }
}
