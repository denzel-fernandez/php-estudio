<?php 
if($_SERVER["REQUEST_METHOD"] == "GET" && isset( $_GET["nombre"] ) && isset($_GET["edad"])){
    $nombre = $_GET["nombre"];
    $edad = $_GET["edad"];
    echo"Nombre: ".$nombre." <br>Edad: ".$edad."";
    var_dump( $edad );
}
?>

