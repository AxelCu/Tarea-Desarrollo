<div class="container mt-5">
    <h3>Listado de Alumnos</h3>
    <p class="text-muted">Cantidad de registros: <?= $cantidad ?></p>

    <?php if ($_GET['accion'] === 'reporte'): ?>
        <form method="GET" action="index.php" class="mb-3">
            <input type="hidden" name="accion" value="reporte">
            <input class="form-control mb-2" type="text" name="busqueda" placeholder="Buscar por nombre o apellido">
            <button class="btn btn-primary">Buscar</button>
        </form>
    <?php endif; ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cédula</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Fecha Nacimiento</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($alumnos as $a): ?>
                <tr>
                    <td><?= $a['Id'] ?></td>
                    <td><?= $a['Cedula'] ?></td>
                    <td><?= $a['Nombres'] ?></td>
                    <td><?= $a['Apellidos'] ?></td>
                    <td><?= $a['Correo'] ?></td>
                    <td><?= $a['Telefono'] ?></td>
                    <td><?= $a['FechaNacimiento'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
