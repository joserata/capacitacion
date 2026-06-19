<?php
// Prevenir acceso directo y cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

session_start();

// Verificar si la sesión es válida
if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
    // Destruir cualquier sesión residual
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    
    // Redirigir al login
    header('Location: login.php');
    exit;
}
?>
