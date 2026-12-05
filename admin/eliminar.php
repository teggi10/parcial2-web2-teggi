<?php
require_once __DIR__ . '/../includes/auth.php';
requerir_admin();
require_once __DIR__ . '/../includes/conexion.php';

// Accion destructiva: solo por POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

verificar_csrf();   // el POST debe traer el token valido de la sesion

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    $stmt = mysqli_prepare($conexion, "DELETE FROM actores WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('exito', 'Actor eliminado correctamente.');
} else {
    set_flash('error', 'No se pudo eliminar: ID inválido.');
}

header('Location: index.php');
exit;
