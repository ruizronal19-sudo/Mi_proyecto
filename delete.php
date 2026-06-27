<?php

include 'DB.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No se puede eliminar porque no se especificó ningún ID de usuario.");
}

$id = $_GET['id'];

$conn->query(
    "DELETE FROM users WHERE id=$id"
);

header("Location: Formulario.php");

?>