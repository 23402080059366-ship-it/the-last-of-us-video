<?php

$conexion = mysqli_connect("localhost", "root", "", "thelast");

if($_POST){
$u = $_POST['usu'];

$n = $_POST['nom'];

$e = $_POST['ed'];

$nu = $_POST['num'];

$em = $_POST['em'];

$d = $_POST['dire'];


mysqli_query($conexion,"INSERT INTO registros (usuario,nombre, edad,numero, email,direccion) VALUES ('$u','$n', '$e','$nu','$em','$d')") or die(mysql_error);

echo 'Empleado registrado!!';

}

?>