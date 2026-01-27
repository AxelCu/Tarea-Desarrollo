<?php include __DIR__ . '/layout/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-3">Listado de Alumnos</h2>
    <p class="text-muted">Cantidad de registros: <?php echo $cantidad; ?></p>

    <h3 class="mb-3">Buscar Alumno</h3>

    <form method="GET" action="index.php" class="mb-4">
        <input type="hidden" name="accion" value="reporte">

        <div class="row">
            <div class="col-md-4">
                <input type="text" name="busqueda" class="form-control mb-2" placeholder="Buscar por nombre o apellido">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
        </div>
    </form>

    <h3 class="mb-3">Registrar Alumno</h3>

    <form method="POST" action="index.php?accion=guardar" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <input type="text" name="Cedula" class="form-control mb-2" placeholder="Cédula" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="Nombres" class="form-control mb-2" placeholder="Nombres" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="Apellidos" class="form-control mb-2" placeholder="Apellidos" required>
            </div>
            <div class="col-md-4">
                <input type="email" name="Correo" class="form-control mb-2" placeholder="Correo">
            </div>
            <div class="col-md-4">
                <input type="text" name="Telefono" class="form-control mb-2" placeholder="Teléfono">
            </div>
            <div class="col-md-4">
                <input type="date" name="FechaNacimiento" class="form-control mb-2">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>

    <table class="table table-bordered border-primary table-hover table-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cédula</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Fecha de Nacimiento</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($alumnos as $fila): ?>
                <tr>
                    <td><?php echo $fila['Id']; ?></td>
                    <td><?php echo $fila['Cedula']; ?></td>
                    <td><?php echo $fila['Nombres']; ?></td>
                    <td><?php echo $fila['Apellidos']; ?></td>
                    <td><?php echo $fila['Correo']; ?></td>
                    <td><?php echo $fila['Telefono']; ?></td>
                    <td><?php echo $fila['FechaNacimiento']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
