<?php
/**
 * ╔══════════════════════════════════════════════════════════╗
 * ║        🧪  SUITE DE PRUEBAS  —  CalculadoraTest          ║
 * ║   Cubre las 4 operaciones + manejo de error crítico      ║
 * ║         Desarrollo de Software II  |  Parcial 2          ║
 * ╚══════════════════════════════════════════════════════════╝
 *
 * Metodología TDD aplicada:
 *  RED   → se escribe la prueba antes que el código.
 *  GREEN → se implementa la lógica mínima para pasarla.
 *  REFACTOR → se limpia sin romper nada.
 */

use PHPUnit\Framework\TestCase;
use App\Calculadora;

class CalculadoraTest extends TestCase
{
    /** @var Calculadora Instancia compartida por todos los tests */
    private Calculadora $calc;

    // ──────────────────────────────────────────────────────────
    //  Se ejecuta antes de CADA test  (patrón "fresh fixture")
    // ──────────────────────────────────────────────────────────
    protected function setUp(): void
    {
        $this->calc = new Calculadora();
    }

    // ══════════════════════════════════════════════════════════
    //  ➕  TEST — SUMA
    // ══════════════════════════════════════════════════════════
    /**
     * Verifica que 2 + 3 = 5.
     * Caso básico de operación positiva.
     */
    public function testSuma(): void
    {
        $this->assertEquals(5, $this->calc->sumar(2, 3));
    }

    // ══════════════════════════════════════════════════════════
    //  ➖  TEST — RESTA
    // ══════════════════════════════════════════════════════════
    /**
     * Verifica que 4 - 3 = 1.
     */
    public function testResta(): void
    {
        $this->assertEquals(1, $this->calc->restar(4, 3));
    }

    // ══════════════════════════════════════════════════════════
    //  ✖️  TEST — MULTIPLICACIÓN
    // ══════════════════════════════════════════════════════════
    /**
     * Verifica que 4 × 3 = 12.
     */
    public function testMultiplicacion(): void
    {
        $this->assertEquals(12, $this->calc->multiplicar(4, 3));
    }

    // ══════════════════════════════════════════════════════════
    //  ➗  TEST — DIVISIÓN (camino feliz)
    // ══════════════════════════════════════════════════════════
    /**
     * Verifica que 6 ÷ 3 = 2.
     *
     * HISTORIA TDD:
     *  → Este test llegó primero al repositorio con dividir() = 0  ❌ RED
     *  → Se implementó return $a / $b;                              ✅ GREEN
     */
    public function testDivision(): void
    {
        $this->assertEquals(2, $this->calc->dividir(6, 3));
    }

    // ══════════════════════════════════════════════════════════
    //  🚨  TEST — DIVISIÓN POR CERO  (manejo de error crítico)
    // ══════════════════════════════════════════════════════════
    // HORA 3: Robustez del sistema - manejo de error critico
 public function testDivisionPorCeroLanzaExcepcion(): 
 void/**
     * Verifica que dividir por cero lanza InvalidArgumentException
     * en lugar de dejar que PHP reviente con un DivisionByZeroError.
     *
     * HISTORIA TDD:
     *  → Este test llegó primero sin el guard en dividir()          ❌ RED
     *  → Se añadió el if ($b == 0) throw …                         ✅ GREEN
     */
    public function testDivisionPorCeroLanzaExcepcion(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calc->dividir(5, 0);
    }
}
