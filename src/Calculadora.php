<?php
namespace App;

/**
 * ╔══════════════════════════════════════════════════════════╗
 * ║           🧮  CALCULADORA CI  —  Natalia Peña            ║
 * ║                   & Juan Manuel Sánchez                  ║
 * ║         Desarrollo de Software II  |  Parcial 2          ║
 * ╚══════════════════════════════════════════════════════════╝
 *
 * Clase principal que expone las cuatro operaciones aritméticas
 * básicas. Cada método está cubierto por pruebas unitarias que
 * se ejecutan automáticamente vía GitHub Actions (CI pipeline).
 */
class Calculadora
{
    // ─────────────────────────────────────────────
    //  ➕  SUMA
    // ─────────────────────────────────────────────
    /**
     * Retorna la suma de dos números.
     *
     * @param  int|float $a  Primer operando
     * @param  int|float $b  Segundo operando
     * @return int|float
     */
    public function sumar($a, $b)
    {
        return $a + $b;
    }

    // ─────────────────────────────────────────────
    //  ➖  RESTA
    // ─────────────────────────────────────────────
    /**
     * Retorna la diferencia entre dos números.
     *
     * @param  int|float $a  Minuendo
     * @param  int|float $b  Sustraendo
     * @return int|float
     */
    public function restar($a, $b)
    {
        return $a - $b;
    }

    // ─────────────────────────────────────────────
    //  ✖️  MULTIPLICACIÓN
    // ─────────────────────────────────────────────
    /**
     * Retorna el producto de dos números.
     *
     * @param  int|float $a  Factor
     * @param  int|float $b  Factor
     * @return int|float
     */
    public function multiplicar($a, $b)
    {
        return $a * $b;
    }

    // ─────────────────────────────────────────────
    //  ➗  DIVISIÓN  (con guard contra division/0)
    // ─────────────────────────────────────────────
    /**
     * Retorna el cociente de dos números.
     *
     * Lanza \InvalidArgumentException cuando el divisor es cero,
     * evitando que un error matemático rompa la aplicación en
     * producción.
     *
     * @param  int|float $a  Dividendo
     * @param  int|float $b  Divisor  (≠ 0)
     * @return int|float
     *
     * @throws \InvalidArgumentException  Si $b es igual a cero.
     */
    public function dividir($a, $b)
    {
        if ($b == 0) {
            throw new \InvalidArgumentException(
                "⚠️  División por cero no permitida: el divisor debe ser distinto de 0."
            );
        }

        return $a / $b;
    }
}
