<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// 2. Función para verificar roles
function require_role($roles) {
    // Si el usuario es administrador, siempre tiene acceso.
    if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador') {
        return true;
    }

    // Convertir a array si no lo es
    if (!is_array($roles)) {
        $roles = [$roles];
    }

    // Verificar si el rol del usuario está en los roles permitidos
    if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], $roles)) {
        // Redirigir a una página de "acceso denegado" o al dashboard
        header('Location: dashboard.php'); // O podrías crear un `acceso_denegado.php`
        exit;
    }
    
    return true;
}
?>