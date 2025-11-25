<?php

// Parametros para conectarse a la base de datos
$servername = "localhost"; //Nombre del servidor
$username = "root"; //Usuario
$password = ""; // Contraseña
$db = "Informacion"; //Nombre de la base de datos

//Se crea una variable, la llame $conn y el new mysql es una funcion para conectarse al mysql recibiendo los parametros
$conexion = new mysqli($servername, $username, $password, $db);
if($conexion -> connect_error){
  die("Conexion Fallida: ". $conexion->connect_error);
}

//Esta sentencia sirve para traer todos los datos que tengo en mi table
$enviar = "SELECT * FROM estudiante WHERE nombre IS NOT NULL AND edad IS NOT NULL AND curso IS NOT NULL AND estado IS NOT NULL;";
$informacion = $conexion->query($enviar); //Almacena los datos que tengo creados

$consulta = "SELECT * FROM estudiante WHERE estado = '$estado'";
$conectar = $conexion->query($consulta);


if ($conectar->num_rows > 0) {
  while($dato = $conectar->fetch_assoc()){
      echo "
      {$dato['nombre']}
      {$dato['edad']}
      {$dato['curso']}
      {$dato['estado']}
      ";
    }  
  } else {
      echo "nada";
    }


?>