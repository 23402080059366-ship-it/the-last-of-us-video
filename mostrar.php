<!DOCTYPE html>

<html>

<head>

<meta charset="utf-8">

<title>Para ver la BD PhpMyAdmin</title>

</head>

<body>

<h1>Base de Datos</h3>

<!-- script para las variables de conexion -->

<?php

$conexion = mysqli_connect("localhost", "root", "", "thelast");

$sqlConsulta = "select * from registros";

$resultado = mysqli_query($conexion, $sqlConsulta);

?>

<!-- tabla para mostrar los dtos de PhpMyAdmin -->

<table>

<thead>

<tr>

<th>Usuario</th>	

<th>Nombre</th>

<th>Edad</th>

<th>Numero</th>

<th>Email</th>

<th>Direccion</th>
</tr>

</thead>

<!-- inicia ciclo while para leer los registros de la bd -->

<?php

while($filas = mysqli_fetch_assoc($resultado)){

?>

<tr>
<td><?php echo $filas['usuario'] ?></td>

<td><?php echo $filas['nombre'] ?></td>

<td><?php echo $filas['edad'] ?></td>

<td><?php echo $filas['numero'] ?></td>

<td><?php echo $filas['email'] ?></td>

<td><?php echo $filas['direccion'] ?></td>

</tr>

<!-- cierra ciclo while() -->
<?php

}

?>

</table><!-- cierra la tabla -->

</body>

</html>