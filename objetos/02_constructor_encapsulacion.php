<?php
/**
 * =====================================================================
 * TEMA: CLASES Y OBJETOS EN PHP
 * EJEMPLO 2: Constructor y encapsulación (propiedades privadas)
 * =====================================================================
 *
 * CONCEPTOS QUE SE VEN EN ESTE EJEMPLO:
 *  - El constructor (__construct)
 *  - Visibilidad: public vs private
 *  - Encapsulación
 *  - Getters y setters
 *  - Validación de datos y excepciones
 *
 */

header('Content-Type: text/html; charset=utf-8');

class Producto
{
    // -----------------------------------------------------------------
    // ENCAPSULACIÓN
    // -----------------------------------------------------------------
    // Las propiedades son "private": solo se pueden leer o modificar
    // desde DENTRO de la clase. Desde fuera, $producto->precio dará error.
    //
    // ¿Por qué? Para proteger los datos. Así nadie puede poner, por
    // ejemplo, un precio negativo sin que la clase lo controle.
    private string $nombre;
    private float $precio;

    // -----------------------------------------------------------------
    // CONSTRUCTOR
    // -----------------------------------------------------------------
    // Es un método especial que se ejecuta AUTOMÁTICAMENTE al hacer
    // "new Producto(...)". Sirve para dar valores iniciales al objeto.
    public function __construct(string $nombre, float $precio)
    {
        // Asignamos los parámetros recibidos a las propiedades del objeto.
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    // -----------------------------------------------------------------
    // GETTERS: métodos para LEER una propiedad privada.
    // -----------------------------------------------------------------
    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    // -----------------------------------------------------------------
    // SETTER: método para MODIFICAR una propiedad privada.
    // -----------------------------------------------------------------
    // La ventaja del setter es que podemos VALIDAR el dato antes de
    // guardarlo.
    public function setPrecio(float $precio): void
    {
        if ($precio < 0) {
            // Lanzamos una excepción: se interrumpe la ejecución y se
            // avisa de que algo ha ido mal.
            throw new InvalidArgumentException("El precio no puede ser negativo.");
        }
        $this->precio = $precio;
    }
}

// =====================================================================
// USO DE LA CLASE
// =====================================================================

// Al crear el objeto, el constructor recibe los valores entre paréntesis.
$p = new Producto("Teclado", 25.50);

// Modificamos el precio a través del setter (que valida el valor).
$p->setPrecio(30);

// Leemos los datos a través de los getters.
echo $p->getNombre() . ": " . $p->getPrecio() . " €" ."<br>";
// Salida: Teclado: 30 €

// -----------------------------------------------------------------
// Probamos la validación. Capturamos el error con try / catch para
// que el programa no se detenga de forma brusca.
// -----------------------------------------------------------------
try {
    $p->setPrecio(-10);   // Valor no válido
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() ."<br>";
    // Salida: Error: El precio no puede ser negativo.
}

// -----------------------------------------------------------------
// Si descomentas la siguiente línea verás un error, porque la
// propiedad es privada y no se puede acceder desde fuera:
// -----------------------------------------------------------------
// echo $p->precio;   // Fatal error: Cannot access private property

/**
 * RESUMEN:
 *  - __construct  -> se ejecuta al crear el objeto; inicializa datos.
 *  - private      -> solo accesible desde dentro de la clase.
 *  - public       -> accesible desde cualquier sitio.
 *  - getters      -> leen propiedades privadas.
 *  - setters      -> modifican propiedades privadas con validación.
 *
 * EJERCICIOS PROPUESTOS:
 *  1. Añade una propiedad privada "stock" con su getter y setter
 *     (el stock no puede ser negativo).
 *  2. Crea un método "aplicarDescuento(float $porcentaje)" que
 *     reduzca el precio.
 */
