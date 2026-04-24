let sucursalActual = "templo";
let diaActual = "todos";

const nombresSucursal = {
    templo: "El Templo",
    mictlan: "Mictl\u00e1n"
};

const nombresDia = {
    todos: "Todos los d\u00edas",
    lunes: "Lunes",
    martes: "Martes",
    miercoles: "Mi\u00e9rcoles",
    jueves: "Jueves",
    viernes: "Viernes",
    sabado: "S\u00e1bado"
};

const horarios = {
    templo: [
        { dia: "lunes", hora: "8:00 AM", clase: "Baile 60 y +", coach: "Uriel" },
        { dia: "lunes", hora: "9:00 AM", clase: "Fitness Dance", coach: "Erik" },
        { dia: "lunes", hora: "10:00 AM", clase: "Yoga", coach: "Tania" },
        { dia: "lunes", hora: "5:00 PM", clase: "Jazz Kids", coach: "" },
        { dia: "lunes", hora: "7:00 PM", clase: "Yoga", coach: "Tania" },
        { dia: "lunes", hora: "8:00 PM", clase: "Crossfit", coach: "Nancy" },
        { dia: "lunes", hora: "9:00 PM", clase: "GAP", coach: "Alan" },

        { dia: "martes", hora: "8:00 AM", clase: "Reprogramaci\u00f3n F\u00edsica", coach: "Jes\u00fas" },
        { dia: "martes", hora: "9:00 AM", clase: "Gl\u00fateo con Step", coach: "Arturo" },
        { dia: "martes", hora: "10:00 AM", clase: "Fitness Dance", coach: "Erik" },
        { dia: "martes", hora: "7:00 PM", clase: "Entren. Fitness para Mujeres", coach: "Nancy" },
        { dia: "martes", hora: "8:00 PM", clase: "Crossfit", coach: "Nancy" },
        { dia: "martes", hora: "9:00 PM", clase: "Gl\u00fateo con Implementos", coach: "Arturo" },

        { dia: "miercoles", hora: "8:00 AM", clase: "Activaci\u00f3n F\u00edsica 60Y+", coach: "Arturo" },
        { dia: "miercoles", hora: "9:00 AM", clase: "GAP", coach: "Arturo" },
        { dia: "miercoles", hora: "10:00 AM", clase: "Yoga", coach: "Tania" },
        { dia: "miercoles", hora: "5:00 PM", clase: "Jazz Kids", coach: "" },
        { dia: "miercoles", hora: "7:00 PM", clase: "Yoga", coach: "Tania" },
        { dia: "miercoles", hora: "8:00 PM", clase: "Crossfit", coach: "Nancy" },
        { dia: "miercoles", hora: "9:00 PM", clase: "GAP", coach: "Alan" },

        { dia: "jueves", hora: "8:00 AM", clase: "Reprogramaci\u00f3n F\u00edsica", coach: "Jes\u00fas" },
        { dia: "jueves", hora: "9:00 AM", clase: "Cl\u00ednica Gl\u00fateo", coach: "Arturo" },
        { dia: "jueves", hora: "10:00 AM", clase: "Fitness Dance", coach: "Erik" },
        { dia: "jueves", hora: "7:00 PM", clase: "Entren. Fitness para Mujeres", coach: "Nancy" },
        { dia: "jueves", hora: "8:00 PM", clase: "Crossfit", coach: "Nancy" },
        { dia: "jueves", hora: "9:00 PM", clase: "Gl\u00fateo con Implementos", coach: "Arturo" },

        { dia: "viernes", hora: "8:00 AM", clase: "Baile 60 y +", coach: "Uriel" },
        { dia: "viernes", hora: "9:00 AM", clase: "Yoga", coach: "Tania" },
        { dia: "viernes", hora: "5:00 PM", clase: "Kids Zone", coach: "" },
        { dia: "viernes", hora: "7:00 PM", clase: "Yoga", coach: "Tania" },
        { dia: "viernes", hora: "8:00 PM", clase: "Crossfit", coach: "Nancy" },
        { dia: "viernes", hora: "9:00 PM", clase: "GAP", coach: "Alan" },

        { dia: "sabado", hora: "8:00 AM", clase: "Zumba", coach: "Uriel" }
    ],
    mictlan: [
        { dia: "lunes", hora: "7:00 AM", clase: "Crossfit", coach: "Aimee" },
        { dia: "lunes", hora: "8:00 AM", clase: "Reprogramaci\u00f3n F\u00edsica", coach: "Jes\u00fas" },
        { dia: "lunes", hora: "9:00 AM", clase: "GAP", coach: "Aimee" },
        { dia: "lunes", hora: "10:00 AM", clase: "Yoga", coach: "Tonatiuth" },
        { dia: "lunes", hora: "7:00 PM", clase: "Baile Fitness", coach: "Alan" },
        { dia: "lunes", hora: "8:00 PM", clase: "Tabata", coach: "Mireya" },

        { dia: "martes", hora: "7:00 AM", clase: "Box", coach: "Jael" },
        { dia: "martes", hora: "8:00 AM", clase: "Baile 60 y +", coach: "Alex" },
        { dia: "martes", hora: "9:00 AM", clase: "Fitness para Mujeres", coach: "Aimee" },
        { dia: "martes", hora: "7:00 PM", clase: "Yoga", coach: "Tonatiuth" },
        { dia: "martes", hora: "8:00 PM", clase: "Crossfit", coach: "Aimee" },
        { dia: "martes", hora: "9:00 PM", clase: "Box", coach: "Daniel" },

        { dia: "miercoles", hora: "7:00 AM", clase: "Crossfit", coach: "Aimee" },
        { dia: "miercoles", hora: "8:00 AM", clase: "Reprogramaci\u00f3n F\u00edsica", coach: "Jes\u00fas" },
        { dia: "miercoles", hora: "9:00 AM", clase: "Step", coach: "Irasema" },
        { dia: "miercoles", hora: "10:00 AM", clase: "Yoga", coach: "Tonatiuth" },
        { dia: "miercoles", hora: "7:00 PM", clase: "Pilates", coach: "Mireya" },
        { dia: "miercoles", hora: "8:00 PM", clase: "Tabata", coach: "Mireya" },
        { dia: "miercoles", hora: "9:00 PM", clase: "Twerk", coach: "Melannie" },

        { dia: "jueves", hora: "7:00 AM", clase: "Box", coach: "Jael" },
        { dia: "jueves", hora: "8:00 AM", clase: "Baile 60 y +", coach: "Alex" },
        { dia: "jueves", hora: "9:00 AM", clase: "Fitness para Mujeres", coach: "Aimee" },
        { dia: "jueves", hora: "7:00 PM", clase: "Yoga", coach: "Tonatiuth" },
        { dia: "jueves", hora: "8:00 PM", clase: "Crossfit", coach: "Aimee" },
        { dia: "jueves", hora: "9:00 PM", clase: "Box", coach: "Daniel" },

        { dia: "viernes", hora: "7:00 AM", clase: "Crossfit", coach: "Aimee" },
        { dia: "viernes", hora: "7:00 PM", clase: "Strong", coach: "Mireya" },
        { dia: "viernes", hora: "8:00 PM", clase: "GAP", coach: "Mireya" },

        { dia: "sabado", hora: "7:00 AM", clase: "Yoga", coach: "Tonatiuth" },
        { dia: "sabado", hora: "8:00 AM", clase: "Baile Fitness", coach: "Alan" },
        { dia: "sabado", hora: "9:00 AM", clase: "Box", coach: "Daniel" }
    ]
};

function actualizarResumen(clases) {
    const branchName = document.getElementById("scheduleBranchName");
    const dayName = document.getElementById("scheduleDayName");
    const count = document.getElementById("scheduleCount");

    if (branchName) {
        branchName.textContent = nombresSucursal[sucursalActual];
    }

    if (dayName) {
        dayName.textContent = nombresDia[diaActual];
    }

    if (count) {
        count.textContent = String(clases.length);
    }
}

function renderSchedule() {
    const scheduleList = document.getElementById("scheduleList");

    if (!scheduleList) {
        return;
    }

    const clases = horarios[sucursalActual].filter((item) => diaActual === "todos" || item.dia === diaActual);
    actualizarResumen(clases);

    if (clases.length === 0) {
        scheduleList.innerHTML = '<p class="schedule-empty">No hay clases registradas para este filtro.</p>';
        return;
    }

    scheduleList.innerHTML = clases.map((item) => `
        <article class="schedule-item">
            <span class="schedule-day">${nombresDia[item.dia]}</span>
            <strong class="schedule-time">${item.hora}</strong>
            <span class="schedule-class">${item.clase}</span>
            <span class="schedule-coach"><span>Coach:</span> ${item.coach || "Por confirmar"}</span>
        </article>
    `).join("");
}

document.querySelectorAll(".tab-btn").forEach((button) => {
    button.addEventListener("click", () => {
        sucursalActual = button.dataset.sucursal;
        document.querySelectorAll(".tab-btn").forEach((btn) => btn.classList.remove("active"));
        button.classList.add("active");
        renderSchedule();
    });
});

document.querySelectorAll(".day-btn").forEach((button) => {
    button.addEventListener("click", () => {
        diaActual = button.dataset.dia;
        document.querySelectorAll(".day-btn").forEach((btn) => btn.classList.remove("active"));
        button.classList.add("active");
        renderSchedule();
    });
});

renderSchedule();

const carouselSlides = Array.from(document.querySelectorAll(".hero-slide"));
const carouselDots = Array.from(document.querySelectorAll(".hero-dot"));
const carouselPrev = document.getElementById("heroPrev");
const carouselNext = document.getElementById("heroNext");
let carouselIndex = 0;
let carouselInterval = null;

function setCarouselSlide(index) {
    if (carouselSlides.length === 0) {
        return;
    }

    carouselIndex = (index + carouselSlides.length) % carouselSlides.length;

    carouselSlides.forEach((slide, slideIndex) => {
        slide.classList.toggle("is-active", slideIndex === carouselIndex);
    });

    carouselDots.forEach((dot, dotIndex) => {
        dot.classList.toggle("is-active", dotIndex === carouselIndex);
    });
}

function startCarousel() {
    if (carouselSlides.length <= 1) {
        return;
    }

    if (carouselInterval) {
        clearInterval(carouselInterval);
    }

    carouselInterval = setInterval(() => {
        setCarouselSlide(carouselIndex + 1);
    }, 4000);
}

if (carouselSlides.length > 0) {
    carouselDots.forEach((dot) => {
        dot.addEventListener("click", () => {
            setCarouselSlide(Number(dot.dataset.slide));
            startCarousel();
        });
    });

    if (carouselPrev) {
        carouselPrev.addEventListener("click", () => {
            setCarouselSlide(carouselIndex - 1);
            startCarousel();
        });
    }

    if (carouselNext) {
        carouselNext.addEventListener("click", () => {
            setCarouselSlide(carouselIndex + 1);
            startCarousel();
        });
    }

    setCarouselSlide(0);
    startCarousel();
}
