<?php

/*
 * Casos límite de hallar_raiz() - método de bisección
 * Prototipo: function hallar_raiz(string $funcion_a_encontrar, float $inicio, float $fin): float
 *
 * IMPORTANTE: evaluar_funcion() usa eval() sin convertir "^" en "**".
 * En PHP "^" es XOR, así que aquí las potencias se escriben con "**".
 */

// AJUSTA ESTA RUTA al archivo donde está definida hallar_raiz()
require_once __DIR__ . '/../src/raiz.php';

// Tolerancia del algoritmo (la misma que usa hallar_raiz internamente)
const TOLERANCIA_RAIZ = 1e-3;

// Casos donde la raíz está exactamente en un extremo: [función, inicio, fin, raíz esperada]
dataset('casos_raiz_en_extremo', [
    'CP-L1 raiz exacta en inicio' => ['x**2-4', 2.0, 5.0, 2.0],
    'CP-L2 raiz exacta en fin'    => ['x**3-8', 0.0, 2.0, 2.0],
]);

// Casos donde la función debe lanzar una excepción: [función, inicio, fin]
dataset('casos_sin_raiz_o_invalidos', [
    'CP-L3 sin cambio de signo (raices internas +-1)' => ['x**2-1', -2.0, 2.0],
    'CP-L4 polinomio sin raices reales'               => ['x**2+1', -3.0, 1.0],
    'CP-L5 inicio mayor que fin (intervalo invalido)' => ['x-2',     5.0, 0.0],
]);

it('devuelve el extremo cuando la raíz es exactamente inicio o fin', function (string $funcion, float $a, float $b, float $esperado) {
    $obtenido = hallar_raiz($funcion, $a, $b);

    expect($obtenido)->toEqualWithDelta($esperado, TOLERANCIA_RAIZ);
})->with('casos_raiz_en_extremo');

it('lanza una excepción ante ausencia de raíz o intervalo inválido', function (string $funcion, float $a, float $b) {
    expect(fn () => hallar_raiz($funcion, $a, $b))->toThrow(Exception::class);
})->with('casos_sin_raiz_o_invalidos');