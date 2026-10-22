<?php

    $numero = 5;
    if($numero > 0){
        echo 'Número positivo';
    } else{echo 'Numero negativo';}
     echo '<br>';
 // ejemplo para ver si un numero es 1,2,3 u otro numero distinto.

 if($numero ===1 ){
    echo 'Es 1';
 }else if($numero === 2){
    echo 'es 2';
 }else if($numero === 3){
    echo 'Es 3';
 } else {
    echo 'El número es distinto';
 }
 echo '<br>';
// Mismo ejemplo con un switch 
$valor = 3;
switch($valor){
    case 1:
        echo 'Es 1';
        break;
    case 2: 
        echo 'es 2';   
        break;
    case 3: 
        echo 'Es 3';
        break;
    default:
        echo 'Es otro numero que no es ni 1 ni 2 ni 3';
        break;
}
echo '<br>';

// Bucles for

for ($i = 0 ; $i <=10 ; $i+=2){
    echo $i . '<br>';

}
echo '<br>';

$i = 0;
do {
    echo "$i<br>";
    $i++;
}while ($i <= 10);
echo "<br>";

$i = 15;
while ($i <= 25){
    echo "$i<br>";
    $i++;
}
echo "<br>";

//17
$nota = 7;
if ($nota >= 0 && $nota <= 10){

        switch($nota){
            case 0: 
                case 1:
                    case 2:
                        case 3:
                            case 4: 
                                echo "suspenso";
                                break;
            case 5:
                case 6:
                    echo "aprobado";
                    break;
            case 7: 
                case 8:
                    echo "Notable";
                    break;
                    case 9:
                        case 10:
                            echo "Sobresaliente";
                            break;
                            default:
                            echo "Nota no válida?";
                            break;
        }
        echo "<br>";
}
//Ejercicio 30. Calcula el factorial de un número entero positivo
$total = 1;
$numero = 4;
    for ($numero ; $numero > 0; $numero--){
        $total *= $numero;
    }
    echo $total;
echo '<br>';

//Ejercicio 37. Crea un array con cinco nombres y recórrelo para mostrar cada elemento

$array = ["Marcos", "Javier", "Pablo", "Iván", "Rubén"];
foreach ($array as $nombre) {
    echo $nombre . '<br>';
}