<?php
require 'check_session.php';

$title = 'Dashboard - Sistema UNAL';
include 'includes/header.php';
?>

<main class="body">
    <nav class="navbar navbar-expand-lg bg-neutral-100" data-home="true" aria-label="Navegación">
        <ul class="ms-auto navbar-nav flex-row">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div class="dropdown user-section user-section-primary avatar-primary">
                <div class="user-section-avatar avatar-mn" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar avatar-mn"></div>
                    <div class="user-section-indicator"></div>
                </div>

                <div class="user-section-menu dropdown-menu dropdown-menu-end">
                    <div class="user-section-avatar-info">
                        <div class="avatar avatar-mn" data-bs-toggle="dropdown" aria-expanded="false"></div>
                        <div>
                            <p class="fw-bold"><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></p>
                            <p><?= htmlspecialchars($_SESSION['usuario_correo']) ?></p>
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

                    <a class="user-section-menu-item d-flex gap-3" href="logout.php">
                        <div class="user-section-menu-item-content">
                            Cerrar Sesión
                        </div>
                    </a>

                </div>
            </div>
        </ul>
        <div class="container-fluid">
            <div class="collapse navbar-collapse w-100" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">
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
            </div>
        </div>
    </nav>

    <div class="row d-flex flex-grow-1 row m-0 p-4 p-xl-8 g-4">
        <div class="col-xl-2 card-chart">
            <div class="bg-neutral-100 h-100 rounded-5"></div>
        </div>
        <div class="col d-flex flex-column gap-4 flex-grow-1">
            <nav aria-label="breadcrumb" class="bg-neutral-100 rounded-5 p-3">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="#">Encuestas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>
            <div class="d-flex flex-column gap-4 flex-grow-1">
                <div class="row g-4">
                    <div class="col-lg-3 card-stat">
                        <div class="bg-neutral-100 h-100 w-100 rounded-5"></div>
                    </div>
                    <div class="col-lg-3 card-stat">
                        <div class="bg-neutral-100 h-100 w-100 rounded-5"></div>
                    </div>
                    <div class="col-lg-3 card-stat">
                        <div class="bg-neutral-100 h-100 w-100 rounded-5"></div>
                    </div>
                    <div class="col-lg-3 card-stat">
                        <div class="bg-neutral-100 h-100 w-100 rounded-5"></div>
                    </div>
                </div>
                <div class="row g-4 flex-grow-1">
                    <div class="col-lg-9 d-flex flex-column">
                        <div class="row flex-grow-1 g-4">
                            <div class="col-lg-4 card-chart">
                                <div class="bg-neutral-100 rounded-5 w-100 h-100"></div>
                            </div>
                            <div class="col-lg-8 card-chart">
                                <div class="bg-neutral-100 rounded-5 w-100 h-100"></div>
                            </div>
                            <div class="col-lg-8 card-chart">
                                <div class="bg-neutral-100 rounded-5 w-100 h-100"></div>
                            </div>
                            <div class="col-lg-4 card-chart">
                                <div class="bg-neutral-100 rounded-5 w-100 h-100"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 card-chart">
                        <div class="bg-neutral-100 h-100 w-100 rounded-5"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</main>

<style>
    .card-stat {
        min-height: 12vh;
    }

    .card-chart {
        min-height: 40vh;
    }
</style>

<?php
include 'includes/footer.php';
?>
