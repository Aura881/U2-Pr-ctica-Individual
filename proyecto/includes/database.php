<?php

$host = "localhost";
$user = "root";
$password = "2006";
$db = "catalogo_cursos";

$conn = mysqli_connect($host,$user,$password,$db);

if(!$conn){
    echo "Error de conexión";
}

?>