<?php

include 'DB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    
    if (!isset($_POST['Nombre']) || empty($_POST['Nombre'])) {
        die("Error: No se recibió el Nombre desde Postman.");
    }}

$Nombre = $_POST["Nombre"];
$Correo = $_POST["Correo"];
$Documento = $_POST["Documento"];
$Dirección = $_POST["Dirección"];

$sql = "INSERT INTO users(Nombre, Correo, Documento, Dirección) VALUES ('$Nombre' , '$Correo' , '$Documento' , '$Dirección')";

$conn->query($sql);

header("Location: Formulario.php");

?>