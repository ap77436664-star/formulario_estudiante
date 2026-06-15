<?php
include 'conexion.php';

// Recibir todos los datos del formulario
$apellidos = $_POST['apellidos'];
$nombres = $_POST['nombres'];
$dni = $_POST['dni'];
$fecha_nacimiento = $_POST['nacimiento'];
$carrera = $_POST['carrera'];
$ciclo = $_POST['ciclo'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$sexo = $_POST['sexo'];
$email = $_POST['email'];
$fecha_registro = date("Y-m-d");
$estado = "activo"; // ✅ Este valor sí se usa ahora

// ✅ CONSULTA COMPLETA, SIN CORTES Y CORRECTA
$sql = "INSERT INTO alumno (dni, apellidos, nombres, fecha_nacimiento, direccion, telefono, sexo, email, carrera, ciclo, fecha_registro, estado) 
        VALUES ('$dni', '$apellidos', '$nombres', '$fecha_nacimiento', '$direccion', '$telefono', '$sexo', '$email', '$carrera', '$ciclo', '$fecha_registro', '$estado')";

// Ejecutar y mostrar mensaje
if (mysqli_query($conexion, $sql)) {
    echo "<h2 style='color:green; text-align:center; margin-top:50px;'>✅ GUARDADO CORRECTAMENTE</h2>";
    echo "<p style='text-align:center;'><a href='registro.php'>Volver al formulario</a></p>";
    echo "<p style='text-align:center;'><a href='listado.php'>Ver Listado</a></p>";
} else {
    echo "<h2 style='color:red; text-align:center; margin-top:50px;'>❌ ERROR: " . mysqli_error($conexion) . "</h2>";
    echo "<p style='text-align:center;'><a href='registro.php'>Volver e intentar</a></p>";
}

mysqli_close($conexion);
?>