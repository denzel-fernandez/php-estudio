<?php 

// Ejercicio 46. Ordena un array de objetos conceptuales representados mediante arrays asociativos 
// según precio, de menor a mayor.

$objetos = [
    [
        "codigo"=> "001",
        "nombre" => "patatas",
        "precio" => 2,

    ],
    [
        "codigo"=> "002",
        "nombre" => "clips",
        "precio" => 1.50,

    ],
    [
        "codigo"=> "003",
        "nombre" => "silla",
        "precio" => 50,

    ],
    [
        "codigo"=> "004",
        "nombre" => "maracas",
        "precio" => 5,

    ]
];

sort($objetos, SORT_NUMERIC);
print_r($objetos["precio"]);




?>