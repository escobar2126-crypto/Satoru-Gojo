<?php

//validacion para la informacion del servidor
$servername = 'localhost';
$username = 'root';
$password = '';
$bd = 'informacion';

//conexión a la base de datos
$conexion = new mysqli($servername, $username, $password, $bd);

//validacion por si la conexion falla
if($conexion->connect_error){
    die("error en la conexion: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$curso = $_POST['curso'];
$estado = $_POST['estado'];

$enviar = "INSERT INTO estudiante (nombre, edad, curso, estado)
VALUE ('$nombre', '$edad', '$curso', '$estado')";

// Validacion para ver si se agrego correctamente el estudiante a la tabla 
if($conn->query($enviar) === TRUE){
  echo "Agregaste un estudiante";
}
else{
  echo "Error: " . $enviar . "<br>" . $conn->error;
}
$conn->close(); // Se cierra la conexion por seguridad


?>