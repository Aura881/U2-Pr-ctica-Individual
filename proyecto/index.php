<?php
include 'includes/database.php';

$query = "SELECT * FROM cursos";
$resultado = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Catalogo de Cursos</title>

<link rel="stylesheet" href="build/css/style.css">

</head>

<body>

<header class="header">

<img src="build/img/logo.png" class="logo">

<h1>Catálogo de Cursos</h1>

</header>

<div class="container">

<a class="boton-agregar" href="crear.php">Agregar Curso</a>

<table>

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Instructor</th>
<th>Duración</th>
<th>Categoría</th>
<th>Acciones</th>
</tr>

<?php while($curso = mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td><?php echo $curso['id']; ?></td>
<td><?php echo $curso['nombre']; ?></td>
<td><?php echo $curso['instructor']; ?></td>
<td><?php echo $curso['duracion']; ?></td>
<td><?php echo $curso['categoria']; ?></td>

<td>

<a class="editar" href="editar.php?id=<?php echo $curso['id']; ?>">Editar</a>

<a class="eliminar" href="eliminar.php?id=<?php echo $curso['id']; ?>">Eliminar</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>