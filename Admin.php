<?php

require_once "DB.php";

$nombre = "Administrador";

$usuario = "admin@gmail.com";

$contraseña = password_hash("123456", PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios(nombre,usuario,contraseña) VALUES (?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param("sss",$nombre,$usuario,$contraseña);

if($stmt->execute()){
    echo "Administrador creado";
}else{
    echo "ERROR: " . $conn->error;
}
?>