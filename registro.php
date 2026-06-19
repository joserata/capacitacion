<?php
include 'db.php';

$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($password)) {
        $mensaje = "Todos los campos son requeridos.";
    } elseif (strlen($password) < 6) {
        $mensaje = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        // Verificar si el usuario ya existe
        $check = $conn->prepare("SELECT id FROM usuarios WHERE nombre = ? OR email = ?");
        $check->bind_param("ss", $nombre, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $mensaje = "El nombre de usuario o email ya existen.";
        } else {
            // Insertar nuevo usuario
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, password, email) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nombre, $password_hash, $email);
            if ($stmt->execute()) {
                $mensaje = "Registro exitoso. <a href='login.php'>Iniciar sesión</a>";
            } else {
                $mensaje = "Error en el registro.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
$conn->close();

$title = 'Registro - Sistema UNAL';
include 'includes/header2control
.php';
?>

<main class="body">
    <div class="vstack justify-content-center align-items-center py-7 px-4 flex-grow-1 flex-lg-row bg-fixed-neutral rounded-end-top-unal">

        <form class="bg-neutral-99 rounded-4 w-xl-40" method="post">
            <div class="vstack justify-content-center align-self-stretch gap-8 px-lg-20 px-8 pt-14 pb-14">
                <h3 class="text-center text-neutral-30">
                    Regístrate en
                    <br />
                    Sistema UNAL
                </h3>

                <?php if ($mensaje): ?>
                    <div class="alert alert-info" role="alert">
                        <?= $mensaje ?>
                    </div>
                <?php endif; ?>

                <div class="vstack gap-3">
                    <div class="row row-cols-1 g-3">
                        <div>
                            <label for="nombre" class="form-label required">Nombre completo</label>
                            <div class="input-group">
                                <span class="input-group-text start material-symbols-outlined" translate="no">person</span>
                                <input id="nombre" type="text" class="form-control" name="nombre" placeholder="Ej. Juan Felipe Ortiz Pérez" required />
                            </div>
                            <div class="form-text">Ingresa tu nombre completo</div>
                        </div>

                        <div>
                            <label for="email" class="form-label required">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text start material-symbols-outlined" translate="no">mail</span>
                                <input id="email" type="email" class="form-control" name="email" placeholder="Ej. juan@example.com" required />
                            </div>
                            <div class="form-text">Usarás este email para iniciar sesión</div>
                        </div>

                        <div>
                            <label for="password" class="form-label required">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text start material-symbols-outlined" translate="no">lock</span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required />
                                <button class="input-group-text end material-symbols-outlined" translate="no" type="button" 
                                    onclick="const input = this.parentElement.querySelector('input');input.type = input.type==='password' ? 'text' : 'password';">visibility_off</button>
                            </div>
                            <div class="form-text">Mínimo 6 caracteres</div>
                        </div>
                    </div>

                    <hr class="hr bg-neutral-80" />

                    <div class="form-check">
                        <input id="data-privacy" class="form-check-input sm" type="checkbox" required />
                        <label for="data-privacy" class="form-check-label text-justify">
                            De acuerdo a la Ley 1581 de 2012 de Protección de Datos Personales, he leído, entendido
                            y acepto, los términos descritos en la
                            <a class="link link-primary" href="https://unal.edu.co/proteccion-de-datos-personales" target="_blank">Política de Tratamiento de Datos Personales</a>.
                        </label>
                    </div>
                </div>

                <div class="vstack gap-3">
                    <button type="submit" class="btn btn-primary w-100">Registrar</button>
                    <p class="text-center text-neutral-50">¿Ya tienes cuenta? <a href="login.php" class="link link-primary">Inicia sesión aquí</a></p>
                </div>
            </div>
        </form>

    </div>
</main>

<?php
include 'includes/footer.php';
?>