<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================================
   DATOS DE SESIÓN SEGÚN TU LOGIN
   ===================================================== */
$nombre = $_SESSION['usuario_nombre'] ?? 'Invitado';
$correo = $_SESSION['usuario_correo'] ?? 'Sin correo';
$rol    = $_SESSION['rol'] ?? '';
?>
<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <title><?= $title ?? 'Aplicación UNAL' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/x-icon"
        href="https://gestionapp.medellin.unal.edu.co/cdn/assets/favicon.ico">

    <link rel="stylesheet"
        href="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/css/kitUnal.min.css">

    <link rel="stylesheet"
        href="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/css/themes/main.min.css">

    <script src="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/js/kitUnal.bundle.min.js"></script>
    
</head>

<body class="body bg-neutral-90 bg-opacity-70">

<header class="m-0 bg-opacity-100">

    <div class="section-icon">
        <div class="banner-container">
            <a href="https://unal.edu.co/" target="_blank" rel="noopener" class="icon-link">
                <img src="https://gestionapp.medellin.unal.edu.co/cdn/assets/images/logo_unal_circle.png"
                    alt="Escudo de UNAL">
            </a>
        </div>
    </div>

    <div id="divider-top"></div>

    <div id="section-menu-middle">
        <div class="padded-container">
            <p id="name-aplication"><?= $app_name ?? 'Sistema de Encuestas UNAL' ?></p>
        </div>
    </div>

</header>

<main class="body">

<nav class="navbar navbar-expand-lg bg-neutral-100" aria-label="Navegación">

    <div class="container-fluid">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent">
            <span class="material-symbols-outlined">menu</span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
                        <span class="material-symbols-outlined">home</span>
                        Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <span class="material-symbols-outlined">notifications</span>
                        Notificaciones
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <span class="material-symbols-outlined">mail</span>
                        Mensajes
                    </a>
                </li>

            </ul>

            <!-- USER MENU -->
            <div class="dropdown user-section user-section-primary avatar-primary ms-3">

                <div class="user-section-avatar avatar-mn" data-bs-toggle="dropdown">

                    <div class="avatar avatar-mn"></div>
                    <div class="user-section-indicator"></div>

                </div>

                <div class="user-section-menu dropdown-menu dropdown-menu-end">

                    <div class="user-section-avatar-info">

                        <div class="avatar avatar-mn"></div>

                        <div>
                            <p class="fw-bold"><?= htmlspecialchars($nombre) ?></p>
                            <p class="text-muted"><?= htmlspecialchars($correo) ?></p>
                            <?php if ($rol): ?>
                                <small class="text-secondary">Rol: <?= htmlspecialchars($rol) ?></small>
                            <?php endif; ?>
                        </div>

                    </div>

                    <hr class="hr bg-neutral-80"/>

                    <a class="user-section-menu-item" href="#">
                        <div class="user-section-menu-item-content">
                            <span class="material-symbols-outlined icon">settings</span>
                            Configuración
                        </div>
                    </a>

                    <a class="user-section-menu-item" href="#">
                        <div class="user-section-menu-item-content">
                            <span class="material-symbols-outlined icon">security</span>
                            Seguridad
                        </div>
                    </a>

                    <a class="user-section-menu-item" href="#">
                        <div class="user-section-menu-item-content">
                            <span class="material-symbols-outlined icon">construction</span>
                            Herramientas
                        </div>
                    </a>

                    <hr class="hr bg-neutral-80"/>

                    <a class="user-section-menu-item d-flex gap-3 text-danger" href="logout.php">
                        <div class="user-section-menu-item-content">
                            Cerrar Sesión
                        </div>
                    </a>

                </div>

            </div>

        </div>
    </div>

</nav>