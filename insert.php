<?php

include 'DB.php';

$Nombre = $_POST["Nombre"];
$Correo = $_POST["Correo"];
$Documento = $_POST["Documento"];
$Dirección = $_POST["Dirección"];

$sql = "INSERT INTO users(Nombre, Correo, Documento, Dirección) VALUES ('$Nombre' , '$Correo' , '$Documento' , '$Dirección')";

$conn->query($sql);

header("Location: Formulario.php");

?>