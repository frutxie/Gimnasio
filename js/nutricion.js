function obtenerDatos() {
  let peso = parseFloat(document.getElementById("peso")?.value);
  let altura = parseFloat(document.getElementById("altura")?.value);
  let edad = parseFloat(document.getElementById("edad")?.value);
  let genero = document.getElementById("genero")?.value;
  let objetivo = document.getElementById("objetivo")?.value;

  if (!peso || !altura || !edad || !genero) {
    mostrarError("⚠️ Completa todos los datos");
    return null;
  }

  return { peso, altura, edad, genero, objetivo };
}

function calcularTMB(peso, altura, edad, genero) {
  return genero === "hombre"
    ? 10 * peso + 6.25 * altura - 5 * edad + 5
    : 10 * peso + 6.25 * altura - 5 * edad - 161;
}

function calcularPlan() {
  let datos = obtenerDatos();
  if (!datos) return;

  let { peso, altura, edad, genero, objetivo } = datos;

  let tmb = calcularTMB(peso, altura, edad, genero);
  let calorias = tmb * 1.55;

  if (objetivo === "definir") calorias -= 400;
  if (objetivo === "volumen") calorias += 400;

  let proteina = peso * 2;
  let grasa = peso * 1;
  let carbs = (calorias - (proteina * 4 + grasa * 9)) / 4;

  mostrarResultado(calorias, proteina, grasa, carbs, objetivo);
}

function mostrarResultado(calorias, proteina, grasa, carbs, objetivo) {
  let resultado = document.getElementById("resultado");

  resultado.innerHTML = `
    <div class="card fade">
      <h3>🔥 Tu Plan Nutricional</h3>
      <div class="grid">
        <div><span>Calorías</span><h2>${Math.round(calorias)}</h2></div>
        <div><span>Proteína</span><h2>${Math.round(proteina)}g</h2></div>
        <div><span>Grasas</span><h2>${Math.round(grasa)}g</h2></div>
        <div><span>Carbs</span><h2>${Math.round(carbs)}g</h2></div>
      </div>
      <p class="tip">${generarConsejo(objetivo)}</p>
    </div>
  `;
}

function generarConsejo(objetivo) {
  if (objetivo === "definir") {
    return "🔥 Mantén déficit calórico, entrena fuerte y agrega cardio.";
  }
  if (objetivo === "volumen") {
    return "💪 Superávit limpio, enfócate en fuerza y progresión.";
  }
  return "⚖️ Mantén equilibrio entre dieta y entrenamiento.";
}

function generarPlanIA() {
  let datos = obtenerDatos();
  if (!datos) return;

  let { peso, altura, edad, genero, objetivo } = datos;

  let tmb = calcularTMB(peso, altura, edad, genero);
  let calorias = tmb * 1.55;

  if (objetivo === "definir") calorias -= 400;
  if (objetivo === "volumen") calorias += 400;

  let plan = generarComidas(objetivo);

  document.getElementById("planIA").innerHTML = `
    <div class="card fade">
      <h3>🧠 Plan Inteligente</h3>
      ${plan}
    </div>
  `;
}

function generarComidas(objetivo) {
  let opciones = {
    proteinas: ["pollo", "atún", "huevos", "carne magra", "salmón"],
    carbs: ["arroz", "pasta", "avena", "papas", "pan integral"],
    grasas: ["aguacate", "nueces", "almendras", "aceite de oliva"]
  };

  function random(arr) {
    return arr[Math.floor(Math.random() * arr.length)];
  }

  return `
    <h4>🍳 Desayuno</h4>
    <p>${random(opciones.proteinas)} + ${random(opciones.carbs)}</p>

    <h4>🍗 Comida</h4>
    <p>${random(opciones.proteinas)} + ${random(opciones.carbs)} + ${random(opciones.grasas)}</p>

    <h4>🥩 Cena</h4>
    <p>${random(opciones.proteinas)} + verduras</p>

    <p class="tip">${generarConsejo(objetivo)}</p>
  `;
}

function mostrarError(msg) {
  document.getElementById("resultado").innerHTML = `
    <div class="error">${msg}</div>
  `;
}