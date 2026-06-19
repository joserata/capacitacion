<?php
require 'check_session.php';
require 'includes/config.php';

$encuesta_id = $_GET['encuesta_id'] ?? null;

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pregunta = $_POST['pregunta'] ?? '';
    $tipo = $_POST['tipo'] ?? 'opcion_unica';
    $opciones = $_POST['opciones'] ?? '';
    
    if (empty($pregunta)) {
        $mensaje = "La pregunta es requerida.";
    } else {
        // Obtener el siguiente orden
        $sql_orden = "SELECT MAX(orden) as max_orden FROM preguntas WHERE encuesta_id = ?";
        $stmt_orden = $conn->prepare($sql_orden);
        $stmt_orden->bind_param("i", $encuesta_id);
        $stmt_orden->execute();
        $result_orden = $stmt_orden->get_result();
        $row = $result_orden->fetch_assoc();
        $orden = ($row['max_orden'] ?? 0) + 1;
        $stmt_orden->close();
        
        // Crear pregunta
        $sql = "INSERT INTO preguntas (encuesta_id, pregunta, tipo, orden) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issi", $encuesta_id, $pregunta, $tipo, $orden);
        
        if ($stmt->execute()) {
            $pregunta_id = $stmt->insert_id;
            $stmt->close();
            
            // Agregar opciones si no es tipo texto
            if ($tipo !== 'texto' && !empty($opciones)) {
                $opciones_array = array_filter(array_map('trim', explode("\n", $opciones)));
                foreach ($opciones_array as $opcion) {
                    $sql_opcion = "INSERT INTO opciones_respuesta (pregunta_id, opcion) VALUES (?, ?)";
                    $stmt_opcion = $conn->prepare($sql_opcion);
                    $stmt_opcion->bind_param("is", $pregunta_id, $opcion);
                    $stmt_opcion->execute();
                    $stmt_opcion->close();
                }
            }
            
            $conn->close();
            header("Location: encuestas_editar.php?id=$encuesta_id");
            exit;
        } else {
            $mensaje = "Error al crear la pregunta.";
        }
        $stmt->close();
    }
}

$conn->close();

$title = 'Crear Pregunta - Sistema UNAL';
include 'includes/header.php';
?>

<main class="body">
    <div class="row d-flex flex-grow-1 row m-0 p-4 p-xl-8 g-4">
        <div class="col-lg-8 mx-auto d-flex flex-column gap-4 flex-grow-1">
            <nav aria-label="breadcrumb" class="bg-neutral-100 rounded-5 p-3">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="dashboard.php">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="encuestas.php">Encuestas</a></li>
                    <li class="breadcrumb-item"><a href="encuestas_editar.php?id=<?= $encuesta_id ?>">Editar</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Crear Pregunta</li>
                </ol>
            </nav>

            <h2>Crear Nueva Pregunta</h2>

            <div class="bg-neutral-100 rounded-5 p-4">
                <?php if ($mensaje): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($mensaje) ?>
                    </div>
                <?php endif; ?>

                <form method="post" id="formPregunta" class="row g-3">
                    <div class="col-12">
                        <label for="pregunta" class="form-label required">Pregunta</label>
                        <textarea class="form-control" id="pregunta" name="pregunta" rows="3" placeholder="Escribe la pregunta..." required></textarea>
                    </div>

                    <div class="col-12">
                        <label for="tipo" class="form-label required">Tipo de Pregunta</label>
                        <select class="form-select" id="tipo" name="tipo" onchange="toggleOpciones()">
                            <option value="opcion_unica">Opción Única</option>
                            <option value="opcion_multiple">Opción Múltiple</option>
                            <option value="texto">Texto Libre</option>
                        </select>
                    </div>

                    <div class="col-12" id="div_opciones" style="display: none;">
                        <label for="opciones" class="form-label required">Opciones</label>
                        <small class="d-block text-muted mb-2">Una opción por línea</small>
                        <textarea class="form-control" id="opciones" name="opciones" rows="4" placeholder="Opción 1&#10;Opción 2&#10;Opción 3"></textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <span class="material-symbols-outlined">add</span>
                            Agregar Pregunta
                        </button>
                        <a href="encuestas_editar.php?id=<?= $encuesta_id ?>" class="btn btn-secondary">
                            <span class="material-symbols-outlined">close</span>
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleOpciones() {
            const tipo = document.getElementById('tipo').value;
            const divOpciones = document.getElementById('div_opciones');
            const inputOpciones = document.getElementById('opciones');
            
            if (tipo === 'texto') {
                divOpciones.style.display = 'none';
                inputOpciones.removeAttribute('required');
            } else {
                divOpciones.style.display = 'block';
                inputOpciones.setAttribute('required', 'required');
            }
        }
        
        // Ejecutar al cargar
        toggleOpciones();
    </script>
</main>

<?php
include 'includes/footer.php';
?>
