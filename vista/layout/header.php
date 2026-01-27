<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller de Gestión de Alumnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?accion=inicio">Inicio</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">

                <!-- ALUMNOS -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Alumnos
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="index.php?accion=crear">
                                Registrar Alumno
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="index.php?accion=listar">
                                Lista Alumnos
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- REPORTE -->
                <li class="nav-item">
                    <a class="nav-link" href="index.php?accion=reporte">Reporte</a>
                </li>

            </ul>

            <!-- PERFIL / USUARIO -->
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['usuario']['usuario'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                            <?= $_SESSION['usuario']['usuario'] ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="index.php?accion=logout">
                                    Cerrar sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>

        </div>
    </div>
</nav>
