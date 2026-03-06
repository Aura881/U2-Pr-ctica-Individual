<?php
include 'includes/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM cursos WHERE id=$id";
$resultado = mysqli_query($conn,$query);
$curso = mysqli_fetch_assoc($resultado);

if($_POST){

$nombre = $_POST['nombre'];
$instructor = $_POST['instructor'];
$duracion = $_POST['duracion'];
$categoria = $_POST['categoria'];

$query = "UPDATE cursos SET 
nombre='$nombre',
instructor='$instructor',
duracion='$duracion',
categoria='$categoria'
WHERE id=$id";

mysqli_query($conn,$query);

header("Location: index.php");

}
?>

<h2>Editar Curso</h2>

<form method="POST">

Nombre
<input type="text" name="nombre" value="<?php echo $curso['nombre']; ?>">

Instructor
<input type="text" name="instructor" value="<?php echo $curso['instructor']; ?>">

Duracion
<input type="number" name="duracion" value="<?php echo $curso['duracion']; ?>">

Categoria
<input type="text" name="categoria" value="<?php echo $curso['categoria']; ?>">

<button type="submit">Actualizar</button>

</form>