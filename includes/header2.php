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

