<?php
require 'check_session.php';
require 'includes/config.php';

$title = 'Informe de Capacitación - Sistema UNAL';
include 'includes/header.php';

// Obtener todas las encuestas disponibles
$sql_encuestas = "SELECT id, titulo FROM encuestas WHERE creada_por = ? ORDER BY fecha_creacion DESC";
$stmt_encuestas = $conn->prepare($sql_encuestas);
$stmt_encuestas->bind_param("i", $_SESSION['usuario_id']);
$stmt_encuestas->execute();
$result_encuestas = $stmt_encuestas->get_result();

// Encuesta seleccionada por defecto
$encuesta_id = $_GET['encuesta_id'] ?? null;
if ($encuesta_id === null && $result_encuestas->num_rows > 0) {
    $first = $result_encuestas->fetch_assoc();
    $encuesta_id = $first['id'];
    $result_encuestas->data_seek(0); // Reiniciar para mostrar en el select
}

?>

<main class="body">

    <div class="row d-flex flex-grow-1 row m-0 p-4 p-xl-8 g-4">
        <div class="col d-flex flex-column gap-4 flex-grow-1">
            <nav aria-label="breadcrumb" class="bg-neutral-100 rounded-5 p-3">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="dashboard.php">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Informe de Capacitación</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0">Informe de Capacitación</h2>
                <div class="d-flex gap-2">
                    <button onclick="imprimirTabla()" class="btn btn-success">
                        <span class="material-symbols-outlined">print</span>
                        Imprimir
                    </button>
                    <button onclick="exportarExcel()" class="btn btn-info">
                        <span class="material-symbols-outlined">download</span>
                        Descargar Excel
                    </button>
                </div>
            </div>

            <?php if ($result_encuestas->num_rows > 0): ?>
                <div class="bg-neutral-100 rounded-5 p-4 mb-4">
                    <form method="get" class="row g-3 align-items-end">
                        <div class="col-md-8">
                            <label for="encuesta_id" class="form-label">Seleccionar Encuesta</label>
                            <select class="form-select" id="encuesta_id" name="encuesta_id" onchange="this.form.submit()">
                                <option value="">-- Selecciona una encuesta --</option>
                                <?php
                                $result_encuestas->data_seek(0);
                                while ($encuesta = $result_encuestas->fetch_assoc()):
                                ?>
                                    <option value="<?= $encuesta['id'] ?>" <?= ($encuesta_id == $encuesta['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($encuesta['titulo']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </form>
                </div>

                <?php if ($encuesta_id): ?>
                    <?php
                    // Obtener información de la encuesta
                    $sql_info = "SELECT titulo, descripcion FROM encuestas WHERE id = ? AND creada_por = ?";
                    $stmt_info = $conn->prepare($sql_info);
                    $stmt_info->bind_param("ii", $encuesta_id, $_SESSION['usuario_id']);
                    $stmt_info->execute();
                    $encuesta_info = $stmt_info->get_result()->fetch_assoc();
                    $stmt_info->close();

                    if ($encuesta_info):
                    ?>
                        <div class="bg-neutral-100 rounded-5 p-4 mb-4">
                            <h4><?= htmlspecialchars($encuesta_info['titulo']) ?></h4>
                            <p class="text-muted mb-0"><?= htmlspecialchars($encuesta_info['descripcion']) ?></p>
                        </div>

                        <?php
                        // Obtener participantes y sus calificaciones
                        $sql_participantes = "SELECT DISTINCT 
                            u.id,
                            u.nombre,
                            u.email,
                            r.calificacion,
                            r.fecha_respuesta,
                            COUNT(DISTINCT dr.id) as preguntas_respondidas
                        FROM respuestas r
                        JOIN usuarios u ON r.usuario_id = u.id
                        LEFT JOIN detalle_respuestas dr ON r.id = dr.respuesta_id
                        WHERE r.encuesta_id = ?
                        GROUP BY r.id, u.id, u.nombre, u.email, r.calificacion, r.fecha_respuesta
                        ORDER BY u.nombre ASC";
                        
                        $stmt_part = $conn->prepare($sql_participantes);
                        $stmt_part->bind_param("i", $encuesta_id);
                        $stmt_part->execute();
                        $result_part = $stmt_part->get_result();
                        ?>

                        <div class="bg-neutral-100 rounded-5 p-4">
                            <?php if ($result_part->num_rows > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover" id="tablaInforme">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nombre del Participante</th>
                                                <th>Correo Electrónico</th>
                                                <th>Calificación</th>
                                                <th>Preguntas Respondidas</th>
                                                <th>Fecha de Respuesta</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $contador = 1;
                                            $calificacion_promedio = 0;
                                            $total_participantes = 0;
                                            
                                            while ($participante = $result_part->fetch_assoc()):
                                                $calificacion_promedio += $participante['calificacion'];
                                                $total_participantes++;
                                                
                                                // Determinar color de la calificación
                                                $color_calif = 'success';
                                                if ($participante['calificacion'] < 3) {
                                                    $color_calif = 'danger';
                                                } elseif ($participante['calificacion'] < 4) {
                                                    $color_calif = 'warning';
                                                }
                                            ?>
                                                <tr>
                                                    <td><?= $contador++ ?></td>
                                                    <td><?= htmlspecialchars($participante['nombre']) ?></td>
                                                    <td><?= htmlspecialchars($participante['email']) ?></td>
                                                    <td>
                                                        <span class="badge bg-<?= $color_calif ?>">
                                                            <?= number_format($participante['calificacion'], 2) ?> / 5.00
                                                        </span>
                                                    </td>
                                                    <td><?= $participante['preguntas_respondidas'] ?></td>
                                                    <td><?= date('d/m/Y H:i', strtotime($participante['fecha_respuesta'])) ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Resumen estadístico -->
                                <hr class="hr bg-neutral-80 my-4"/>

                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <div class="bg-neutral-95 rounded-4 p-3 text-center">
                                            <h6 class="text-muted mb-2">Total Participantes</h6>
                                            <h3 class="m-0"><?= $total_participantes ?></h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="bg-neutral-95 rounded-4 p-3 text-center">
                                            <h6 class="text-muted mb-2">Calificación Promedio</h6>
                                            <h3 class="m-0"><?= number_format($calificacion_promedio / $total_participantes, 2) ?> / 5.00</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="bg-neutral-95 rounded-4 p-3 text-center">
                                            <h6 class="text-muted mb-2">Tasa de Aprobación</h6>
                                            <h3 class="m-0">
                                                <?php
                                                $aprobados = 0;
                                                $result_part->data_seek(0);
                                                while ($p = $result_part->fetch_assoc()) {
                                                    if ($p['calificacion'] >= 3) $aprobados++;
                                                }
                                                echo number_format(($aprobados / $total_participantes) * 100, 1) . '%';
                                                ?>
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="bg-neutral-95 rounded-4 p-3 text-center">
                                            <h6 class="text-muted mb-2">Calificación Máxima</h6>
                                            <h3 class="m-0">
                                                <?php
                                                $result_part->data_seek(0);
                                                $max_cal = 0;
                                                while ($p = $result_part->fetch_assoc()) {
                                                    if ($p['calificacion'] > $max_cal) $max_cal = $p['calificacion'];
                                                }
                                                echo number_format($max_cal, 2) . ' / 5.00';
                                                ?>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info" role="alert">
                                    <span class="material-symbols-outlined">info</span>
                                    No hay respuestas registradas para esta encuesta.
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-warning" role="alert">
                    <span class="material-symbols-outlined">warning</span>
                    No hay encuestas disponibles. <a href="encuestas_crear.php">Crea tu primera encuesta</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script>
function imprimirTabla() {
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Informe de Capacitación</title>');
    printWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
    printWindow.document.write('</head><body>');
    printWindow.document.write('<h2 class="text-center mb-4">Informe de Capacitación</h2>');
    printWindow.document.write(document.getElementById('tablaInforme').outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

function exportarExcel() {
    const tabla = document.getElementById('tablaInforme');
    let csv = [];
    
    // Encabezados
    const headers = [];
    tabla.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));
    
    // Filas
    tabla.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => {
            let text = td.textContent.trim();
            // Remover contenido HTML (badges, spans, etc)
            text = text.replace(/<[^>]*>/g, '');
            row.push('"' + text.replace(/"/g, '""') + '"');
        });
        csv.push(row.join(','));
    });
    
    // Crear descarga
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'informe_capacitacion_' + new Date().getTime() + '.csv';
    link.click();
}
</script>
