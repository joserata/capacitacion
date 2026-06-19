<?php
require 'check_session.php';
require 'includes/config.php';

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    
    if (empty($titulo)) {
        $mensaje = "El título es requerido.";
    } else {
        $sql = "INSERT INTO encuestas (titulo, descripcion, creada_por, estado) VALUES (?, ?, ?, 'activa')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $titulo, $descripcion, $_SESSION['usuario_id']);
        
        if ($stmt->execute()) {
            $encuesta_id = $stmt->insert_id;
            $stmt->close();
            $conn->close();
            header("Location: encuestas_editar.php?id=$encuesta_id&nuevo=1");
            exit;
        } else {
            $mensaje = "Error al crear la encuesta.";
        }
        $stmt->close();
    }
}
$conn->close();

$title = 'Crear Encuesta - Sistema UNAL';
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

                    <a class="user-section-menu-item" href="encuestas.php">
                        <div class="user-section-menu-item-content">
                            <span class="material-symbols-outlined icon">list</span>
                            Mis Encuestas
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
    </nav>

    <div class="row d-flex flex-grow-1 row m-0 p-4 p-xl-8 g-4">
        <div class="col d-flex flex-column gap-4 flex-grow-1">
            <nav aria-label="breadcrumb" class="bg-neutral-100 rounded-5 p-3">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="dashboard.php">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="encuestas.php">Encuestas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Crear</li>
                </ol>
            </nav>

            <h2>Crear Nueva Encuesta</h2>

            <div class="bg-neutral-100 rounded-5 p-4">
                <?php if ($mensaje): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($mensaje) ?>
                    </div>
                <?php endif; ?>

                <form method="post" class="row g-3">
                    <div class="col-12">
                        <label for="titulo" class="form-label required">Título de la Encuesta</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Ej. Satisfacción del Cliente" required>
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="Describe el propósito de la encuesta..."></textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <span class="material-symbols-outlined">add</span>
                            Crear Encuesta
                        </button>
                        <a href="encuestas.php" class="btn btn-secondary">
                            <span class="material-symbols-outlined">close</span>
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</main>

<?php
include 'includes/footer.php';
?>
