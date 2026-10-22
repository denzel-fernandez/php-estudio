<?php
$cadena = "pedro sanchez";
//49
echo strlen($cadena);
echo "<br>";
//50
echo  strlen($cadena) - strlen(str_replace(['a','e','i','o','u'],"" ,$cadena));
echo "<br>";
//51
echo strrev($cadena);
echo "<br>";
//52
echo str_ireplace("pedro" , "Netanyahu" , $cadena);
echo "<br>"; 
//53
echo count(explode($cadena , " ")) . ",  ";
echo strlen(implode("", explode(" ", $cadena))) . ",  ";
echo substr_count($cadena , " ");
echo "<br>";
//54
echo ucwords(implode(" ", explode(" " ,trim($cadena))));
echo "<br>";
//55
$tel = "348 387 298";

$valido = true;

foreach (explode(" " , $tel) as $key => $value) {
    if ($tel[$key] == [0,2,3,4,5,6,7,8,9,1]) {
    $valido = true;
    }
}
$tel = explode(" " , trim($tel));
if(count($tel) === 3 && $valido){
    foreach($tel as $clave => $triple){
        if($clave == 0 && (str_starts_with($triple , "6")) || (str_starts_with($triple , "7")) || (str_starts_with($triple , "9"))){
        $valido = false;
        break;
        }
        if(3 == strlen($triple)){
            $valido = true;
        } else {
            $valido = false;
            break;
        }
    }
}
else{
    $valido=false;
    }


    echo $valido ?"Numero válido<br>":"Número inválido<br>";

//56
$correo = "josejavier356@dominiopro.org";
$dominio = substr($correo , strpos($correo ,"@") +1);
$usuario = substr($correo ,0, strpos($correo , "@"));
echo "Nombre de usuario " . $usuario . "<br>";
echo "Dominio: $dominio <br>";











