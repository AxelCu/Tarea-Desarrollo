<div class="container mt-5">
    <h3>Registrar Alumno</h3>

    <form action="index.php?accion=guardar" method="POST">

        <input class="form-control mb-2" type="text" name="Cedula" placeholder="Cédula" required>
        <input class="form-control mb-2" type="text" name="Nombres" placeholder="Nombres" required>
        <input class="form-control mb-2" type="text" name="Apellidos" placeholder="Apellidos" required>
        <input class="form-control mb-2" type="email" name="Correo" placeholder="Correo">
        <input class="form-control mb-2" type="text" name="Telefono" placeholder="Teléfono">
        <input class="form-control mb-3" type="date" name="FechaNacimiento">

        <button class="btn btn-success">Guardar</button>
    </form>
</div>
