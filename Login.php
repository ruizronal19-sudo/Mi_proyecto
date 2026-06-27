<?php
session_start();

require_once 'DB.php';

$usuario = $_POST["usuario"];

$contraseña = $_POST["contraseña"];

$sql = "SELECT * FROM usuarios WHERE usuario = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $usuario);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows ===1){
    $usuario = $result->fetch_assoc();

    if (password_verify($contraseña, $usuario["contraseña"])){

    $_SESSION["usuario_id"]= $usuario["id"];

    $_SESSION["usuario_nombre"] = $usuario["usuario"];

    header("Location: inicio.html");

    exit;
    
    }else{
        echo "Contraseña incorrecta";
    }
    }else{
        echo "Usuario no encontrado";
    }

?>