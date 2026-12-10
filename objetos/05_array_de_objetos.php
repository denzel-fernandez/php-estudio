<?php
/**
 * =====================================================================
 * TEMA: CLASES Y OBJETOS EN PHP
 * EJEMPLO 5: Varios objetos almacenados en un array
 * =====================================================================
 *
 * CONCEPTOS QUE SE VEN EN ESTE EJEMPLO:
 *  - Propiedades públicas con constructor promovido
 *  - Guardar objetos dentro de un array
 *  - Recorrer una colección de objetos con foreach
 *  - Cálculos sobre una colección (suma, media, máximo)
 *
 * CÓMO EJECUTARLO:
 *  - Desde terminal:  php 05_array_de_objetos.php
 */

header('Content-Type: text/plain; charset=utf-8');

class Alumno
{
    // -----------------------------------------------------------------
    // Constructor promovido con propiedades PÚBLICAS.
    // Al ser públicas, podemos leerlas directamente con $alumno->nombre
    // sin necesidad de getters. Es más cómodo para clases sencillas que
    // solo guardan datos, aunque ofrece menos protección que "private".
    // -----------------------------------------------------------------
    public function __construct(
        public string $nombre,
        public float $nota
    ) {}
}

// =====================================================================
// CREAR UNA COLECCIÓN DE OBJETOS
// =====================================================================
// Un array puede contener objetos igual que contiene números o textos.
// Cada elemento es una instancia independiente de la clase Alumno.
$alumnos = [
    new Alumno("Marta", 8.5),
    new Alumno("Pedro", 6.0),
    new Alumno("Lucía", 9.2),
];

// =====================================================================
// RECORRER LA COLECCIÓN
// =====================================================================
// foreach toma cada objeto del array y lo guarda en la variable $a.
// Dentro del bucle usamos "->" para acceder a sus propiedades.
echo "--- Listado de alumnos ---" . PHP_EOL;
foreach ($alumnos as $a) {
    echo "{$a->nombre}: {$a->nota}" . PHP_EOL;
}
// Salida:
// Marta: 8.5
// Pedro: 6
// Lucía: 9.2

// =====================================================================
// CÁLCULOS SOBRE LA COLECCIÓN
// =====================================================================

// --- Nota media ---
$suma = 0;
foreach ($alumnos as $a) {
    $suma += $a->nota;          // acumulamos las notas
}
$media = $suma / count($alumnos);   // count() devuelve cuántos elementos hay
echo PHP_EOL . "Nota media: " . round($media, 2) . PHP_EOL;
// Salida: Nota media: 7.9

// --- Alumno con la mejor nota ---
$mejor = $alumnos[0];           // partimos suponiendo que el primero es el mejor
foreach ($alumnos as $a) {
    if ($a->nota > $mejor->nota) {
        $mejor = $a;            // si encontramos uno mejor, lo sustituimos
    }
}
echo "Mejor nota: {$mejor->nombre} ({$mejor->nota})" . PHP_EOL;
// Salida: Mejor nota: Lucía (9.2)

// --- Añadir un nuevo objeto al array ---
$alumnos[] = new Alumno("Carlos", 5.5);
echo "Total de alumnos: " . count($alumnos) . PHP_EOL;
// Salida: Total de alumnos: 4

/**
 * RESUMEN:
 *  - Un array puede almacenar objetos.
 *  - foreach permite procesar cada objeto de uno en uno.
 *  - $array[] = new Clase(...) añade un objeto al final del array.
 *  - Así se trabaja en la práctica con "listas de cosas": usuarios,
 *    productos, pedidos, etc.
 *
 * EJERCICIOS PROPUESTOS:
 *  1. Muestra solo los alumnos aprobados (nota >= 5).
 *  2. Añade un método "estaAprobado(): bool" a la clase Alumno y úsalo.
 *  3. Ordena el array por nota de mayor a menor con usort().
 */
