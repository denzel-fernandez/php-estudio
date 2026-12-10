<?php
/**
 * =====================================================================
 * TEMA: CLASES Y OBJETOS EN PHP
 * EJEMPLO 3: Caso práctico - Cuenta bancaria
 * =====================================================================
 *
 * CONCEPTOS QUE SE VEN EN ESTE EJEMPLO:
 *  - Constructor promovido (PHP 8+)
 *  - Valor por defecto en una propiedad
 *  - Métodos que modifican el estado interno del objeto
 *  - Reglas de negocio (validaciones) dentro de la clase
 *  - Excepciones de distintos tipos
 */

header('Content-Type: text/plain; charset=utf-8');

class CuentaBancaria
{
    // -----------------------------------------------------------------
    // PROPIEDAD CON VALOR POR DEFECTO
    // -----------------------------------------------------------------
    // Toda cuenta nueva empieza con saldo 0. Es privada: el saldo solo
    // debe cambiar mediante ingresar() y retirar(), nunca "a mano".
    private float $saldo = 0;

    // -----------------------------------------------------------------
    // CONSTRUCTOR PROMOVIDO (PHP 8+)
    // -----------------------------------------------------------------
    // Poner "private" delante del parámetro hace dos cosas a la vez:
    //   1. Declara la propiedad $titular en la clase.
    //   2. Le asigna automáticamente el valor recibido.
    // Es equivalente a declarar la propiedad y escribir
    // "$this->titular = $titular;" en el cuerpo del constructor.
    // El cuerpo queda vacío: {}
    public function __construct(private string $titular) {}

    // -----------------------------------------------------------------
    // MÉTODO: ingresar dinero
    // -----------------------------------------------------------------
    public function ingresar(float $cantidad): void
    {
        // Regla de negocio: no se puede ingresar 0 ni cantidades negativas.
        if ($cantidad <= 0) {
            throw new InvalidArgumentException("La cantidad debe ser positiva.");
        }
        // "+=" suma la cantidad al saldo actual.
        $this->saldo += $cantidad;
    }

    // -----------------------------------------------------------------
    // MÉTODO: retirar dinero
    // -----------------------------------------------------------------
    public function retirar(float $cantidad): void
    {
        // Regla de negocio: no se puede retirar más de lo que hay.
        if ($cantidad > $this->saldo) {
            // RuntimeException: error que ocurre durante la ejecución.
            throw new RuntimeException("Saldo insuficiente.");
        }
        $this->saldo -= $cantidad;
    }

    // -----------------------------------------------------------------
    // GETTERS (solo lectura, no hay setter de saldo a propósito)
    // -----------------------------------------------------------------
    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getTitular(): string
    {
        return $this->titular;
    }
}

// =====================================================================
// USO DE LA CLASE
// =====================================================================

$cuenta = new CuentaBancaria("Luis");

$cuenta->ingresar(500);   // saldo: 500
$cuenta->retirar(120);    // saldo: 380

echo "Titular: " . $cuenta->getTitular() . PHP_EOL;
echo "Saldo: " . $cuenta->getSaldo() . " €" . PHP_EOL;
// Salida:
// Titular: Luis
// Saldo: 380 €

// -----------------------------------------------------------------
// Probamos los casos de error. Con try/catch controlamos el fallo.
// -----------------------------------------------------------------
try {
    $cuenta->retirar(1000);   // Más de lo que hay en la cuenta
} catch (RuntimeException $e) {
    echo "Error: " . $e->getMessage() ."<br>";
    // Salida: Error: Saldo insuficiente.
}

try {
    $cuenta->ingresar(-50);   // Cantidad negativa
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() ."<br>";
    // Salida: Error: La cantidad debe ser positiva.
}

// El saldo no ha cambiado tras los errores:
echo "Saldo final: " . $cuenta->getSaldo() . " €" ."<br>";
// Salida: Saldo final: 380 €

/**
 * IDEA CLAVE:
 *  La clase "se protege a sí misma". Como el saldo es privado y solo
 *  se modifica a través de métodos que validan, es IMPOSIBLE dejar el
 *  objeto en un estado incorrecto (por ejemplo, con saldo negativo).
 *  A esto se le llama ENCAPSULACIÓN.
 *
 * EJERCICIOS PROPUESTOS:
 *  1. Añade un método "transferir(CuentaBancaria $destino, float $cantidad)"
 *     que retire de esta cuenta e ingrese en la otra.
 *  2. Guarda un historial de movimientos en un array privado y crea
 *     un método para mostrarlo.
 */
