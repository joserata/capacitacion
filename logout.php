<?php
session_start();

/* =====================================================
   LIMPIAR SESIÓN COMPLETA
   ===================================================== */
$_SESSION = [];

/* Eliminar cookie de sesión */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/* Destruir sesión */
session_destroy();

/* =====================================================
   EVITAR CACHÉ DEL NAVEGADOR
   ===================================================== */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

/* =====================================================
   REDIRECCIÓN FORZADA
   ===================================================== */
echo "<script>
    window.location.replace('login.php');
</script>";
exit;
?>