<?php

include 'DB.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("error: Por favor, introduce un ID en la URL. Ejemplo: edit.php?id=1");
}

$id = $_GET['id'];

$result = $conn->query(
    "SELECT * FROM users WHERE id=$id"
);

$row = $result->fetch_assoc();

if (isset($_POST['update'])){

$Nombre = $_POST ['Nombre'];
$Correo = $_POST ['Correo'];
$Documento = $_POST ['Documento'];
$Direccion = $_POST ['Dirección'];

$sql = "UPDATE users SET Nombre='$Nombre' , Correo='$Correo' , Documento='$Documento' , Dirección='$Direccion'

WHERE id=$id";

$conn->query($sql);

header("Location: Formulario.php");
}
?>

<!DOCTYPE html>

<html>

<head>
<title> Editar usuarios</title>
<link rel="stylesheet" href="design.css">
</head>
<body>
    
<div class="contenedor">

<h2>Modificar usuarios</h2>

<form method="POST">

<input type="text" name="Nombre" value="<?=$row['Nombre'] ?>" required></input>
<input type="email" name="Correo" value="<?=$row['Correo'] ?>" required></input>
<input type="number" name="Documento" value="<?=$row['Documento'] ?>" required></input>
<input type="text" name="Dirección" value="<?=$row['Dirección'] ?>" ></input>
<button type="submit" name="update">Modificar

</button>
</form>
</div>
</body>
</html>