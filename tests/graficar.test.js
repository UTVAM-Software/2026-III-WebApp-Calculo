// Importa test (crea pruebas) desde la herramienta que ya trae Node, sin instalar nada.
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

// Margen de error aceptado para comparar decimales.
const TOLERANCIA = 1e-9;
// Función auxiliar: dice si dos números son casi iguales.
const casiIgual = (a, b) => Math.abs(a - b) < TOLERANCIA;

// CP-01: recta con pendiente positiva y = 2x + 1.
test('CP-01 recta con pendiente positiva', () => {
  // Crea la gráfica de la recta entre 0 y 4 y la tabula en 4 tramos.
  const tabla = graficar((x) => 2 * x + 1, 0, 4).tabular(4);
  // Los puntos y esperados, calculados a mano.
  assert.deepStrictEqual(Array.from(tabla.puntos, (p) => p.y), [1, 3, 5, 7, 9]);
  // El valor más bajo debe ser 1 y el más alto 9 (la recta sube).
  assert.strictEqual(tabla.yMin, 1);
  assert.strictEqual(tabla.yMax, 9);
// Cierra la prueba CP-01.
});

// CP-02: parábola centrada en el origen y = x^2.
test('CP-02 parabola centrada en el origen', () => {
  // Tabula x^2 entre -2 y 2 en 4 tramos.
  const tabla = graficar((x) => x ** 2, -2, 2).tabular(4);
  // Valores esperados: simétricos, con el punto más bajo en el origen.
  assert.deepStrictEqual(Array.from(tabla.puntos, (p) => p.y), [4, 1, 0, 1, 4]);
  // El mínimo es 0 (el vértice toca el origen) y el máximo es 4.
  assert.strictEqual(tabla.yMin, 0);
  assert.strictEqual(tabla.yMax, 4);
// Cierra la prueba CP-02.
});

// CP-03: polinomio cúbico y = x^3.
test('CP-03 polinomio cubico', () => {
  // Tabula x^3 entre -2 y 2 en 4 tramos.
  const tabla = graficar((x) => x ** 3, -2, 2).tabular(4);
  // Valores esperados: negativos a la izquierda, 0 en el centro, positivos a la derecha.
  assert.deepStrictEqual(Array.from(tabla.puntos, (p) => p.y), [-8, -1, 0, 1, 8]);
  // Mínimo -8 y máximo 8.
  assert.strictEqual(tabla.yMin, -8);
  assert.strictEqual(tabla.yMax, 8);
// Cierra la prueba CP-03.
});

// CP-04: intervalo asimétrico [-2, 10] con y = x.
test('CP-04 intervalo asimetrico [-2, 10]', () => {
  // Tabula y = x entre -2 y 10 en 12 tramos (cada tramo mide 1).
  const tabla = graficar((x) => x, -2, 10).tabular(12);
  // 12 tramos generan 13 puntos.
  assert.strictEqual(tabla.puntos.length, 13);
  // La tabla guarda los límites del intervalo.
  assert.strictEqual(tabla.inicio, -2);
  assert.strictEqual(tabla.fin, 10);
  // El primer punto está en x = -2 y el último en x = 10.
  assert.strictEqual(tabla.puntos[0].x, -2);
  assert.strictEqual(tabla.puntos[12].x, 10);
  // Como y = x, el mínimo es -2 y el máximo 10.
  assert.strictEqual(tabla.yMin, -2);
  assert.strictEqual(tabla.yMax, 10);
// Cierra la prueba CP-04.
});

// CP-05: función seno entre 0 y pi.
test('CP-05 seno entre 0 y pi', () => {
  // Tabula sin(x) entre 0 y pi en 2 tramos (puntos en 0, pi/2 y pi).
  const tabla = graficar(Math.sin, 0, Math.PI).tabular(2);
  // En 0 el seno vale 0.
  assert.ok(casiIgual(tabla.puntos[0].y, 0));
  // En pi/2 el seno vale 1 (la cresta de la curva).
  assert.ok(casiIgual(tabla.puntos[1].y, 1));
  // En pi el seno vuelve a ser casi 0.
  assert.ok(casiIgual(tabla.puntos[2].y, 0));
  // El máximo de la gráfica es 1.
  assert.ok(casiIgual(tabla.yMax, 1));
// Cierra la prueba CP-05.
});