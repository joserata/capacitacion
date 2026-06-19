<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/auth.php';

// Parámetros
$material_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$usuario_id = $_SESSION['usuario_id'] ?? 0;

if ($material_id <= 0 || $usuario_id <= 0) {
    http_response_code(400);
    echo 'Parámetros inválidos.';
    exit;
}

// Verificar si ya descargó
$stmt = $conn->prepare("SELECT id FROM materiales_descargas WHERE material_id = ? AND usuario_id = ?");
$stmt->bind_param('ii', $material_id, $usuario_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->fetch_assoc()) {
    // Ya descargado
    http_response_code(403);
    echo 'Ya has descargado este material anteriormente. No está permitido descargarlo de nuevo.';
    exit;
}
$stmt->close();

// Obtener ruta del archivo
$stmt = $conn->prepare("SELECT file_path, nombre_original, mime FROM materiales_curso WHERE id = ?");
$stmt->bind_param('i', $material_id);
$stmt->execute();
$res = $stmt->get_result();
if (!($row = $res->fetch_assoc())) {
    http_response_code(404);
    echo 'Material no encontrado.';
    exit;
}
$stmt->close();

$filePath = __DIR__ . '/' . $row['file_path'];
if (!file_exists($filePath)) {
    http_response_code(410);
    echo 'Archivo no disponible.';
    exit;
}

// Registrar descarga (transacción simple)
$ins = $conn->prepare("INSERT INTO materiales_descargas (material_id, usuario_id) VALUES (?, ?)");
$ins->bind_param('ii', $material_id, $usuario_id);
if (!$ins->execute()) {
    // Si falla por unique constraint, informar que ya descargado
    if ($conn->errno == 1062) {
        http_response_code(403);
        echo 'Ya has descargado este material anteriormente.';
        exit;
    } else {
        http_response_code(500);
        echo 'Error al registrar la descarga.';
        exit;
    }
}
$ins->close();

// Enviar archivo con headers
$mime = $row['mime'] ?: 'application/octet-stream';
$basename = $row['nombre_original'] ?: basename($filePath);

header('Content-Description: File Transfer');
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . basename($basename) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filePath));

readfile($filePath);
exit;
?>