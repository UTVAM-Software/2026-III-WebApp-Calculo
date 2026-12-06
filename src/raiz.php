 <?php

function hallar_raiz(string $funcion_a_encontrar, float $inicio, float $fin): float {
    if ($inicio >= $fin) {
        throw new Exception("Intervalo inválido");
    }

    $a = $inicio;
    $b = $fin;
    $tolerancia = 0.001;
    $maxIter = 100;
    $iter = 0;
    $c = 0;

    $fa = evaluar_funcion($funcion_a_encontrar, $a);
    $fb = evaluar_funcion($funcion_a_encontrar, $b);

    if ($fa == 0.0) {
        return $a;
    }
    if ($fb == 0.0) {
        return $b;
    }

    if (($fa * $fb) > 0) {
        throw new Exception("No se cumple el Teorema de Bolzano");
    }

    while ($iter < $maxIter) {
        $c = ($a + $b) / 2;
        $fc = evaluar_funcion($funcion_a_encontrar, $c);
        $iter = $iter + 1;

        if (abs($fc) < $tolerancia || (abs($b - $a) / 2) < $tolerancia) {
            return $c;
        }

        if (($fa * $fc) < 0) {
            $b = $c;
            $fb = $fc;
        } else {
            $a = $c;
            $fa = $fc;
        }
    }

    return $c;
}

function evaluar_funcion($funcion_string, $x) {
    $expresion = str_replace('x', '(' . $x . ')', $funcion_string);
    return (float) eval("return $expresion;");
}
