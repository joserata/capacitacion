<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <title>Página de Inicio - ENCUESTAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="https://gestionapp.medellin.unal.edu.co/cdn/assets/favicon.ico">
    <link rel="stylesheet" href="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/css/kitUnal.min.css">
    <link rel="stylesheet" href="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/css/themes/main.min.css">
    <script src="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/js/kitUnal.bundle.min.js"></script>
</head>

<body class="body bg-img">

    <header class="m-0">
        <div class="section-icon">
            <div class="banner-container">
                <a href="https://unal.edu.co/" target="_blank" rel="noopener" class="icon-link">
                    <img src="https://gestionapp.medellin.unal.edu.co/cdn/assets/images/logo_unal_circle.png"
                        alt="Escudo de UNAL" mime="image/png" name="coat-of-arms.png" type="image">
                </a>
            </div>
        </div>

        <div id="divider-top"></div>

        <div id="section-menu-middle">
            <div class="padded-container">
                <p id="name-aplication">ENCUESTAS_UN</p>
            </div>
        </div>
    </header>
    

    <main class="body">

        <!----------------- HERO ----------------->
        <div class="container-fluid flex-grow-1 d-flex flex-column justify-content-center align-items-start gap-16 px-4 px-xl-8 py-4 py-lg-0">

            <div class="d-flex flex-column gap-8 justify-content-center align-items-start py-lg-10 px-lg-14 px-8 py-8 rounded-5 blur col-12 col-xl-5">
                <div class="d-flex flex-column gap-8 justify-content-center align-items-start">
                    <h1 class="text-neutral-100">ENCUESTAS_UN</h1>
                    <p class="fw-regular h5 text-neutral-100">Herramienta tecnológica para encuestas</p>
                </div>

    
    
    <a href="login.php" class="btn btn-primary btn-lg d-flex align-items-center gap-2 text-decoration-none">
        <span>Iniciar sesión</span>
        <span class="material-symbols-outlined icon">login</span>
    </a>
    <a href="registro.php" class="btn btn-outline-primary btn-lg d-flex align-items-center gap-2 text-decoration-none">
    <span>Registrarse</span>
    <span class="material-symbols-outlined icon">person_add</span>
</a>
</div>

            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 w-100 justify-content-center align-items-center py-6 px-4 px-sm-14 rounded-5 blur">
                <div class="col">
                    <a href="frontend/ver_estado_solicitud.php" class="text-decoration-none">
                        <div class="card-body p-4  gap-4 border-0 rounded-5 w-auto">
                            <span class="material-symbols-outlined icon-lg text-neutral-100">search</span>

                            <p class="h5 text-neutral-100">Estado de tu solicitud</p>

                            <p class="text-neutral-100 text-center">Consulta aqui el estado de tu solicitud para una encuesta.</p>

                        </div>
</a>
                </div>
                <div class="col">
                        <div class="card-body p-4  gap-4 border-0 rounded-5 w-auto">
                            <span class="material-symbols-outlined icon-lg text-neutral-100">monitoring</span>

                            <p class="h5 text-neutral-100">Obtén Estadísticas</p>

                            <p class="text-neutral-100 text-center">sitio en construcción.</p>

                        </div>
                </div>
                <div class="col">
                        <div class="card-body p-4  gap-4 border-0 rounded-5 w-auto">
                            <span class="material-symbols-outlined icon-lg text-neutral-100">description</span>

                            <p class="h5 text-neutral-100">Genera Documentos de encuestas</p>

                            <p class="text-neutral-100 text-center">sitio en construcción.</p>

                        </div>
                </div>
                <div class="col">
                        <div class="card-body p-4  gap-4 border-0 rounded-5 w-auto">
                            <span class="material-symbols-outlined icon-lg text-neutral-100">assignment_add</span>

                            <p class="h5 text-neutral-100">Crea Solicitudes para generar encuestas</p>

                            <p class="text-neutral-100 text-center">sitio en construcción.</p>

                        </div>
                </div>
                <div class="col">
                        <div class="card-body p-4  gap-4 border-0 rounded-5 w-auto">
                            <span class="material-symbols-outlined icon-lg text-neutral-100">help</span>

                            <p class="h5 text-neutral-100">Resuelve Dudas</p>

                            <p class="text-neutral-100 text-center">sitio en construcción.</p>

                        </div>
                </div>

            </div>



        </div>

    </main>


    <footer>
        <p class="copyright">© Copyright 2025 - Algunos Derechos Reservados</p>
        <div class="info-help">
            <p class="dependency">Sección de Mantenimiento – Sede Bogotá</p>
            <div class="vr"></div>
            <a class="help-link" href="https://gestionservicios.unal.edu.co/asmscustomer/index.html#/" target="_blank">
                <span class="material-symbols-outlined icon">contact_support</span>
                <span class="text-decoration-underline">¿Necesitas ayuda?</span>
            </a>
        </div>
        <div class="more-info">
            <p>Versión V1-2025</p>
            <div class="vr"></div>
            <p><a class="link-neutral-100" href="https://unal.edu.co/proteccion-de-datos-personales"
                    target="_blank">Tratamiento de Datos Personales</a></p>
        </div>
    </footer>


</body>
<style>
    .card {
        align-items: center;
        justify-content: center;

    }

    .card-body {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 235px;
    }

    .bg-img {
        background: linear-gradient( rgba(var(--bs-neutral-0-rgb), 0.5), rgba(var(--bs-neutral-0-rgb), 0.5) ), url("frontend/assets/images/bg-hero.jpg");
        background: url("frontend/assets/images/bg-hero.jpg") lightgray 50% / cover no-repeat;
        box-shadow: 0px 8px 12px 6px rgba(0, 0, 0, 0.15), 0px 4px 4px 0px rgba(0, 0, 0, 0.30);
        background-position: center;
        background-size: cover;
    }

    .blur {
        background: linear-gradient(124deg, rgba(0, 0, 0, 0.27) 5.12%, rgba(0, 0, 0, 0.09) 102.99%);
        backdrop-filter: blur(1.5px);
    }
    .btn-outline-white {
    --bs-btn-color: var(--bs-neutral-100);
    --bs-btn-border-color: var(--bs-neutral-100);

    --bs-btn-hover-bg: var(--bs-neutral-95);
    --bs-btn-hover-color: var(--bs-neutral-95-text);
    --bs-btn-hover-border-color: var(--bs-neutral-95);

    --bs-btn-active-bg: var(--bs-neutral-95);
    --bs-btn-active-color: var(--bs-neutral-95-text);
    --bs-btn-active-border-color: var(--bs-neutral-95);
    --bs-btn-disabled-bg: transparent;
    --bs-gradient: none;
    --bs-btn-disabled-color: var(--bs-neutral-70);
    --bs-btn-disabled-border-color: var(--bs-neutral-70);
}
</style>

</html>