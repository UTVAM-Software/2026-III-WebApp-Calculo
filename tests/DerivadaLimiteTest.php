<?php
// La línea de arriba indica que aquí empieza código PHP.

// Carga el archivo de la función derivada(); "/../src/" sube una carpeta y entra a src.
require_once __DIR__ . '/../src/derivada.php';

// Margen de error aceptado (0.0001), porque la derivada se calcula de forma aproximada.
const TOLERANCIA_DERIVADA = 1e-4;

// PL-01: it() crea una prueba con nombre; aquí empiezan sus instrucciones.
it('PL-01: evaluacion en x = 0', function () {
    // Calcula la derivada de sin(x) en 0 y la guarda en $resultado.
    $resultado = derivada('sin(x)', 0.0);
    // Espera 1, porque la derivada de sin(x) es cos(x) y cos(0) = 1.
    expect($resultado)->toEqualWithDelta(1.0, TOLERANCIA_DERIVADA);
// Cierra la prueba PL-01.
});

// PL-02: prueba con un punto muy grande.
it('PL-02: punto muy grande', function () {
    // Calcula la derivada de x al cuadrado en un millón.
    $resultado = derivada('x^2', 1000000.0);
    // Espera 2000000 con margen de 20, porque con números grandes se pierde precisión.
    expect($resultado)->toEqualWithDelta(2000000.0, 20.0);
// Cierra la prueba PL-02.
});

// PL-03: prueba con un punto de decimales periódicos.
it('PL-03: punto con decimales periodicos', function () {
    // Calcula la derivada de x al cuadrado en 1/3 (0.3333...).
    $resultado = derivada('x^2', 1 / 3);
    // Espera 2/3 (0.6666...), con el margen de error.
    expect($resultado)->toEqualWithDelta(2 / 3, TOLERANCIA_DERIVADA);
// Cierra la prueba PL-03.
});

// PL-04: prueba un punto donde la raíz cuadrada no existe por el lado izquierdo.
it('PL-04: funcion no derivable en el punto lanza error', function () {
    // Prepara la llamada que esperamos que falle.
    expect(fn () => derivada('sqrt(x)', 0.0))
        // Comprueba el tipo de error y su mensaje.
        ->toThrow(RuntimeException::class, 'La función no produce valores finitos alrededor del punto dado.');
// Cierra la prueba PL-04.
});

// PL-05: prueba una discontinuidad, porque 1/x no existe en 0.
it('PL-05: discontinuidad en el punto no es detectada (limitacion)', function () {
    // Calcula la derivada de 1/x en 0; la función solo evalúa a los lados del punto.
    $resultado = derivada('1/x', 0.0);
    // Registra el comportamiento actual: devuelve cerca de 10000000000 en vez de un error.
    expect($resultado)->toEqualWithDelta(1e10, 1.0);
// Cierra la prueba PL-05.
});