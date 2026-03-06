<?php
include 'includes/database.php';

if($_POST){

$nombre = $_POST['nombre'];
$instructor = $_POST['instructor'];
$duracion = $_POST['duracion'];
$categoria = $_POST['categoria'];

$query = "INSERT INTO cursos(nombre,instructor,duracion,categoria)
VALUES('$nombre','$instructor','$duracion','$categoria')";

mysqli_query($conn,$query);

header("Location: index.php");

}
?>

<h2>Agregar Curso</h2>

<form method="POST">

Nombre
<input type="text" name="nombre">

Instructor
<input type="text" name="instructor">

Duracion
<input type="number" name="duracion">

Categoria
<input type="text" name="categoria">

<button type="submit">Guardar</button>

</form>