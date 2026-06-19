<?php
require 'check_session.php';
require 'includes/config.php';

$encuesta_id = $_GET['id'] ?? null;
$nuevo = $_GET['nuevo'] ?? 0;

if (!$encuesta_id) {
    header('Location: encuestas.php');
    exit;
}

// Verificar que la encuesta pertenece al usuario actual
$sql = "SELECT * FROM encuestas WHERE id = ? AND creada_por = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $encuesta_id, $_SESSION['usuario_id']);
$stmt->execute();
$result = $stmt->get_result();
$encuesta = $result->fetch_assoc();
$stmt->close();

if (!$encuesta) {
    header('Location: encuestas.php');
    exit;
}

$mensaje = '';

// Procesar actualización de la encuesta
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'actualizar') {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $estado = $_POST['estado'] ?? 'activa';
    
    $sql = "UPDATE encuestas SET titulo = ?, descripcion = ?, estado = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $titulo, $descripcion, $estado, $encuesta_id);
    
    if ($stmt->execute()) {
        $mensaje = "Encuesta actualizada correctamente.";
        $encuesta['titulo'] = $titulo;
        $encuesta['descripcion'] = $descripcion;
        $encuesta['estado'] = $estado;
    } else {
        $mensaje = "Error al actualizar la encuesta.";
    }
    $stmt->close();
}

$conn->close();

$title = 'Editar Encuesta - Sistema UNAL';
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
                    <li class="breadcrumb-item active" aria-current="page">Editar</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0"><?= htmlspecialchars($encuesta['titulo']) ?></h2>
                <a href="encuestas.php" class="btn btn-secondary">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Volver
                </a>
            </div>

            <?php if ($mensaje): ?>
                <div class="alert alert-<?= strpos($mensaje, 'Error') ? 'danger' : 'success' ?>" role="alert">
                    <?= htmlspecialchars($mensaje) ?>
                </div>
            <?php endif; ?>

            <?php if ($nuevo): ?>
                <div class="alert alert-info" role="alert">
                    Encuesta creada correctamente. Ahora puedes agregar preguntas.
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Información de la Encuesta -->
                <div class="col-lg-8">
                    <div class="bg-neutral-100 rounded-5 p-4">
                        <h4 class="mb-3">Información de la Encuesta</h4>
                        <form method="post" class="row g-3">
                            <input type="hidden" name="action" value="actualizar">
                            
                            <div class="col-12">
                                <label for="titulo" class="form-label required">Título</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" value="<?= htmlspecialchars($encuesta['titulo']) ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($encuesta['descripcion'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" name="estado">
                                    <option value="activa" <?= $encuesta['estado'] === 'activa' ? 'selected' : '' ?>>Activa</option>
                                    <option value="inactiva" <?= $encuesta['estado'] === 'inactiva' ? 'selected' : '' ?>>Inactiva</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <span class="material-symbols-outlined">save</span>
                                    Guardar Cambios
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Preguntas -->
                    <div class="bg-neutral-100 rounded-5 p-4 mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="m-0">Preguntas</h4>
                            <a href="preguntas_crear.php?encuesta_id=<?= $encuesta_id ?>" class="btn btn-sm btn-primary">
                                <span class="material-symbols-outlined">add</span>
                                Agregar Pregunta
                            </a>
                        </div>

                        <?php
                        require 'includes/config.php';
                        $sql = "SELECT * FROM preguntas WHERE encuesta_id = ? ORDER BY orden";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $encuesta_id);
                        $stmt->execute();
                        $preguntas = $stmt->get_result();
                        ?>

                        <?php if ($preguntas->num_rows > 0): ?>
                            <div class="list-group">
                                <?php while ($pregunta = $preguntas->fetch_assoc()): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="mb-1"><strong><?= htmlspecialchars($pregunta['pregunta']) ?></strong></p>
                                            <small class="text-muted">Tipo: <?= ucfirst(str_replace('_', ' ', $pregunta['tipo'])) ?></small>
                                        </div>
                                        <div>
                                            <a href="preguntas_editar.php?id=<?= $pregunta['id'] ?>" class="btn btn-sm btn-warning me-2">
                                                <span class="material-symbols-outlined">edit</span>
                                            </a>
                                            <a href="preguntas_eliminar.php?id=<?= $pregunta['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                                <span class="material-symbols-outlined">delete</span>
                                            </a>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                No hay preguntas aún. <a href="preguntas_crear.php?encuesta_id=<?= $encuesta_id ?>">Agrega una</a>
                            </div>
                        <?php endif; ?>

                        <?php $stmt->close(); $conn->close(); ?>
                    </div>
                </div>

                <!-- Información Adicional -->
                <div class="col-lg-4">
                    <div class="bg-neutral-100 rounded-5 p-4">
                        <h5 class="mb-3">Información</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <strong>Creada por:</strong><br>
                                <?= htmlspecialchars($encuesta['creada_por']) ?>
                            </li>
                            <li class="mb-2">
                                <strong>Fecha de creación:</strong><br>
                                <?= date('d/m/Y H:i', strtotime($encuesta['fecha_creacion'])) ?>
                            </li>
                            <li>
                                <strong>Estado:</strong><br>
                                <span class="badge bg-<?= $encuesta['estado'] === 'activa' ? 'success' : 'secondary' ?>">
                                    <?= ucfirst($encuesta['estado']) ?>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<?php
include 'includes/footer.php';
?>
