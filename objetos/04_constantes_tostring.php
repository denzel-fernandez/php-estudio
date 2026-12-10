<?php
/**
 * =====================================================================
 * TEMA: CLASES Y OBJETOS EN PHP
 * EJEMPLO 4: Constantes de clase y el método mágico __toString
 * =====================================================================
 *
 * CONCEPTOS QUE SE VEN EN ESTE EJEMPLO:
 *  - Constantes de clase (const)
 *  - El operador de resolución de ámbito "::" y la palabra "self"
 *  - Métodos mágicos: __toString
 *  - Operador de potencia "**"
 *
 * CÓMO EJECUTARLO:
 *  - Desde terminal:  php 04_constantes_tostring.php
 */

header('Content-Type: text/plain; charset=utf-8');

class Circulo
{
    // -----------------------------------------------------------------
    // CONSTANTE DE CLASE
    // -----------------------------------------------------------------
    // Es un valor que NO cambia nunca y es común a todos los objetos.
    // Se declara con "const" (sin $) y por convención en MAYÚSCULAS.
    // Pertenece a la clase, no a cada objeto concreto.
    const PI = 3.14159;

    // Constructor promovido: crea la propiedad privada $radio y le
    // asigna el valor recibido.
    public function __construct(private float $radio) {}

    // -----------------------------------------------------------------
    // MÉTODO que calcula el área: π · r²
    // -----------------------------------------------------------------
    public function area(): float
    {
        // "self::PI" accede a la constante de ESTA clase.
        // Se usa "::" (y no "->") porque la constante pertenece a la
        // clase y no a un objeto.
        // "**" es el operador de potencia: $this->radio ** 2 = radio²
        return self::PI * $this->radio ** 2;
    }

    // -----------------------------------------------------------------
    // MÉTODO MÁGICO __toString
    // -----------------------------------------------------------------
    // Los métodos que empiezan por "__" son "mágicos": PHP los llama
    // automáticamente en situaciones concretas.
    // __toString se ejecuta cuando intentamos usar el objeto COMO TEXTO
    // (con echo, concatenándolo con ".", etc.).
    // Debe devolver siempre un string.
    public function __toString(): string
    {
        return "Círculo de radio {$this->radio}";
    }
}

// =====================================================================
// USO DE LA CLASE
// =====================================================================

$c = new Circulo(5);

// Gracias a __toString, podemos mostrar el objeto directamente como
// si fuera un texto. Sin ese método, PHP daría un error.
echo $c ."<br>";
// Salida: Círculo de radio 5

echo "Área: " . $c->area() ."<br>";
// Salida: Área: 78.53975

// -----------------------------------------------------------------
// Las constantes se pueden leer desde fuera con NombreClase::CONSTANTE
// sin necesidad de crear ningún objeto.
// -----------------------------------------------------------------
echo "Valor de PI en la clase: " . Circulo::PI ."<br>";
// Salida: Valor de PI en la clase: 3.14159

/**
 * RESUMEN:
 *  - const        -> valor fijo que pertenece a la clase.
 *  - self::NOMBRE -> accede a una constante desde dentro de la clase.
 *  - Clase::NOMBRE-> accede a una constante desde fuera.
 *  - __toString() -> define cómo se convierte el objeto en texto.
 *
 * NOTA: en un programa real se usaría la constante predefinida de PHP
 * M_PI, que es mucho más precisa. Aquí definimos PI a mano solo para
 * practicar con constantes de clase.
 *
 * EJERCICIOS PROPUESTOS:
 *  1. Añade un método "perimetro()" (2 · π · r).
 *  2. Crea una clase "Rectangulo" con area() y __toString().
 *  3. Añade una constante "UNIDAD = 'cm'" y úsala en __toString().
 */
