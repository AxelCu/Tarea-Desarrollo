<?php
require_once __DIR__ . '/../config/conexion.php';

class AlumnoModelo {

    public function obtenerTodos(){
        try {
            $conexion = new conexion();
            $conn = $conexion->conectar();

            $sql = "SELECT Id, Cedula, Nombres, Apellidos, Correo, Telefono, FechaNacimiento
                    FROM Alumnos
                    ORDER BY Id";

            $stmt = $conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en AlumnoModelo->obtenerTodos - " . $e->getMessage());
            return [];
        }
    }

    public function insertar($data){
        try {
            $conexion = new conexion();
            $conn = $conexion->conectar();

            $sql = "INSERT INTO Alumnos (Cedula, Nombres, Apellidos, Correo, Telefono, FechaNacimiento)
                    VALUES (:Cedula, :Nombres, :Apellidos, :Correo, :Telefono, :FechaNacimiento)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':Cedula' => $data['Cedula'],
                ':Nombres' => $data['Nombres'],
                ':Apellidos' => $data['Apellidos'],
                ':Correo' => $data['Correo'],
                ':Telefono' => $data['Telefono'],
                ':FechaNacimiento' => $data['FechaNacimiento']
            ]);

        } catch (PDOException $e) {
            error_log("Error en AlumnoModelo->insertar - " . $e->getMessage());
        }
    }

    public function buscarPorNombreApellido($texto){
        try {
            $conexion = new conexion();
            $conn = $conexion->conectar();

            $sql = "SELECT Id, Cedula, Nombres, Apellidos, Correo, Telefono, FechaNacimiento
                    FROM Alumnos
                    WHERE Nombres LIKE :texto OR Apellidos LIKE :texto
                    ORDER BY Id";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':texto' => '%' . $texto . '%'
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en buscarPorNombreApellido - " . $e->getMessage());
            return [];
        }
    }
}

