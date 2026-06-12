<?php

include 'DB.php';

$id = $_GET['id'];

$conn->query(
    "DELETE FROM users WHERE id=$id"
);

header("Location: Formulario.php")

?>