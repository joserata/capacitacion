<?php
require 'check_session.php';
require 'includes/config.php';

$encuesta_id = $_GET['id'] ?? null;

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

// Procesar eliminación
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Eliminar respuestas y detalles
    $sql = "DELETE FROM detalle_respuestas 
            WHERE respuesta_id IN (SELECT id FROM respuestas WHERE encuesta_id = ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $encuesta_id);
    $stmt->execute();
    $stmt->close();

    $sql = "DELETE FROM respuestas WHERE encuesta_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $encuesta_id);
    $stmt->execute();
    $stmt->close();

    // Eliminar opciones y preguntas
    $sql = "DELETE FROM opciones_respuesta 
            WHERE pregunta_id IN (SELECT id FROM preguntas WHERE encuesta_id = ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $encuesta_id);
    $stmt->execute();
    $stmt->close();

    $sql = "DELETE FROM preguntas WHERE encuesta_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $encuesta_id);
    $stmt->execute();
    $stmt->close();

    // Eliminar encuesta
    $sql = "DELETE FROM encuestas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $encuesta_id);
    $stmt->execute();
    $stmt->close();

    $conn->close();
    header('Location: encuestas.php?eliminada=1');
    exit;
}

$conn->close();

$title = 'Eliminar Encuesta - Sistema UNAL';
include 'includes/header.php';
?>

<main class="body">
    <div class="row d-flex flex-grow-1 row m-0 p-4 p-xl-8 g-4">
        <div class="col-lg-6 mx-auto d-flex flex-column gap-4 flex-grow-1">
            <nav aria-label="breadcrumb" class="bg-neutral-100 rounded-5 p-3">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="dashboard.php">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="encuestas.php">Encuestas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Eliminar</li>
                </ol>
            </nav>

            <div class="bg-neutral-100 rounded-5 p-4">
                <h3 class="text-danger mb-3">Eliminar Encuesta</h3>
                <p class="mb-3">
                    ¿Estás seguro de que deseas eliminar la encuesta "<strong><?= htmlspecialchars($encuesta['titulo']) ?></strong>"?
                </p>
                <p class="text-muted mb-4">
                    Esta acción eliminará la encuesta, todas sus preguntas, opciones y respuestas. <strong>No se puede deshacer.</strong>
                </p>

                <form method="post" class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">
                        <span class="material-symbols-outlined">delete</span>
                        Sí, eliminar
                    </button>
                    <a href="encuestas.php" class="btn btn-secondary">
                        <span class="material-symbols-outlined">close</span>
                        Cancelar
                    </a>
                </form>
            </div>
        </div>
    </div>
</main>

<?php
include 'includes/footer.php';
?>
