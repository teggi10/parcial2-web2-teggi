<?php
require_once __DIR__ . '/../includes/auth.php';

// Cierra la sesion de admin y vuelve al sitio con un flash.
unset($_SESSION['admin']);
set_flash('exito', 'Cerraste sesión correctamente.');

header('Location: ../reparto.php');
exit;
