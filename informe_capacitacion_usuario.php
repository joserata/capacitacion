<?php
require 'check_session.php';
require 'includes/config.php';

$title = 'Mi Informe de Capacitación - Sistema UNAL';
include 'includes/header.php';

$usuario_id = $_SESSION['usuario_id'];

?>

<main class="body">
    
    <div class="row d-flex flex-grow-1 row m-0 p-4 p-xl-8 g-4">
        <div class="col d-flex flex-column gap-4 flex-grow-1">
            <nav aria-label="breadcrumb" class="bg-neutral-100 rounded-5 p-3">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="dashboard.php">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mi Informe</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0">Mi Informe de Capacitación</h2>
                <div class="d-flex gap-2">
                    <button onclick="imprimirInforme()" class="btn btn-success">
                        <span class="material-symbols-outlined">print</span>
                        Imprimir
                    </button>
                    <button onclick="exportarInformeExcel()" class="btn btn-info">
                        <span class="material-symbols-outlined">download</span>
                        Descargar
                    </button>
                </div>
            </div>

            <?php
            // Obtener información general del usuario
            $sql_usuario = "SELECT u.nombre, u.email FROM usuarios u WHERE u.id = ?";
            $stmt_usuario = $conn->prepare($sql_usuario);
            $stmt_usuario->bind_param("i", $usuario_id);
            $stmt_usuario->execute();
            $datos_usuario = $stmt_usuario->get_result()->fetch_assoc();
            $stmt_usuario->close();
            ?>

            <!-- Información del Usuario -->
            <div class="bg-neutral-100 rounded-5 p-4 mb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Nombre</h6>
                        <p class="fw-bold"><?= htmlspecialchars($datos_usuario['nombre']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Correo Electrónico</h6>
                        <p class="fw-bold"><?= htmlspecialchars($datos_usuario['email']) ?></p>
                    </div>
                </div>
            </div>

            <?php
            // Obtener estadísticas generales del usuario
            $sql_stats = "SELECT 
                COUNT(DISTINCT r.encuesta_id) as total_encuestas,
                AVG(r.calificacion) as calificacion_promedio,
                MAX(r.calificacion) as calificacion_maxima,
                MIN(r.calificacion) as calificacion_minima
            FROM respuestas r
            WHERE r.usuario_id = ?";
            
            $stmt_stats = $conn->prepare($sql_stats);
            $stmt_stats->bind_param("i", $usuario_id);
            $stmt_stats->execute();
            $stats = $stmt_stats->get_result()->fetch_assoc();
            $stmt_stats->close();

            // Calcular tasa de aprobación
            $sql_aprobadas = "SELECT COUNT(*) as aprobadas FROM respuestas WHERE usuario_id = ? AND calificacion >= 3";
            $stmt_aprob = $conn->prepare($sql_aprobadas);
            $stmt_aprob->bind_param("i", $usuario_id);
            $stmt_aprob->execute();
            $aprob = $stmt_aprob->get_result()->fetch_assoc();
            $stmt_aprob->close();
            
            $tasa_aprobacion = $stats['total_encuestas'] > 0 ? ($aprob['aprobadas'] / $stats['total_encuestas']) * 100 : 0;
            ?>

            <!-- Resumen de Estadísticas -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="bg-neutral-100 rounded-5 p-4 text-center">
                        <h6 class="text-muted mb-2">
                            <span class="material-symbols-outlined">assignment</span>
                            Encuestas Completadas
                        </h6>
                        <h2 class="m-0"><?= $stats['total_encuestas'] ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="bg-neutral-100 rounded-5 p-4 text-center">
                        <h6 class="text-muted mb-2">
                            <span class="material-symbols-outlined">trending_up</span>
                            Calificación Promedio
                        </h6>
                        <h2 class="m-0"><?= number_format($stats['calificacion_promedio'] ?? 0, 2) ?> / 5.00</h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="bg-neutral-100 rounded-5 p-4 text-center">
                        <h6 class="text-muted mb-2">
                            <span class="material-symbols-outlined">verified</span>
                            Tasa de Aprobación
                        </h6>
                        <h2 class="m-0"><?= number_format($tasa_aprobacion, 1) ?>%</h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="bg-neutral-100 rounded-5 p-4 text-center">
                        <h6 class="text-muted mb-2">
                            <span class="material-symbols-outlined">star</span>
                            Calificación Máxima
                        </h6>
                        <h2 class="m-0"><?= number_format($stats['calificacion_maxima'] ?? 0, 2) ?> / 5.00</h2>
                    </div>
                </div>
            </div>

            <?php
            // Obtener todas las encuestas en las que el usuario ha participado
            $sql_encuestas = "SELECT DISTINCT 
                e.id,
                e.titulo,
                e.descripcion,
                u.nombre as creada_por_nombre,
                r.calificacion,
                r.fecha_respuesta,
                COUNT(DISTINCT p.id) as total_preguntas
            FROM respuestas r
            JOIN encuestas e ON r.encuesta_id = e.id
            JOIN usuarios u ON e.creada_por = u.id
            LEFT JOIN preguntas p ON e.id = p.encuesta_id
            WHERE r.usuario_id = ?
            GROUP BY r.id, e.id, e.titulo, e.descripcion, u.nombre, r.calificacion, r.fecha_respuesta
            ORDER BY r.fecha_respuesta DESC";
            
            $stmt_enc = $conn->prepare($sql_encuestas);
            $stmt_enc->bind_param("i", $usuario_id);
            $stmt_enc->execute();
            $result_enc = $stmt_enc->get_result();
            ?>

            <!-- Tabla de Encuestas Completadas -->
            <div class="bg-neutral-100 rounded-5 p-4">
                <h4 class="mb-4">Mis Encuestas Completadas</h4>

                <?php if ($result_enc->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="tablaInformeUsuario">
                            <thead>
                                <tr>
                                    <th>Nombre de la Encuesta</th>
                                    <th>Creada por</th>
                                    <th>Preguntas</th>
                                    <th>Calificación</th>
                                    <th>Fecha de Respuesta</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($encuesta = $result_enc->fetch_assoc()):
                                    // Determinar color de la calificación
                                    $color_calif = 'success';
                                    if ($encuesta['calificacion'] < 3) {
                                        $color_calif = 'danger';
                                    } elseif ($encuesta['calificacion'] < 4) {
                                        $color_calif = 'warning';
                                    }
                                    
                                    // Determinar estado
                                    $estado = $encuesta['calificacion'] >= 3 ? 'Aprobada' : 'Requiere Mejora';
                                    $color_estado = $encuesta['calificacion'] >= 3 ? 'success' : 'warning';
                                ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($encuesta['titulo']) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= htmlspecialchars($encuesta['descripcion']) ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($encuesta['creada_por_nombre']) ?></td>
                                        <td><?= $encuesta['total_preguntas'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= $color_calif ?>">
                                                <?= number_format($encuesta['calificacion'], 2) ?> / 5.00
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($encuesta['fecha_respuesta'])) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="verDetalles(<?= $encuesta['id'] ?>)">
                                                <span class="material-symbols-outlined">visibility</span>
                                                Ver
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info" role="alert">
                        <span class="material-symbols-outlined">info</span>
                        Aún no has completado ninguna encuesta. <a href="dashboard.php">Vuelve al dashboard</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Gráfico de Desempeño -->
            <?php if ($result_enc->num_rows > 0): ?>
                <div class="bg-neutral-100 rounded-5 p-4 mt-4">
                    <h4 class="mb-4">Evolución de Calificaciones</h4>
                    <canvas id="chartCalificaciones"></canvas>
                </div>
            <?php endif; ?>

        </div>
    </div>
</main>

<!-- Modal para ver detalles -->
<div class="modal fade" id="modalDetalles" tabindex="-1" aria-labelledby="modalDetallesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDetallesLabel">Detalles de la Encuesta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Se carga con AJAX -->
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Obtener datos de calificaciones para el gráfico
<?php
$result_enc->data_seek(0);
$etiquetas = [];
$calificaciones = [];
while ($enc = $result_enc->fetch_assoc()) {
    $etiquetas[] = htmlspecialchars($enc['titulo']);
    $calificaciones[] = $enc['calificacion'];
}
?>

// Crear gráfico solo si hay datos
<?php if (!empty($calificaciones)): ?>
const ctx = document.getElementById('chartCalificaciones').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($etiquetas) ?>,
        datasets: [{
            label: 'Calificación',
            data: <?= json_encode($calificaciones) ?>,
            borderColor: '#0066CC',
            backgroundColor: 'rgba(0, 102, 204, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#0066CC',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }, {
            label: 'Mínimo Aprobatorio (3.0)',
            data: Array(<?= count($calificaciones) ?>).fill(3),
            borderColor: '#28A745',
            borderDash: [5, 5],
            borderWidth: 1,
            pointRadius: 0,
            fill: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 5,
                ticks: {
                    stepSize: 0.5
                }
            }
        }
    }
});
<?php endif; ?>

function verDetalles(encuestaId) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetalles'));
    const modalBody = document.getElementById('modalBody');
    
    // Cargar detalles con AJAX
    fetch('detalles_encuesta.php?id=' + encuestaId + '&usuario=true')
        .then(response => response.text())
        .then(data => {
            modalBody.innerHTML = data;
            modal.show();
        })
        .catch(error => {
            modalBody.innerHTML = '<div class="alert alert-danger">Error al cargar los detalles</div>';
            modal.show();
        });
}

function imprimirInforme() {
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Mi Informe de Capacitación</title>');
    printWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; }');
    printWindow.document.write('h2 { text-align: center; margin-bottom: 30px; }');
    printWindow.document.write('table { margin-top: 20px; }');
    printWindow.document.write('.badge { padding: 5px 10px; border-radius: 3px; }');
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write('<h2>Mi Informe de Capacitación</h2>');
    printWindow.document.write('<p><strong>Nombre:</strong> <?= htmlspecialchars($datos_usuario['nombre']) ?></p>');
    printWindow.document.write('<p><strong>Correo:</strong> <?= htmlspecialchars($datos_usuario['email']) ?></p>');
    printWindow.document.write('<hr>');
    printWindow.document.write(document.getElementById('tablaInformeUsuario').outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

function exportarInformeExcel() {
    const tabla = document.getElementById('tablaInformeUsuario');
    let csv = [];
    
    // Información del usuario
    csv.push('Nombre,Correo');
    csv.push('"<?= htmlspecialchars($datos_usuario['nombre']) ?>","<?= htmlspecialchars($datos_usuario['email']) ?>');
    csv.push('');
    csv.push('Resumen General');
    csv.push('Total Encuestas,Calificación Promedio,Tasa Aprobación');
    csv.push('<?= $stats["total_encuestas"] ?>,"<?= number_format($stats["calificacion_promedio"] ?? 0, 2) ?>","<?= number_format($tasa_aprobacion, 1) ?>%"');
    csv.push('');
    csv.push('Detalle de Encuestas');
    
    // Encabezados
    const headers = [];
    tabla.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));
    
    // Filas
    tabla.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach((td, index) => {
            // Excluir la columna de acciones
            if (index < 5) {
                let text = td.textContent.trim();
                text = text.replace(/<[^>]*>/g, '');
                row.push('"' + text.replace(/"/g, '""') + '"');
            }
        });
        csv.push(row.join(','));
    });
    
    // Crear descarga
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'mi_informe_capacitacion_' + new Date().getTime() + '.csv';
    link.click();
}
</script>
