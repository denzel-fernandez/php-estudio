<?php

//Ejercicio 37. Crea un array con cinco nombres y recórrelo para mostrar cada elemento

$array = ["Marcos", "Javier", "Pablo", "Iván", "Rubén"];
foreach ($array as $nombre) {
    echo $nombre . '<br>';
}

// Ejercicio 38. Almacena las temperaturas de siete días y calcula la temperatura media
$tempMedia = 0;
foreach ($lista as $temperatura){
    $tempMedia += $temperatura;
}
$tempMedia /=7;

// Ejercicio 39. Guarda diez números y muestra únicamente los que sean pares
foreach ($lista as $numero) {
    if ($numero%2 == 0) {
        echo $numero ."<br>";
    }
}

// Ejercicio 40. Crea un array de productos y muestra sus posiciones junto con el nombre de cada producto.

foreach ($productos as $posicion => $nombre) {
    echo $i . " - " . $nombre;    # code...
}

// Ejercicio 41. Dados los precios de varios productos, calcula el precio medio, el mayor y el menor utilizando un recorrido.

$max = 0;
$min = null;
$medio = null;
foreach ($productos as  $producto) {
    if($producto->precio > $max){
        $max = $producto->precio;
        $medio += $producto->precio;
    }
    if ($producto->precio < $min){
        $min = $producto->precio;
    }
}
$medio /= count($productos);


// Ejercicio 42. Recorre un array de notas y cuenta cuántos alumnos han aprobado y cuántos han suspendido

foreach ($notas as $calificacion) {
    if ($calificacion < 5) {
        $suspendidos++;
    }else{
        $aprobados++;
    }
}

// Ejercicio 43. Busca un nombre dentro de un array y muestra su posición o un mensaje indicando que no existe.
$posicion = null;
foreach ($lista as $clave => $nombre) {
    if ($nombre === $nombreABuscar){
        $posicion = $clave;
        break;
    }
}
if ($posicion === null) {
    echo "No existe el nombre en la lista";
} else{
    echo "El nombre está en la posicón " . $posicion ."<br>";
}

// Ejercicio 44. Elimina los elementos repetidos de un array de números y muestra el resultado.

foreach ($array as $key => $val) {
    if (in_array($val, $nuevoArray)) {
        unset($array[$key]);
    } else {
        $nuevoArray[] = $val;
    }
    echo $val ." ";
}
echo "<br>";


