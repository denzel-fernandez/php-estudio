<?php
if($_SERVER["REQUEST_METHOD"] == "GET" && isset( $_GET["num1"] ) && isset($_GET["num2"])){
    $num1 = $_GET["num1"];
    $num2 = $_GET["num2"];
    if(is_nan($num1) || is_nan($num2)){
        echo"No se han introducido datos correctos";
    }
    else{
        echo $num1 + $num2;
    }
}
?>
<a href="indexPruebas.html">Volver al formulario</a>