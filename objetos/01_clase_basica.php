<?php
/**
 * =====================================================================
 * TEMA: CLASES Y OBJETOS EN PHP
 * EJEMPLO 1: Clase básica con propiedades y métodos
 * =====================================================================
 *
 * CONCEPTOS QUE SE VEN EN ESTE EJEMPLO:
 *  - Qué es una clase y qué es un objeto
 *  - Propiedades (variables de la clase)
 *  - Métodos (funciones de la clase)
 *  - La palabra clave $this
 *  - Cómo crear un objeto con "new"
 *
 */

// Permite ver bien los saltos de línea y tildes si se abre en el navegador.
header('Content-Type: text/plain; charset=utf-8');

/**
 * UNA CLASE es una "plantilla" o "molde" que describe cómo es un tipo
 * de cosa: qué datos tiene (propiedades) y qué puede hacer (métodos).
 *
 * Por sí sola la clase no es nada concreto. Es como el plano de una casa:
 * con un plano se pueden construir muchas casas.
 */
class Persona
{
    // -----------------------------------------------------------------
    // PROPIEDADES: son las variables que guarda cada objeto.
    // -----------------------------------------------------------------
    // "public" significa que se pueden leer y modificar desde fuera
    // de la clase. (En el ejemplo 2 veremos "private").
    // "string" e "int" indican el TIPO de dato que se puede guardar.
    public string $nombre;
    public int $edad;

    // -----------------------------------------------------------------
    // MÉTODOS: son las funciones que pertenecen a la clase.
    // -----------------------------------------------------------------
    public function saludar(): string
    {
        // $this se refiere al OBJETO que está ejecutando el método.
        // Si lo llama Ana, $this->nombre es "Ana"; si lo llama Luis,
        // $this->nombre será "Luis".
        // OJO: para acceder a una propiedad se usa "->" y NO se pone "$"
        // delante del nombre de la propiedad ($this->nombre, no $this->$nombre).
        return "Hola, me llamo {$this->nombre} y tengo {$this->edad} años.";
    }
}

// =====================================================================
// USO DE LA CLASE
// =====================================================================

/**
 * UN OBJETO (o instancia) es algo concreto creado a partir de la clase.
 * Se crea con la palabra "new".
 */
$persona = new Persona();

// Asignamos valores a las propiedades del objeto usando la flecha "->"
$persona->nombre = "Ana";
$persona->edad = 28;

// Llamamos al método del objeto, también con "->"
echo $persona->saludar().PHP_EOL;
// Salida: Hola, me llamo Ana y tengo 28 años.

// -----------------------------------------------------------------
// De la misma clase podemos crear TANTOS objetos como queramos.
// Cada uno tiene sus propios valores, independientes de los demás.
// -----------------------------------------------------------------
$otraPersona = new Persona();
$otraPersona->nombre = "Luis";
$otraPersona->edad = 35;

echo $otraPersona->saludar().PHP_EOL;
// Salida: Hola, me llamo Luis y tengo 35 años.

/**
 * RESUMEN:
 *  - class      -> define la plantilla
 *  - new        -> crea un objeto a partir de la plantilla
 *  - ->         -> accede a propiedades y métodos de un objeto
 *  - $this      -> "este mismo objeto", se usa dentro de la clase
 *
 * EJERCICIOS PROPUESTOS:
 *  1. Añade una propiedad "ciudad" y muéstrala en el saludo.
 *  2. Crea un método "esMayorDeEdad()" que devuelva true o false.
 *  3. Crea tres personas y muéstralas todas.
 */
