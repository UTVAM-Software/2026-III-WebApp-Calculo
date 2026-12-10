// Importa test (crea pruebas) desde la herramienta que ya trae Node.
const test = require('node:test');
// Importa assert, que sirve para comparar lo obtenido contra lo esperado.
const assert = require('node:assert');
// Importa fs para leer archivos.
const fs = require('node:fs');
// Importa path para armar la ruta del archivo.
const path = require('node:path');
// Importa vm, que permite ejecutar código de otro archivo sin modificarlo.
const vm = require('node:vm');

// Lee el texto de src/grafica.js ("../src/" sube una carpeta y entra a src).
const codigo = fs.readFileSync(path.join(__dirname, '..', 'src', 'grafica.js'), 'utf8');
// Ejecuta ese código y se queda con la función graficar (el archivo no la exporta).
const graficar = vm.runInNewContext(codigo + '\n;graficar;');

// Función auxiliar: revisa el nombre del error (porque viene de otro contexto de ejecución).
const errorDeTipo = (nombre) => (e) => e.name === nombre;

// PL-01: intervalo nulo (inicio == fin).
test('PL-01 intervalo nulo (inicio == fin) lanza RangeError', () => {
  // Crear la gráfica con inicio igual a fin debe fallar.
  assert.throws(() => graficar((x) => x, 3, 3), errorDeTipo('RangeError'));
// Cierra la prueba PL-01.
});

// PL-02: intervalo invertido (inicio > fin).
test('PL-02 intervalo invertido (inicio > fin) lanza RangeError', () => {
  // Crear la gráfica con inicio mayor que fin debe fallar.
  assert.throws(() => graficar((x) => x, 5, -5), errorDeTipo('RangeError'));
// Cierra la prueba PL-02.
});

// PL-03: función constante f(x) = 5.
test('PL-03 funcion constante f(x) = 5 abre el rango en mas y menos 1', () => {
  // Tabula la constante 5 entre 0 y 4 en 4 tramos.
  const tabla = graficar(() => 5, 0, 4).tabular(4);
  // Todos los puntos valen 5.
  assert.deepStrictEqual(Array.from(tabla.puntos, (p) => p.y), [5, 5, 5, 5, 5]);
  // Como mínimo y máximo serían iguales, la función los separa: 4 y 6.
  assert.strictEqual(tabla.yMin, 4);
  assert.strictEqual(tabla.yMax, 6);
// Cierra la prueba PL-03.
});

// PL-04: valores de Y extremadamente grandes que desbordan.
test('PL-04 valores de Y enormes que desbordan se marcan como no validos', () => {
  // La función 1e308 * x supera el máximo de JavaScript cuando x es 2 o más.
  const tabla = graficar((x) => 1e308 * x, 0, 4).tabular(4);
  // Solo los dos primeros puntos (x = 0 y x = 1) son válidos.
  assert.deepStrictEqual(Array.from(tabla.puntos, (p) => p.valido), [true, true, false, false, false]);
  // Los puntos desbordados quedan con y = null, para no dibujarlos.
  assert.strictEqual(tabla.puntos[2].y, null);
  // El máximo de la escala es el mayor valor válido: 1e308.
  assert.strictEqual(tabla.yMax, 1e308);
// Cierra la prueba PL-04.
});

// PL-05: función que no produce ningún valor válido.
test('PL-05 funcion sin ningun valor finito lanza Error', () => {
  // Una función que siempre devuelve NaN no puede graficarse en ningún punto.
  const grafica = graficar(() => NaN, 0, 4);
  // Al tabular debe lanzar un error, en lugar de devolver una gráfica vacía.
  assert.throws(() => grafica.tabular(4), errorDeTipo('Error'));
// Cierra la prueba PL-05.
});