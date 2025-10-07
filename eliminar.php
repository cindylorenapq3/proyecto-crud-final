<?php
// Procesa la eliminación de un usuario

require_once 'class/Usuario.php';

// Verificar que se recibió un ID
if (!isset($_GET['id'])) {
    header('Location: listar.php');
    exit;
}

$id = $_GET['id'];
$usuario = new Usuario();

// Intentar eliminar el usuario
if ($usuario->eliminar($id)) {
    // Redirigir con mensaje de éxito
    header('Location: listar.php?mensaje=eliminado');
} else {
    // Redirigir con mensaje de error
    header('Location: listar.php?mensaje=error');
}
exit;
?>