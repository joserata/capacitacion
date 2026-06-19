<?php
require 'check_session.php';
require 'includes/config.php';

$encuesta_id = $_GET['id'] ?? null;

if (!$encuesta_id) {
    header('Location: encuestas.php');
    exit;
}

// Obtener encuesta
$sql = "SELECT e.*, u.nombre as creada_por_nombre, COUNT(DISTINCT p.id) as total_preguntas
        FROM encuestas e
        LEFT JOIN usuarios u ON e.creada_por = u.id
        LEFT JOIN preguntas p ON e.id = p.encuesta_id
        WHERE e.id = ? AND e.creada_por = ?
        GROUP BY e.id";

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

$title = 'Ver Encuesta - Sistema UNAL';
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
                    <li class="breadcrumb-item active" aria-current="page">Ver</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0"><?= htmlspecialchars($encuesta['titulo']) ?></h2>
                <div class="d-flex gap-2">
                    <a href="encuestas_editar.php?id=<?= $encuesta['id'] ?>" class="btn btn-warning">
                        <span class="material-symbols-outlined">edit</span>
                        Editar
                    </a>
                    <a href="encuestas.php" class="btn btn-secondary">
                        <span class="material-symbols-outlined">arrow_back</span>
                        Volver
                    </a>
                </div>
            </div>

            <div class="bg-neutral-100 rounded-5 p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Descripción</h5>
                        <p><?= nl2br(htmlspecialchars($encuesta['descripcion'] ?? 'Sin descripción')) ?></p>
                    </div>
                    <div class="col-md-6">
                        <h5>Información</h5>
                        <ul class="list-unstyled">
                            <li><strong>Estado:</strong> <span class="badge bg-<?= $encuesta['estado'] === 'activa' ? 'success' : 'secondary' ?>"><?= ucfirst($encuesta['estado']) ?></span></li>
                            <li><strong>Preguntas:</strong> <?= $encuesta['total_preguntas'] ?></li>
                            <li><strong>Fecha de creación:</strong> <?= date('d/m/Y H:i', strtotime($encuesta['fecha_creacion'])) ?></li>
                        </ul>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="mb-3">Preguntas</h5>
                <?php
                $sql = "SELECT p.*, COUNT(DISTINCT o.id) as total_opciones
                        FROM preguntas p
                        LEFT JOIN opciones_respuesta o ON p.id = o.pregunta_id
                        WHERE p.encuesta_id = ?
                        GROUP BY p.id
                        ORDER BY p.orden";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $encuesta_id);
                $stmt->execute();
                $preguntas = $stmt->get_result();
                ?>

                <?php if ($preguntas->num_rows > 0): ?>
                    <div class="list-group">
                        <?php while ($pregunta = $preguntas->fetch_assoc()): ?>
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between mb-2">
                                    <h6 class="mb-0"><?= htmlspecialchars($pregunta['pregunta']) ?></h6>
                                    <small class="badge bg-info"><?= ucfirst(str_replace('_', ' ', $pregunta['tipo'])) ?></small>
                                </div>

                                <?php
                                $sql_opciones = "SELECT * FROM opciones_respuesta WHERE pregunta_id = ?";
                                $stmt_opciones = $conn->prepare($sql_opciones);
                                $stmt_opciones->bind_param("i", $pregunta['id']);
                                $stmt_opciones->execute();
                                $opciones = $stmt_opciones->get_result();
                                ?>

                                <?php if ($opciones->num_rows > 0 && $pregunta['tipo'] !== 'texto'): ?>
                                    <div class="ms-3">
                                        <small>Opciones:</small>
                                        <ul class="list-unstyled ms-2">
                                            <?php while ($opcion = $opciones->fetch_assoc()): ?>
                                                <li>• <?= htmlspecialchars($opcion['opcion']) ?></li>
                                            <?php endwhile; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php $stmt_opciones->close(); ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        No hay preguntas en esta encuesta.
                    </div>
                <?php endif; ?>

                <?php $stmt->close(); $conn->close(); ?>
            </div>
        </div>
    </div>

</main>

<?php
include 'includes/footer.php';
?>
