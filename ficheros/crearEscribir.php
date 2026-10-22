<?php
// Con fopen y a se crea un nuevo archivo sobre el que se escribirá mas tarde en la ruta establecida
// y con el nombre que se haya selecccionado
$nuevoarchivo = fopen("nuevoArchivo.txt" , "a");

if ($nuevoarchivo === false) {
    die("<br>Error crítico: PHP intentó crear el archivo en <b>$rutaArchivo</b> pero el servidor no le dio permiso.");
}

// Defino lo que voy a incluir en mi archivo
$datos = [];
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["nombre"]) && isset($_GET["edad"])){
    $datos += ["nombre" => $_GET["nombre"] , "edad"=> $_GET["edad"]];
    echo"Datos implementados al servidor correctamente";

// Con fwrite escribo en el fichero utilizando como primer parametro la ruta y 
// como segundo parametro el texto a introducir
fwrite($nuevoarchivo , "Se ha registrado un usuario. Nombre:". $datos["nombre"]. ". Edad: " . $datos["edad"] . "\n");

} else{
    echo "Faltan datos";
}

fclose($nuevoarchivo);