<?php
require 'check_session.php';
require 'includes/config.php';

$encuesta_id = $_GET['id'] ?? null;
$es_usuario = $_GET['usuario'] ?? false;
$usuario_id = $_SESSION['usuario_id'];

if (!$encuesta_id) {
    die("Encuesta no especificada");
}

// Obtener información de la encuesta
$sql_enc = "SELECT e.*, u.nombre as creada_por FROM encuestas e 
            JOIN usuarios u ON e.creada_por = u.id 
            WHERE e.id = ?";
$stmt_enc = $conn->prepare($sql_enc);
$stmt_enc->bind_param("i", $encuesta_id);
$stmt_enc->execute();
$encuesta = $stmt_enc->get_result()->fetch_assoc();
$stmt_enc->close();

if (!$encuesta) {
    die("Encuesta no encontrada");
}

// Obtener respuesta del usuario
$sql_resp = "SELECT * FROM respuestas WHERE encuesta_id = ? AND usuario_id = ? ORDER BY fecha_respuesta DESC LIMIT 1";
$stmt_resp = $conn->prepare($sql_resp);
$stmt_resp->bind_param("ii", $encuesta_id, $usuario_id);
$stmt_resp->execute();
$respuesta = $stmt_resp->get_result()->fetch_assoc();
$stmt_resp->close();

if (!$respuesta && $es_usuario) {
    echo "<div class='alert alert-warning'>No has completado esta encuesta</div>";
    exit;
}

?>

<div class="table-responsive">
    <table class="table table-sm">
        <tbody>
            <tr>
                <th>Encuesta:</th>
                <td><?= htmlspecialchars($encuesta['titulo']) ?></td>
            </tr>
            <tr>
                <th>Descripción:</th>
                <td><?= htmlspecialchars($encuesta['descripcion']) ?></td>
            </tr>
            <tr>
                <th>Creada por:</th>
                <td><?= htmlspecialchars($encuesta['creada_por']) ?></td>
            </tr>
            <?php if ($respuesta): ?>
                <tr>
                    <th>Calificación:</th>
                    <td>
                        <span class="badge bg-success"><?= number_format($respuesta['calificacion'], 2) ?> / 5.00</span>
                    </td>
                </tr>
                <tr>
                    <th>Fecha de Respuesta:</th>
                    <td><?= date('d/m/Y H:i:s', strtotime($respuesta['fecha_respuesta'])) ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
// Obtener preguntas y respuestas del usuario
$sql_preg = "SELECT p.id, p.pregunta, p.tipo, p.orden, dr.respuesta_texto, dr.opcion_id, o.opcion
            FROM preguntas p
            LEFT JOIN detalle_respuestas dr ON p.id = dr.pregunta_id AND dr.respuesta_id = ?
            LEFT JOIN opciones_respuesta o ON dr.opcion_id = o.id
            WHERE p.encuesta_id = ?
            ORDER BY p.orden ASC";

$stmt_preg = $conn->prepare($sql_preg);
if ($respuesta) {
    $stmt_preg->bind_param("ii", $respuesta['id'], $encuesta_id);
} else {
    $stmt_preg->bind_param("ii", $encuesta_id, $encuesta_id);
}
$stmt_preg->execute();
$result_preg = $stmt_preg->get_result();

if ($result_preg->num_rows > 0):
?>
    <hr>
    <h6 class="mb-3">Preguntas y Respuestas:</h6>
    
    <?php
    $contador = 1;
    while ($pregunta = $result_preg->fetch_assoc()):
    ?>
        <div class="mb-4 pb-3 border-bottom">
            <p><strong><?= $contador ?>. <?= htmlspecialchars($pregunta['pregunta']) ?></strong></p>
            
            <?php if ($pregunta['tipo'] === 'texto'): ?>
                <div class="bg-light p-3 rounded">
                    <p class="mb-0">
                        <?php 
                        if ($pregunta['respuesta_texto']) {
                            echo htmlspecialchars($pregunta['respuesta_texto']);
                        } else {
                            echo '<em class="text-muted">Sin respuesta</em>';
                        }
                        ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="bg-light p-3 rounded">
                    <p class="mb-0">
                        <?php 
                        if ($pregunta['opcion']) {
                            echo '<i class="fas fa-check text-success"></i> ' . htmlspecialchars($pregunta['opcion']);
                        } else {
                            echo '<em class="text-muted">Sin respuesta</em>';
                        }
                        ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
        <?php $contador++; ?>
    <?php endwhile; ?>
<?php endif; ?>
