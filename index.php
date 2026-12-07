<?php
$operacion = $_POST['operacion'] ?? '';
$errores = [];

function validarFuncion($funcion) {
    if (!is_string($funcion)) {
        return false;
    }
    $funcion = trim($funcion);
    if ($funcion == '' || strlen($funcion) > 200) {
        return false;
    }
    if (!preg_match('/^[0-9a-zA-Z+\-*\/^().,\s]+$/', $funcion)) {
        return false;
    }
    preg_match_all('/[a-zA-Z]+/', $funcion, $palabras);
    $permitidas = [
        'x', 'sin', 'cos', 'tan', 'sqrt',
        'log', 'ln', 'exp', 'abs', 'pi', 'e'
    ];
    foreach ($palabras[0] as $palabra) {
        if (!in_array(strtolower($palabra), $permitidas, true)) {
            return false;
        }
    }
    return true;
}

function validarNumero($valor) {
    if (!is_scalar($valor) || !is_numeric($valor)) {
        return false;
    }
    $numero = (float)$valor;
    return is_finite($numero);
}

function valorAnterior($campo) {
    $valor = $_POST[$campo] ?? '';
    return htmlspecialchars(is_scalar($valor) ? (string)$valor : '', ENT_QUOTES, 'UTF-8');
}

$operacionesPermitidas = ['integrales', 'derivadas', 'raiz', 'graficas'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['calcular'])) {
    if (!in_array($operacion, $operacionesPermitidas, true)) {
        $errores[] = 'Seleccione una operación válida.';
    } else {
        if (!validarFuncion($_POST['funcion'] ?? '')) {
            $errores[] = 'La función contiene caracteres no permitidos.';
        }
        if (!validarNumero($_POST['inicio'] ?? null)) {
            $errores[] = 'El inicio debe ser un número válido.';
        }
        if (!validarNumero($_POST['fin'] ?? null)) {
            $errores[] = 'El fin debe ser un número válido.';
        }
        if (
            validarNumero($_POST['inicio'] ?? null) &&
            validarNumero($_POST['fin'] ?? null) &&
            (float)$_POST['inicio'] > (float)$_POST['fin']
        ) {
            $errores[] = 'El inicio no puede ser mayor que el fin.';
        }
        if ($operacion == 'derivadas' && isset($_POST['punto']) && $_POST['punto'] !== '') {
            if (!validarNumero($_POST['punto'])) {
                $errores[] = 'El punto debe ser un número válido.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Calculadora de varias variables</title>
</head>
<body>
    <header>
        <h1>Calculadora de varias variables</h1>
    </header>
    <main>
        <?php if (!empty($errores)): ?>
        <div class="errores">
            <?php foreach ($errores as $error): ?>
                <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <h2>Seleccione una operación:</h2>
        <div class="operaciones">
            <button type="button" data-operacion="integrales">Integrales</button>
            <button type="button" data-operacion="derivadas">Derivadas</button>
            <button type="button" data-operacion="raiz">Raíz</button>
            <button type="button" data-operacion="graficas">Gráficas</button>
        </div>

        <section>
            <h2>Parámetros de la operación</h2>
            <form method="POST" id="formulario">
                <input type="hidden" name="operacion" id="operacion" value="<?php echo htmlspecialchars(in_array($operacion, $operacionesPermitidas, true) ? $operacion : '', ENT_QUOTES, 'UTF-8'); ?>">

                <label for="funcion">Ingrese la función:</label>
                <input type="text" id="funcion" name="funcion" placeholder="Ejemplo: x^2" value="<?php echo valorAnterior('funcion'); ?>" required>
                <br>
                <label for="inicio">Ingrese el inicio:</label>
                <input type="text" id="inicio" name="inicio" value="<?php echo valorAnterior('inicio'); ?>" required>
                <br>
                <label for="fin">Ingrese el fin:</label>
                <input type="text" id="fin" name="fin" value="<?php echo valorAnterior('fin'); ?>" required>
                <br>
                <label for="punto">Ingrese el punto:</label>
                <input type="text" id="punto" name="punto" value="<?php echo valorAnterior('punto'); ?>" disabled>
                <br>
                <input type="submit" name="calcular" value="Calcular">
            </form>

            <p>Resultado: </p>

            <div id="contenedor-grafica" hidden>
                <h3>Gráfica de la función</h3>
                <p>Aquí se mostrará la gráfica.</p>
            </div>
        </section>

        <form method="POST">
            <button type="submit" name="operacion" value="">Volver al menú</button>
        </form>
    </main>
    <!-- <footer> <h2>Calculo de varias variables</h2></footer> -->

    <script>
        const botones = document.querySelectorAll('.operaciones button');
        const campoOperacion = document.getElementById('operacion');
        const campoPunto = document.getElementById('punto');
        const contenedorGrafica = document.getElementById('contenedor-grafica');

        function seleccionarOperacion(operacion) {
            campoOperacion.value = operacion;

            botones.forEach(function(boton) {
                boton.classList.toggle('seleccionada', boton.dataset.operacion == operacion);
            });

            campoPunto.disabled = operacion != 'derivadas';
            contenedorGrafica.hidden = operacion != 'graficas';
        }

        botones.forEach(function(boton) {
            boton.addEventListener('click', function() {
                seleccionarOperacion(boton.dataset.operacion);
            });
        });

        if (campoOperacion.value != '') {
            seleccionarOperacion(campoOperacion.value);
        }
    </script>
</body>
</html>