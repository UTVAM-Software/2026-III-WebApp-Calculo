<?php

/*
 * Casos generales de hallar_raiz() - método de bisección
 * Prototipo: function hallar_raiz(string $funcion_a_encontrar, float $inicio, float $fin): float
 *
 * IMPORTANTE: evaluar_funcion() usa eval() sin convertir "^" en "**".
 * En PHP "^" es XOR, así que aquí las potencias se escriben con "**".
 */

// AJUSTA ESTA RUTA al archivo donde está definida hallar_raiz()
require_once __DIR__ . '/../src/raiz.php';

// Tolerancia definida por el algoritmo (0.001)
const TOLERANCIA_GENERALES = 1e-3;

// Cada caso: [función, inicio, fin, raíz esperada]
dataset('casos_generales_hallar_raiz', [
    'CP-G1 lineal, pendiente positiva'            => ['2*x-3',  0.0, 4.0, 1.5],
    'CP-G2 cuadratica, raiz positiva (x=2)'       => ['x**2-4', 0.0, 5.0, 2.0],
    'CP-G3 cuadratica, raiz negativa (x=-2)'      => ['x**2-4', -5.0, 0.0, -2.0],
    'CP-G4 cubica, raiz irracional (cbrt de 2)'   => ['x**3-2', 1.0, 2.0, 2 ** (1 / 3)],
    'CP-G5 lineal, pendiente negativa'            => ['5-2*x',  0.0, 4.0, 2.5],
]);

it('encuentra la raíz esperada dentro de la tolerancia', function (string $funcion, float $a, float $b, float $esperado) {
    $obtenido = hallar_raiz($funcion, $a, $b);

    expect($obtenido)->toEqualWithDelta($esperado, TOLERANCIA_GENERALES);
})->with('casos_generales_hallar_raiz');