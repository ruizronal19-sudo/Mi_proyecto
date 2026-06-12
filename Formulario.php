
<?php

include 'DB.php';

$result = $conn->query("SELECT * FROM users");

?>

<!DOCTYPE html>
<html lang="es">
<meta charset="UTF-8">
<title> Formulario</title>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="design.css">
</head>

<body>

<header>
    <h1> Sistema de ventas </h1>
</header>
<aside>
    <article>
        <img src="https://w7.pngwing.com/pngs/707/501/png-transparent-gray-setting-logo-hardware-accessory-circle-settings-application-sprocket-mono-general-2-thumbnail.png" alt="">
    </article>
    <a href="Inicio.html">Inicio</a>
    <a href="">Clientes</a>
    <a href="Productos.html">Productos</a>
    <a href="">Facturación</a>
    <a href="">Reportes</a>
</aside>
 <section class="PrincipalC">
<div class="Registro">
<a href="#" id="RegistroC">Registro de clientes</a>
<a href="">Consulta de clientes</a>
</div>
</section>
<section class="Form">
  <form action="insert.php" method="POST">  
<div class="formulario">
  
  <input type="text" name="Nombre" placeholder="Ingrese su nombre" required>
  <input type="email" name="Correo" placeholder="Ingrese su correo" required>
  <input type="number" name="Documento" placeholder="Ingrese numero de documento" required> 
  <input type="text" name="Dirección" placeholder="Ingrese dirección">
  <button type="submit">Agregar</button> 
 <button type="button" id="cerrar">X</button>

 <table>
  <caption> Clientes registrados</caption>
    <tr>
       <th> Id </th>
       <th> Nombre </th>
       <th> Correo </th>
       <th> Documento </th>
       <th> Dirección</th>  
       <th> Action </th>
    </tr>
    <?php
   while ($row = $result->fetch_assoc()){
    ?>
    <tr>
    <td><?=$row['id'] ?></td>
    <td><?=$row['Nombre'] ?></td>
    <td><?=$row['Correo'] ?></td>
    <td><?=$row['Documento'] ?></td>
    <td><?=$row['Dirección'] ?></td>

    <td><a href="edit.php?id=<?=$row['id']?>"
    onclick= "return confirm('¿Desea realizar esta modificacion?')"
    >Modificar</a>
    
    <br>

    <a href="delete.php?id=<?=$row['id']?>"
    onclick= "return confirm('¿Desea borrar estos datos?')">
    Eliminar </a></td>
    </tr>
   <?php } ?>    
 </table>  
 
   
 
 
  </div>
  
   </section>
   <footer>
    <img src="https://w7.pngwing.com/pngs/563/852/png-transparent-technical-support-information-technology-service-microsoft-computer-microsoft-company-cloud-computing-computer-wallpaper-thumbnail.png" alt="">
</footer>
<script src="Funciones proyecto.js"></script>
</body>

</html>

