<?php
// Asegura que estén definidas las variables necesarias
$title = $title ?? 'Aplicación UNAL';
$app_name = $app_name ?? 'Sistema UNAL';
$breadcrumb = $breadcrumb ?? '';
$content = $content ?? '<p>Sin contenido</p>';
?>

<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
  <meta charset="utf-8">
  <title><?= $title ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="https://gestionapp.medellin.unal.edu.co/cdn/assets/favicon.ico">
  <link rel="stylesheet" href="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/css/kitUnal.min.css">
  <link rel="stylesheet" href="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/css/themes/main.min.css">
  <script src="https://gestionapp.unal.edu.co/cdn/kitUnal/12112024/js/kitUnal.bundle.min.js"></script>
  <style>
    /* Sidenav collapsed state */
    #main-container.sidenav-collapsed #sidenav-container {
        flex: 0 0 80px; /* Fixed width for collapsed state */
        max-width: 80px;
        overflow: hidden; /* Hide overflowing text */
    }

    #main-container.sidenav-collapsed #sidenav-container .sidenav-menu .item .text {
        display: none; /* Hide text */
    }

    #main-container.sidenav-collapsed #sidenav-container .sidenav-menu .item .icon {
        margin: 0 auto; /* Center icons */
    }

    /* Adjust content area when sidenav is collapsed */
    #main-container.sidenav-collapsed #content-container {
        flex: 1; /* Take remaining space */
    }

    /* Adjust the button position inside the sidenav title */
    .sidenav-menu .section .title {
        display: flex;
        align-items: center;
        gap: 0.5rem; /* Adjust gap between button and text */
        justify-content: space-between; /* Push button to one side, text to other */
    }
    /* Hide the text "Menú" when collapsed */
    #main-container.sidenav-collapsed .sidenav-menu .section .title .text-menu {
        display: none;
    }

    /* --- Animación de Fade-in para el menú --- */
    #sidenav-container {
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    /* --- Fin de la animación --- */

    /* --- Estilos del Loader --- */
    #loader-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.8);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: opacity 0.3s ease;
      opacity: 0;
      pointer-events: none; /* Inicialmente no interactivo */
    }
    #loader-overlay.visible {
      opacity: 1;
      pointer-events: all; /* Interactivo cuando es visible */
    }
    /* --- Fin de los estilos del Loader --- */
  </style>
</head>

<body class="body bg-neutral-90 bg-opacity-70">

  <div id="loader-overlay">
    <div class="spinner-border text-primary" role="status">
      <span class="visually-hidden">Cargando...</span>
    </div>
  </div>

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
        <p id="name-aplication"><?= $app_name ?></p>
      </div>
    </div>
  </header>

  <main class="body gap-4 bg-opacity-100">
    <nav class="navbar navbar-expand-xl bg-neutral-100">
      <ul class="ms-auto navbar-nav flex-row">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="material-symbols-outlined">menu</span>
        </button>
        <div class="dropdown user-section user-section-primary avatar-primary">
          <div class="user-section-avatar avatar-mn" data-bs-toggle="dropdown" tabindex="0">
            <div class="avatar avatar-mn"></div>
            <div class="user-section-indicator"></div>
          </div>
          <div class="user-section-menu dropdown-menu dropdown-menu-end">
            <div class="user-section-avatar-info">
              <div class="avatar avatar-mn"></div>
              <div>
                <p class="fw-bold"><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Usuario') ?></p>
                <p><?= htmlspecialchars($_SESSION['rol'] ?? 'Rol no definido') ?></p>
              </div>
            </div>
            <hr class="hr bg-neutral-80">
            <a href="/manttbog/frontend/logout.php" class="user-section-menu-item d-flex gap-3">
              <div class="user-section-menu-item-content">Cerrar Sesión</div>
            </a>
          </div>
        </div>
      </ul>
    </nav>

    <div id="main-container" class="d-flex flex-column flex-xl-row flex-grow-1 m-0 p-4 p-xl-4 g-4">
      <!-- SIDENAV -->
      <div id="sidenav-container" class="col-12 col-xl-2">
        <nav class="navbar navbar-expand-xl m-0 p-0 d-block h-xl-100" style="--bs-navbar-min-height: 0;">
          <div class="collapse navbar-collapse w-100 h-100 m-0 show" id="sidenavMenu">
            <div class="sidenav-menu on-primary w-100 rounded-5">
              <div class='title d-flex'>
                <span class='flex-grow-1'></span>
                <div class="close d-flex d-xl-none">
                  <button type="button" class="btn-close" data-bs-toggle="collapse" data-bs-target="#sidenavMenu"
                          aria-label="Close"></button>
                </div>
              </div>
              <div class="section">
                <div class="title">
                    <span class="text-menu">Menú</span>
                    <button id="sidenav-toggle" class="btn">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>
                <div class="items">
                    <!-- DEBUG: ROL ACTUAL ES '<?= htmlspecialchars($_SESSION['rol'] ?? 'NO DEFINIDO') ?>' -->
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Externo'): ?>
                        <!-- Menú para Rol Externo -->
                        <a href="/manttbog/frontend/crear_solicitud_operador.php" class="item">
                            <span class="material-symbols-outlined icon">add_comment</span>
                            <div class="text">Crear Solicitud</div>
                        </a>
                        <a href="/manttbog/frontend/mis_solicitudes.php" class="item">
                            <span class="material-symbols-outlined icon">history</span>
                            <div class="text">Mis Solicitudes</div>
                        </a>
                    <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Recepción de Solicitudes'): ?>
                        <!-- Menú para Rol Recepción de Solicitudes -->
                         <a href="/manttbog/frontend/crear_solicitud.php" class="item">
                            <span class="material-symbols-outlined icon">assignment_ind</span>
                            <div class="text">Crear Solicitudes</div>
                        </a>
                        <a href="/manttbog/frontend/asignar_solicitudes.php" class="item">
                            <span class="material-symbols-outlined icon">assignment_ind</span>
                            <div class="text">Asignar Solicitudes</div>
                        </a>
                        <a href="/manttbog/frontend/gestion_almacen/index_materiales.php" class="item"><span class="material-symbols-outlined icon">construction</span><div class="text">Materiales</div></a>
                    <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Coordinador'): ?>
                        <!-- Menú para Rol Coordinador -->
                       
                        <a href="/manttbog/frontend/asignacion_coordinacion.php" class="item">
                            <span class="material-symbols-outlined icon">group</span>
                            <div class="text">Asignar Funcionarios</div>
                        </a>
                        <a href="/manttbog/frontend/consulta_asignados.php" class="item">
                            <span class="material-symbols-outlined icon">construction</span>
                            <div class="text">Reporte funcionarios</div>
                        </a>
                        <a href="/manttbog/frontend/gestion_almacen/index_materiales_coord.php" class="item">
                            <span class="material-symbols-outlined icon">construction</span>
                            <div class="text">Consulta de Materiales</div>
                        </a>
                        <a href="/manttbog/frontend/crear_solicitud.php" class="item">
                            <span class="material-symbols-outlined icon">assignment_ind</span>
                            <div class="text">Crear Solicitudes</div>
                        </a>
                    <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Jefe'): ?>
                        <!-- Menú para Rol Jefe -->
                        <a href="/manttbog/frontend/dashboard.php" class="item">
                            <span class="material-symbols-outlined icon">dashboard</span>
                            <div class="text">Dashboard General</div>
                        </a>
                        <a href="/manttbog/frontend/dashboard_dinamic.php" class="item">
                            <span class="material-symbols-outlined icon">dashboard</span>
                            <div class="text">Dashboard Dinámico</div>
                        </a>
                        <a href="/manttbog/frontend/dashboard_dinamic_area.php" class="item">
                            <span class="material-symbols-outlined icon">dashboard</span>
                            <div class="text">Dashboard por Área</div>
                        </a>
                        <a href="/manttbog/frontend/dashboard-dinamicgestion.php" class="item">
                            <span class="material-symbols-outlined icon">dashboard</span>
                            <div class="text">Dashboard de Gestión</div>
                        </a>
                        <a href="/manttbog/frontend/reportes_generales.php" class="item">
                            <span class="material-symbols-outlined icon">dashboard</span>
                            <div class="text">Reportes</div>
                        </a>
                    <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Almacenista'): ?>
                        <!-- Menú para Rol Almacenista -->
                        <div class="section-title">Gestión Almacén</div>
                        <a href="/manttbog/frontend/gestion_almacen/index_materiales.php" class="item"><span class="material-symbols-outlined icon">construction</span><div class="text">Materiales</div></a>
                        <a href="/manttbog/frontend/gestion_almacen/index_materiales_existencias.php" class="item">
                            <span class="material-symbols-outlined icon">inventory_2</span>
                            <div class="text">Gestión de Existencias</div>
                        </a>
                        <a href="/manttbog/frontend/gestion_almacen/index_tipos.php" class="item"><span class="material-symbols-outlined icon">category</span><div class="text">Tipos</div></a>
                        <a href="/manttbog/frontend/gestion_almacen/index_marcas.php" class="item"><span class="material-symbols-outlined icon">copyright</span><div class="text">Marcas</div></a>
                        <a href="/manttbog/frontend/gestion_almacen/index_unidades.php" class="item"><span class="material-symbols-outlined icon">straighten</span><div class="text">Unidades</div></a>
                        <a href="/manttbog/frontend/gestion_almacen/consulta_asignados_almacen.php" class="item"><span class="material-symbols-outlined icon">straighten</span><div class="text">Asignaciones</div></a>
                        <a href="/manttbog/frontend/gestion_almacen/index_vales.php" class="item"><span class="material-symbols-outlined icon">straighten</span><div class="text">Vales</div></a>

                    <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Prados'): ?>
                        <!-- Menú para Rol Prados -->
                       <div class="section-title">Gestión Zonas Verdes</div>
                        <a href="/manttbog/frontend/green_spaces/index_actividades.php" class="item"><span class="material-symbols-outlined icon">checklist</span><div class="text">Panel de Actividades</div></a>
                        <a href="/manttbog/frontend/green_spaces/calendario_actividades.php" class="item"><span class="material-symbols-outlined icon">calendar_month</span><div class="text">Calendario</div></a>
                        <a href="/manttbog/frontend/green_spaces/mapa3.php" class="item"><span class="material-symbols-outlined icon">map</span><div class="text">Ubicacion fisica</div></a>
                        <a href="/manttbog/frontend/green_spaces/mapa_dinamico.php" class="item"><span class="material-symbols-outlined icon">map</span><div class="text">Estados fisicos</div></a>
                        <a href="/manttbog/frontend/green_spaces/estadisticas_actividades.php" class="item"><span class="material-symbols-outlined icon">monitoring</span><div class="text">Estadísticas</div></a>
                        <a href="/manttbog/frontend/green_spaces/index_programacion.php" class="item"><span class="material-symbols-outlined icon">rule</span><div class="text">Programación Cíclica</div></a>
                        <a href="/manttbog/frontend/green_spaces/index_ciclos.php" class="item"><span class="material-symbols-outlined icon">rule</span><div class="text">Programación Cíclos</div></a>
                        <a href="/manttbog/frontend/green_spaces/listar_prados.php" class="item"><span class="material-symbols-outlined icon">grass</span><div class="text">Áreas Verdes</div></a>
                        <a href="/manttbog/frontend/green_spaces/index_tipos_servicio.php" class="item"><span class="material-symbols-outlined icon">category</span><div class="text">Tipos de Servicio</div></a>
                        <a href="/manttbog/frontend/asignacion_coordinacion.php" class="item"><span class="material-symbols-outlined icon">assignment_ind</span><div class="text">Solicitudes</div></a>
                        
                        <hr>
                    <?php else: ?>
                        <!-- Menú para otros roles (Administrador, Coordinador, etc.) -->
                        <a href="/manttbog/frontend/dashboard.php" class="item">
                            <span class="material-symbols-outlined icon">dashboard</span>
                            <div class="text">Panel</div>
                        </a>
                        <a href="/manttbog/backend/backup/index.php" class="item">
                            <span class="material-symbols-outlined icon">dashboard</span>
                            <div class="text">Generador de backups</div>
                        </a>
                        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador'): ?>
                        <a href="/manttbog/frontend/indicadores.php" class="item">
                            <span class="material-symbols-outlined icon">analytics</span>
                            <div class="text">Indicadores</div>
                        </a>
                        <?php endif; ?>
                        <a href="/manttbog/frontend/index_solicitudes.php" class="item">
                            <span class="material-symbols-outlined icon">request_quote</span>
                            <div class="text">Solicitudes</div>
                        </a>
                        <a href="/manttbog/frontend/index_usuarios.php" class="item">
                            <span class="material-symbols-outlined icon">group</span>
                            <div class="text">Usuarios</div>
                        </a>
                        <a href="/manttbog/frontend/index_grupos.php" class="item">
                            <span class="material-symbols-outlined icon">badge</span>
                            <div class="text">Grupos (Roles)</div>
                        </a>
                        <a href="/manttbog/frontend/seleccionar_dias_habiles.php" class="item">
                            <span class="material-symbols-outlined icon">badge</span>
                            <div class="text">Plataforma(Activa)</div>
                        </a>
                        
                        <hr>
                        <a href="/manttbog/frontend/index_sede.php" class="item"><span class="material-symbols-outlined icon">apartment</span><div class="text">Sedes</div></a>
                        <a href="/manttbog/frontend/index_facultad.php" class="item"><span class="material-symbols-outlined icon">school</span><div class="text">Facultades</div></a>
                        <a href="/manttbog/frontend/index_edificios.php" class="item"><span class="material-symbols-outlined icon">location_city</span><div class="text">Edificios</div></a>
                        <a href="/manttbog/frontend/index_hoja_vida_edificio.php" class="item"><span class="material-symbols-outlined icon">location_city</span><div class="text">Ficha_historica</div></a>
                        <hr>
                        <div class="section-title">Gestión Zonas Verdes</div>
                        <a href="/manttbog/frontend/green_spaces/index_actividades.php" class="item"><span class="material-symbols-outlined icon">checklist</span><div class="text">Panel de Actividades</div></a>
                        <a href="/manttbog/frontend/green_spaces/calendario_actividades.php" class="item"><span class="material-symbols-outlined icon">calendar_month</span><div class="text">Calendario</div></a>
                        <a href="/manttbog/frontend/green_spaces/mapa3.php" class="item"><span class="material-symbols-outlined icon">map</span><div class="text">Ubicacion fisica</div></a>
                        <a href="/manttbog/frontend/green_spaces/mapa_dinamico.php" class="item"><span class="material-symbols-outlined icon">map</span><div class="text">Estados fisicos</div></a>
                        <a href="/manttbog/frontend/green_spaces/estadisticas_actividades.php" class="item"><span class="material-symbols-outlined icon">monitoring</span><div class="text">Estadísticas</div></a>
                        <a href="/manttbog/frontend/green_spaces/index_programacion.php" class="item"><span class="material-symbols-outlined icon">rule</span><div class="text">Programación Cíclica</div></a>
                        <a href="/manttbog/frontend/green_spaces/index_ciclos.php" class="item"><span class="material-symbols-outlined icon">rule</span><div class="text">Programación Cíclos</div></a>
                        <a href="/manttbog/frontend/green_spaces/listar_prados.php" class="item"><span class="material-symbols-outlined icon">grass</span><div class="text">Áreas Verdes</div></a>
                        <a href="/manttbog/frontend/green_spaces/index_tipos_servicio.php" class="item"><span class="material-symbols-outlined icon">category</span><div class="text">Tipos de Servicio</div></a>
                        <a href="/manttbog/frontend/asignacion_coordinacion.php" class="item"><span class="material-symbols-outlined icon">assignment_ind</span><div class="text">Solicitudes</div></a>
                        <hr>
                        <div class="section-title">Gestión Administrativa</div>
                        <a href="/manttbog/frontend/gestion_adtiva/index_gestion_adtiva.php" class="item"><span class="material-symbols-outlined icon">manage_accounts</span><div class="text">Panel Gestión</div></a>
                        <a href="/manttbog/frontend/gestion_adtiva/historial_usuario.php" class="item"><span class="material-symbols-outlined icon">person_search</span><div class="text">Historial por Usuario</div></a>
                        <a href="/manttbog/frontend/gestion_adtiva/historial_area.php" class="item"><span class="material-symbols-outlined icon">domain</span><div class="text">Historial por Área</div></a>
                        <a href="/manttbog/frontend/gestion_adtiva/consolidado_documento.php" class="item"><span class="material-symbols-outlined icon">description</span><div class="text">Consolidado Documentos</div></a>
                        <hr>
                        <div class="section-title">Gestión Almacén</div>
                        <a href="/manttbog/frontend/gestion_almacen/index_materiales.php" class="item"><span class="material-symbols-outlined icon">construction</span><div class="text">Materiales</div></a>
                        <?php if (isset($_SESSION['rol']) && in_array($_SESSION['rol'], ['Coordinador', 'Administrador'])): ?>
                        <a href="/manttbog/frontend/gestion_almacen/index_materiales_existencias.php" class="item">
                            <span class="material-symbols-outlined icon">inventory_2</span>
                            <div class="text">Gestión de Existencias</div>
                        </a>
                        <?php endif; ?>
                        <a href="/manttbog/frontend/gestion_almacen/index_tipos.php" class="item"><span class="material-symbols-outlined icon">category</span><div class="text">Tipos</div></a>
                        <a href="/manttbog/frontend/gestion_almacen/index_marcas.php" class="item"><span class="material-symbols-outlined icon">copyright</span><div class="text">Marcas</div></a>
                        <a href="/manttbog/frontend/gestion_almacen/index_unidades.php" class="item"><span class="material-symbols-outlined icon">straighten</span><div class="text">Unidades</div></a>
                    <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </nav>
      </div>

      <!-- CONTENT -->
      <div id="content-container" class="col d-flex flex-column gap-4 flex-grow-1">
        <nav aria-label="breadcrumb" class="bg-neutral-100 rounded-5 p-3">
          <ol class="breadcrumb m-0">
            <li class="breadcrumb-item"><a href="dashboard.php">Inicio</a></li>
            <?= $breadcrumb ?>
          </ol>
        </nav>
        <div class="d-flex flex-column gap-4 flex-grow-1 bg-neutral-100 rounded-5 p-4">
          <?= $content ?>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-opacity-100">
    <p class="copyright">© Copyright <?= date('Y') ?> - Algunos Derechos Reservados</p>
    <div class="info-help">
      <p class="dependency">Desarrollado por la Oficina de TI</p>
      <div class="vr"></div>
      <a class="help-link" href="https://gestionservicios.unal.edu.co/asmscustomer/index.html#/" target="_blank">
        <span class="material-symbols-outlined icon">contact_support</span>
        <span class="text-decoration-underline">¿Necesitas ayuda?</span>
      </a>
    </div>
    <div class="more-info">
      <p>Versión <?= date('Y-m-d') ?></p>
      <div class="vr"></div>
      <p><a class="link-neutral-100" href="https://unal.edu.co/proteccion-de-datos-personales" target="_blank">Tratamiento de Datos Personales</a></p>
    </div>
  </footer>



</body>
</html>