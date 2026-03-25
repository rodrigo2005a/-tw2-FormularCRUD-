<?php
// Iniciar el buffering de salida para evitar el error de cabeceras ya enviadas
ob_start();

include 'partials/header.php';
require __DIR__ . '/users/users.php';

if (!isset($_POST['id'])) {
    include "partials/not_found.php";
    exit;
}

$userId = $_POST['id'];
deleteUser($userId);

// Realizar la redirección antes de cualquier salida adicional
header("Location: index.php");
exit; // Asegurarse de que no haya más código después de redirigir

// Si necesitas enviar todo el contenido almacenado en el buffer de salida:
ob_end_flush();
?>