class TabuladorFuncion {
  #funcionAGraficar;
  #inicio;
  #fin;

  constructor(funcionAGraficar, inicio, fin) {
    this.#validarEntradas(funcionAGraficar, inicio, fin);
    this.#funcionAGraficar = funcionAGraficar;
    this.#inicio = inicio;
    this.#fin = fin;
  }

  #validarEntradas(funcionAGraficar, inicio, fin) {
    if (typeof funcionAGraficar !== "function") {
      throw new TypeError("El parámetro funcion_a_graficar debe ser una función válida.");
    }

    if (!Number.isFinite(inicio) || !Number.isFinite(fin)) {
      throw new TypeError("Los límites inicio y fin deben ser números reales finitos.");
    }

    if (inicio >= fin) {
      throw new RangeError("El límite inicio debe ser estrictamente menor que fin.");
    }
  }

  #evaluarPunto(x) {
    try {
      const y = this.#funcionAGraficar(x);
      return Number.isFinite(y) ? y : null;
    } catch {
      return null;
    }
  }

  tabular(cantidadMuestras) {
    if (!Number.isInteger(cantidadMuestras) || cantidadMuestras <= 0) {
      throw new RangeError("La cantidad de muestras debe ser un entero positivo.");
    }

    const paso = (this.#fin - this.#inicio) / cantidadMuestras;
    const puntos = [];
    let yMin = Infinity;
    let yMax = -Infinity;
    let hayPuntosValidos = false;

    for (let i = 0; i <= cantidadMuestras; i++) {
      const x = this.#inicio + i * paso;
      const y = this.#evaluarPunto(x);
      const valido = y !== null;

      puntos.push({ x, y, valido });

      if (valido) {
        hayPuntosValidos = true;
        if (y < yMin) yMin = y;
        if (y > yMax) yMax = y;
      }
    }

    if (!hayPuntosValidos) {
      throw new Error("La función no generó valores reales finitos en el intervalo.");
    }

    if (yMin === yMax) {
      yMin -= 1;
      yMax += 1;
    }

    return {
      puntos,
      inicio: this.#inicio,
      fin: this.#fin,
      yMin,
      yMax,
    };
  }
}

let graficar = (funcion_a_graficar, inicio, fin) => {
  const tabulador = new TabuladorFuncion(funcion_a_graficar, inicio, fin);
  return tabulador;
};
