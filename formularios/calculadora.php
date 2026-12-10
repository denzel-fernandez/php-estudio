<?php 

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $expresion = $_POST["expresion"];
    
    if (str_contains($expresion, '*') || str_contains($expresion , '/')){
        $mult = strpos($expresion, '*');
        $div = strpos($expresion , '/');
        $expr = "";
        if ($mult != false) {
            mult($expresion, $mult);
        }

    }

}

function mult($exp, $pos){
$arrayAntes = [];
$arrayDespues = [];
for ($i=$pos-1; $i>=0 ; $i--) { 
    if(is_nan(substr($expresion,$i,1))){
        break;
    }else{
        $arrayAntes[] = substr($expresion,$i,1);
    }

}
for ($i=$pos+1; $i<strlen($expresion) ; $i++) { 
    if(is_nan(substr($expresion,$i,1))){
        break;
    }else{
        $arrayDespues[] = substr($expresion,$i,1);
    }
}
$antes = (int) strrev(implode($arrayAntes));
$despues = (int) strrev(implode($arrayDespues));
$res = $antes * $despues; 
echo $res;
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
</head>
<body>
    <form method="post">
        <input type="text" name="expresion">
        <button type="submit">Resultado</button>
        <label for="resultado"></label>
    </form>
</body>
</html>