<?php
if($_SERVER["REQUEST_METHOD"] == "GET" && isset( $_GET["num1"] ) && isset($_GET["num2"])){
    $num1 = $_GET["num1"];
    $num2 = $_GET["num2"];
echo sumarDosNumeros($num1, $num2);
}
function sumarDosNumeros($num1 , $num2){
    if(is_nan($num1) || is_nan($num2)){
        return "datos introducidos son incorrectos";
    }else{
    return $num1 + $num2;
}
}