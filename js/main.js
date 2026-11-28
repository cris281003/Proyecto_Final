// ==========================================
// 1. MENÚ HAMBURGUESA
// ==========================================

document.addEventListener("DOMContentLoaded", function () {

    const btnMenu = document.querySelector("#btnMenu");
    const menu = document.querySelector("#menu");

    if (btnMenu && menu) {

        btnMenu.addEventListener("click", function () {

            menu.classList.toggle("abierto");

            const abierto = menu.classList.contains("abierto");

            btnMenu.setAttribute("aria-expanded", abierto);

            btnMenu.classList.toggle("activo");

        });

        const enlaces = menu.querySelectorAll("a");

        enlaces.forEach(function (enlace) {

            enlace.addEventListener("click", function () {

                menu.classList.remove("abierto");
                btnMenu.classList.remove("activo");

                btnMenu.setAttribute("aria-expanded", "false");

            });

        });

    }

});

// ==========================================
// 2. ACORDEÓN DE PREGUNTAS FRECUENTES
// ==========================================

const preguntas = document.querySelectorAll(".titulo");

preguntas.forEach(function (pregunta) {

    pregunta.addEventListener("click", function () {

        const contenido = pregunta.nextElementSibling;

        contenido.classList.toggle("abierto");

    });

});


// ==========================================
// 3. TARJETAS DE SERVICIOS
// ==========================================

const contenedor = document.querySelector("#cards");

const servicios = [

    {
        titulo: "Adopción de perros",
        descripcion: "Dale un hogar lleno de amor a un perro que necesita una familia.",
        img: "./img/perroadopcion.jpg"
    },

    {
        titulo: "Adopción de gatos",
        descripcion: "Conoce nuestros gatos rescatados y encuentra a tu nuevo compañero.",
        img: "./img/gatoadopcion.jpg"
    },

    {
        titulo: "Voluntariado",
        descripcion: "Dedica parte de tu tiempo a colaborar con el cuidado de nuestros animales.",
        img: "./img/voluntariado.jpg"
    },

    {
        titulo: "Donaciones económicas",
        descripcion: "Tu aporte nos permite cubrir gastos veterinarios y necesidades del refugio.",
        img: "./img/donaciones.jpeg"
    },

    {
        titulo: "Donaciones de alimentos",
        descripcion: "Colabora con alimento para nuestros perros y gatos rescatados.",
        img: "./img/alimentos.jpg"
    },

    {
        titulo: "Hogares temporales",
        descripcion: "Ofrece un espacio seguro mientras nuestros animales encuentran una familia definitiva.",
        img: "./img/hogartemporal.jpg"
    }

];

if (contenedor) {

    servicios.forEach(function (servicio) {

        const tarjeta = document.createElement("article");

        tarjeta.classList.add("tarjeta");

        tarjeta.innerHTML = `

            <img src="${servicio.img}" alt="${servicio.titulo}">

            <h3>${servicio.titulo}</h3>

            <p>${servicio.descripcion}</p>

            <a href="contacto.php" class="boton">
                Quiero colaborar
            </a>

        `;

        contenedor.appendChild(tarjeta);

    });

}


// ==========================================
// 4. CARRUSEL DE IMÁGENES
// ==========================================

const elementosCarrusel = document.querySelectorAll(".carrusel-item");

const botonAnterior = document.querySelector("#anterior");

const botonSiguiente = document.querySelector("#siguiente");

let indiceActual = 0;

function mostrarImagen(indice) {

    elementosCarrusel.forEach(function (elemento) {

        elemento.classList.remove("activo");

    });

    elementosCarrusel[indice].classList.add("activo");

}

if (elementosCarrusel.length > 0) {

    mostrarImagen(indiceActual);

    if (botonSiguiente) {

        botonSiguiente.addEventListener("click", function () {

            indiceActual++;

            if (indiceActual >= elementosCarrusel.length) {

                indiceActual = 0;

            }

            mostrarImagen(indiceActual);

        });

    }

    if (botonAnterior) {

        botonAnterior.addEventListener("click", function () {

            indiceActual--;

            if (indiceActual < 0) {

                indiceActual = elementosCarrusel.length - 1;

            }

            mostrarImagen(indiceActual);

        });

    }

}


// ==========================================
// 5. INTERSECTION OBSERVER
// ==========================================

const contadores = document.querySelectorAll(".contador");

if (contadores.length > 0 && "IntersectionObserver" in window) {

    const observador = new IntersectionObserver(function (entradas, observador) {

        entradas.forEach(function (entrada) {

            if (entrada.isIntersecting) {

                const elemento = entrada.target;

                const cantidadFinal = parseInt(elemento.dataset.valor);

                let cantidadActual = 0;

                const incremento = Math.ceil(cantidadFinal / 50);

                const intervalo = setInterval(function () {

                    cantidadActual += incremento;

                    if (cantidadActual >= cantidadFinal) {

                        cantidadActual = cantidadFinal;

                        clearInterval(intervalo);

                    }

                    elemento.textContent = cantidadActual + "+";

                }, 30);

                observador.unobserve(elemento);

            }

        });

    });

    contadores.forEach(function (contador) {

        observador.observe(contador);

    });

}