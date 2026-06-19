<?php
session_start();

// Redirigir si ya está logueado
// if (isset($_SESSION['usuario_id'])) {
//     header('Location: dashboard.php');
// //     exit;
// }

require 'includes/config.php';

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';

  // Consulta para la tabla usuarios
  $sql = "SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ?";
  
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $res = $stmt->get_result();
  $user = $res->fetch_assoc();

  if ($user && password_verify($password, $user['password'])) { 
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['usuario_nombre'] = $user['nombre'];
    $_SESSION['usuario_correo'] = $user['email'];
    $_SESSION['rol'] = $user['rol'];

    // Redirección basada en rol
    switch ($user['rol']) {
        case 'admin':
            header('Location: admon_encuestas.php');
            break;
        case 'usuario':
        default:
            header('Location: admon_encuestas.php');
            break;
    }
    exit;
  } else {
    $mensaje = 'Credenciales incorrectas.';
  }
}
?>

<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
  <meta charset="utf-8">
  <title>Login - Sistema UNAL</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="https://gestionapp.medellin.unal.edu.co/cdn/assets/favicon.ico">
  <link rel="stylesheet" href="https://gestionapp.medellin.unal.edu.co/cdn/kitUnal/12112024/css/kitUnal.min.css">
  <link rel="stylesheet" href="https://gestionapp.medellin.unal.edu.co/cdn/kitUnal/12112024/css/themes/main.min.css">
  <script src="https://gestionapp.medellin.unal.edu.co/cdn/kitUnal/12112024/js/kitUnal.bundle.min.js"></script>
</head>

<body class="body">

  <header class="m-0">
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
        <p id="name-aplication">Sistema UNAL</p>
      </div>
    </div>
  </header>

  <main class="body">
    <div class="bg-primary-90 rounded-end-top-unal d-flex flex-column flex-grow-1">
      <div class="container d-flex flex-column flex-grow-1">
        <div class="d-flex column-gap-15 row-gap-4 flex-column justify-content-center align-items-center py-7 px-4 flex-grow-1 flex-lg-row">

          <div class="d-flex flex-column row-gap-4 row-gap-lg-8 col-lg px-lg-10 text-center text-lg-start" id="information">
            <p class="fw-bold lh-1 text-primary-10 display-5">¡Te damos la bienvenida a <br class="d-none d-xl-block"> Sistema UNAL!</p>
            <h4 class="text-wrap text-justify fw-light text-primary-10">
              Por favor ingresa con tu usuario y contraseña registrados para continuar con el uso del sistema.
            </h4>
          </div>

          <form class="col-lg login rounded-4 bg-white p-4 shadow" method="post">
            <div class="d-flex flex-column justify-content-center align-self-stretch">
              <p id="header-login" class="text-center mb-4 text-primary-10 fs-4 fw-semibold">Ingreso al sistema</p>

              <?php if ($mensaje): ?>
                <div class="alert alert-danger"><?= $mensaje ?></div>
              <?php endif; ?>

              <div class="d-flex flex-column gap-3 mb-4">
                <div>
                  <label class="form-label required">Email</label>
                  <div class="input-group">
                    <span class="input-group-text start material-symbols-outlined">person</span>
                    <input type="email" class="form-control" placeholder="Ej. juan@example.com" name="email" required>
                  </div>
                </div>

                <div>
                  <label class="form-label required">Contraseña</label>
                  <div class="input-group">
                    <span class="input-group-text start material-symbols-outlined">lock</span>
                    <input type="password" class="form-control" placeholder="••••••" name="password" required>
                    <span class="input-group-text end material-symbols-outlined" style="cursor:pointer;">visibility_off</span>
                  </div>
                </div>
              </div>

              <hr class="mb-4">

              <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="datos" checked required>
                <label class="form-check-label">
                  Acepto la <a href="https://unal.edu.co/proteccion-de-datos-personales" target="_blank" class="text-primary fw-bold">Política de Tratamiento de Datos</a>.
                </label>
              </div>

              <button class="btn btn-primary w-100">Ingresar</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </main>

  <footer>
    <p class="copyright">© Copyright <?= date('Y') ?> - UNAL</p>
    <div class="info-help">
      <p class="dependency">Soporte - Dirección de Tecnologías de Información</p>
      <div class="vr"></div>
      <a class="help-link" href="https://gestionservicios.unal.edu.co/asmscustomer/index.html#/" target="_blank">
        <span class="material-symbols-outlined icon">contact_support</span>
        <span class="text-decoration-underline">¿Necesitas ayuda?</span>
      </a>
    </div>
    <div class="more-info">
      <p>Versión <?= date('dmY') ?></p>
      <div class="vr"></div>
      <p><a class="link-neutral-100" href="https://unal.edu.co/proteccion-de-datos-personales" target="_blank">Tratamiento de Datos Personales</a></p>
    </div>
  </footer>

</body>
</html>