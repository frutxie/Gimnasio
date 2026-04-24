function generarRutina() {
  let nivel = document.getElementById("nivel")?.value;
  let objetivo = document.getElementById("objetivo")?.value;
  let dias = parseInt(document.getElementById("dias")?.value);

  if (!nivel || !objetivo || !dias) {
    mostrarError("⚠️ Completa todos los datos");
    return;
  }

  let rutina = obtenerSplit(dias);
  let resultadoHTML = `<h3>🔥 Tu rutina personalizada</h3>`;

  rutina.forEach((dia, index) => {
    resultadoHTML += `<div class="card">
      <h4>Día ${index + 1} - ${dia}</h4>
      ${generarEjercicios(dia, nivel, objetivo)}
    </div>`;
  });

  document.getElementById("rutinaResultado").innerHTML = resultadoHTML;

  // 🔥 GUARDAR EN BD
  fetch("guardar_rutina.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `nivel=${nivel}&objetivo=${objetivo}&dias=${dias}`
  });
}

function obtenerSplit(dias) {
  if (dias === 3) return ["Full Body", "Full Body", "Full Body"];
  if (dias === 4) return ["Push", "Pull", "Pierna", "Full Body"];
  if (dias === 5) return ["Push", "Pull", "Pierna", "Upper", "Lower"];
  if (dias === 6) return ["Push", "Pull", "Pierna", "Push", "Pull", "Pierna"];
  return [];
}

function generarEjercicios(tipo, nivel, objetivo) {
  const ejercicios = {
    Push: ["Press banca", "Press inclinado", "Fondos", "Elevaciones laterales", "Tríceps"],
    Pull: ["Dominadas", "Remo", "Face pull", "Curl bíceps", "Curl martillo"],
    Pierna: ["Sentadilla", "Prensa", "Peso muerto", "Femoral", "Pantorrilla"],
    "Full Body": ["Sentadilla", "Press banca", "Dominadas", "Peso muerto", "Abs"],
    Upper: ["Press banca", "Dominadas", "Remo", "Bíceps", "Tríceps"],
    Lower: ["Sentadilla", "Prensa", "Peso muerto", "Femoral", "Pantorrilla"]
  };

  let sets = nivel === "principiante" ? "3x10" :
             nivel === "intermedio" ? "4x10" : "5x8";

  let intensidad = objetivo === "definir" ? "🔥 descanso corto" :
                   objetivo === "volumen" ? "💪 peso alto" :
                   "⚖️ moderado";

  let html = "<ul>";
  ejercicios[tipo].forEach(ej => {
    html += `<li>${ej} - ${sets} (${intensidad})</li>`;
  });
  html += "</ul>";

  return html;
}

function mostrarError(msg) {
  document.getElementById("rutinaResultado").innerHTML =
    `<div class="error">${msg}</div>`;
}