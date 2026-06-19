<?php

$title = 'Materiales del curso';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

$uploadDir = __DIR__ . '/assets/materiales/';
$webDir = 'assets/materiales/';
$maxSize = 10 * 1024 * 1024; // 10 MB
$allowed = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'];

$rol = $_SESSION['rol'] ?? '';
$rol_clean = strtolower(trim((string)$rol));
$isAdmin = in_array($rol_clean, ['admin', 'administrador'], true);

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$message = '';

// Manejo de borrado
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    if (! $isAdmin) {
        $message = 'No autorizado para eliminar.';
    } else {
        $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT file_path FROM materiales_curso WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $filePath = __DIR__ . '/' . $row['file_path'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
        $del = $conn->prepare("DELETE FROM materiales_curso WHERE id = ?");
        $del->bind_param('i', $id);
        $del->execute();
        $message = 'Material eliminado correctamente.';
    }
    $stmt->close();
    }
}

// Manejo de subida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['material'])) {
    if (! $isAdmin) {
        $message = 'No autorizado para subir archivos.';
    } else {
    $file = $_FILES['material'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = 'Error en la subida (código: ' . $file['error'] . ').';
    } elseif ($file['size'] > $maxSize) {
        $message = 'El archivo excede el tamaño máximo permitido (10 MB).';
    } else {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed)) {
            $message = 'Tipo de archivo no permitido. Solo PDF e imágenes.';
        } else {
            $origName = basename($file['name']);
            $ext = pathinfo($origName, PATHINFO_EXTENSION);
            $savedName = uniqid('mat_') . '.' . $ext;
            $target = $uploadDir . $savedName;

            if (move_uploaded_file($file['tmp_name'], $target)) {
                $curso_id = !empty($_POST['curso_id']) ? intval($_POST['curso_id']) : 0;
                $descripcion = !empty($_POST['descripcion']) ? $_POST['descripcion'] : null;
                $relPath = $webDir . $savedName;

                $stmt = $conn->prepare("INSERT INTO materiales_curso (nombre_original, nombre_guardado, mime, tamano, file_path, curso_id, descripcion) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param('sssisis', $origName, $savedName, $mime, $file['size'], $relPath, $curso_id, $descripcion);
                if ($stmt->execute()) {
                    $message = 'Archivo subido y registrado correctamente.';
                } else {
                    $message = 'Error al guardar en la base de datos: ' . $stmt->error;
                    @unlink($target);
                }
                $stmt->close();
            } else {
                $message = 'No se pudo mover el archivo al destino.';
            }
        }
    }
    }
}

// Listado de materiales
$materials = [];
$res = $conn->query("SELECT id, nombre_original, nombre_guardado, mime, tamano, file_path, descripcion, uploaded_at FROM materiales_curso ORDER BY uploaded_at DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $materials[] = $r;
    }
}

// Obtener mapa de descargas del usuario actual para deshabilitar botones
$usuario_id = $_SESSION['usuario_id'] ?? 0;
$downloaded = [];
if ($usuario_id) {
    $stmt = $conn->prepare("SELECT material_id FROM materiales_descargas WHERE usuario_id = ?");
    $stmt->bind_param('i', $usuario_id);
    $stmt->execute();
    $res2 = $stmt->get_result();
    while ($d = $res2->fetch_assoc()) {
        $downloaded[(int)$d['material_id']] = true;
    }
    $stmt->close();
}

?>

<div class="container mt-4">
    <h1>Materiales del curso</h1>
    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($isAdmin): ?>
    <div class="container">
        <div class="card-body">
            <h2 class="h5">Subir material</h2>
            <form method="post" enctype="multipart/form-data">
                <div class="mb-2">
                    <label class="form-label">Archivo (PDF o imagen, max 10MB)</label>
                    <input type="file" name="material" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Subir</button>
            </form>
        </div>
    </div>
    <?php else: ?>
        <div class="alert alert-info">Solo lectura: puedes descargar materiales, no subir ni eliminar.</div>
    <?php endif; ?>

    <h2 class="h5">Materiales cargados</h2>
    <?php if (count($materials) === 0): ?>
        <p>No hay materiales subidos.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Tamaño</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($materials as $m): ?>
                    <tr>
                        <td><?= $m['id'] ?></td>
                        <td><?= htmlspecialchars($m['nombre_original']) ?></td>
                        <td><?= htmlspecialchars($m['mime']) ?></td>
                        <td><?= number_format($m['tamano'] / 1024, 2) ?> KB</td>
                        <td><?= htmlspecialchars($m['descripcion']) ?></td>
                        <td><?= $m['uploaded_at'] ?></td>
                        <td>
                            <?php if (!empty($downloaded[$m['id']])): ?>
                                <button class="btn btn-sm btn-secondary" disabled>Descargado</button>
                            <?php else: ?>
                                <a href="download_material.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary">Descargar</a>
                            <?php endif; ?>
                            <?php if ($isAdmin): ?>
                                <a href="?action=delete&id=<?= $m['id'] ?>" onclick="return confirm('Eliminar este material?')" class="btn btn-sm btn-outline-danger">Eliminar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>

<?php $conn->close();
require_once __DIR__ . '/includes/footer.php';
?>