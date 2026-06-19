<?php
require 'check_session.php';

$title = 'Encuestas - Sistema UNAL';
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

                    <a class="user-section-menu-item" href="dashboard.php">
                        <div class="user-section-menu-item-content">
                            <span class="material-symbols-outlined icon">home</span>
                            Dashboard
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
                    <li class="breadcrumb-item active" aria-current="page">Encuestas</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0">Gestión de Encuestas</h2>
                <a href="encuestas_crear.php" class="btn btn-primary">
                    <span class="material-symbols-outlined">add</span>
                    Nueva Encuesta
                </a>
            </div>

            <div class="bg-neutral-100 rounded-5 p-4">
                <?php
                require 'includes/config.php';
                
                // Obtener encuestas del usuario actual
                $sql = "SELECT e.*, u.nombre as creada_por_nombre, COUNT(DISTINCT p.id) as total_preguntas
                        FROM encuestas e
                        LEFT JOIN usuarios u ON e.creada_por = u.id
                        LEFT JOIN preguntas p ON e.id = p.encuesta_id
                        WHERE e.creada_por = ?
                        GROUP BY e.id
                        ORDER BY e.fecha_creacion DESC";
                
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $_SESSION['usuario_id']);
                $stmt->execute();
                $result = $stmt->get_result();
                ?>

                <?php if ($result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Descripción</th>
                                    <th>Preguntas</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($encuesta = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-bold"><?= htmlspecialchars($encuesta['titulo']) ?></td>
                                        <td><?= htmlspecialchars(substr($encuesta['descripcion'] ?? '', 0, 50)) ?></td>
                                        <td><?= $encuesta['total_preguntas'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= $encuesta['estado'] === 'activa' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($encuesta['estado']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($encuesta['fecha_creacion'])) ?></td>
                                        <td>
                                            <a href="encuestas_ver.php?id=<?= $encuesta['id'] ?>" class="btn btn-sm btn-info" title="Ver">
                                                <span class="material-symbols-outlined">visibility</span>
                                            </a>
                                            <a href="encuestas_editar.php?id=<?= $encuesta['id'] ?>" class="btn btn-sm btn-warning" title="Editar">
                                                <span class="material-symbols-outlined">edit</span>
                                            </a>
                                            <a href="encuestas_eliminar.php?id=<?= $encuesta['id'] ?>" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Estás seguro?')">
                                                <span class="material-symbols-outlined">delete</span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        No tienes encuestas aún. <a href="encuestas_crear.php">Crea una nueva</a>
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
