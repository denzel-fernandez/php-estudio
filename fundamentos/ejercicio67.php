<?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["fecha"])){

$fecha = $_GET["fecha"];
$fecha = explode("/", $fecha);
echo "Día $fecha[0] del $fecha[1] de $fecha[2]";
}
