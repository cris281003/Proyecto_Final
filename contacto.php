<?php include "header.php"; ?>

<main>

    <!-- Presentación -->
    <section class="presentacion-contacto contenedor">
        <h1>Contáctanos</h1>

        <p>
            ¿Querés formar parte de nuestra causa? En Huellitas San Carlos
            estamos felices de recibir personas que quieran ayudar a nuestros
            animales rescatados.
        </p>
    </section>

    <!-- Formulario de contacto -->
    <section class="formulario-contacto contenedor">

        <h2>¡Queremos conocerte!</h2>

        <p>
            Completá el siguiente formulario y nos pondremos en contacto contigo.
        </p>

        <form action="enviar.php" method="POST" class="formulario">

            <div class="campo">
                <label for="nombre">Nombre completo:</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    placeholder="Escribí tu nombre"
                    required
                >
            </div>

            <div class="campo">
                <label for="correo">Correo electrónico:</label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                    placeholder="ejemplo@correo.com"
                    required
                >
            </div>

            <div class="campo">
                <label for="telefono">Número de teléfono:</label>
                <input
                    type="tel"
                    id="telefono"
                    name="telefono"
                    placeholder="88888888"
                    pattern="[0-9]{8}"
                    minlength="8"
                    maxlength="8"
                    inputmode="numeric"
                    required
                >
            </div>

            <div class="campo">
                <label for="tipo_ayuda">¿Cómo te gustaría ayudar?</label>

                <select id="tipo_ayuda" name="tipo_ayuda" required>
                    <option value="">Seleccioná una opción</option>
                    <option value="Voluntariado">Voluntariado</option>
                    <option value="Adopción">Adopción</option>
                    <option value="Donación">Donación</option>
                    <option value="Hogar temporal">Hogar temporal</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="campo">
                <label for="mensaje">
                    Contanos sobre tu disponibilidad o el motivo de tu solicitud:
                </label>

                <textarea
                    id="mensaje"
                    name="mensaje"
                    rows="5"
                    minlength="20"
                    placeholder="Escribí tu mensaje..."
                    required
                ></textarea>
            </div>

            <button type="submit" class="boton">
                Enviar solicitud
            </button>

        </form>

    </section>

    <!-- Preguntas frecuentes -->
    <section class="preguntas-frecuentes contenedor">

        <h2>Preguntas frecuentes</h2>

        <div class="accordion">

            <div class="item">
                <button class="titulo" type="button">
                    ¿Qué necesito para adoptar una mascota?
                </button>

                <div class="contenido">
                    <p>
                        Necesitás ser una persona responsable, contar con un
                        espacio adecuado y comprometerte a brindarle cariño,
                        alimentación y atención veterinaria al animal.
                    </p>
                </div>
            </div>

            <div class="item">
                <button class="titulo" type="button">
                    ¿Cómo puedo ser voluntario?
                </button>

                <div class="contenido">
                    <p>
                        Podés completar nuestro formulario seleccionando la
                        opción de voluntariado. Nos pondremos en contacto
                        contigo para coordinar tu colaboración.
                    </p>
                </div>
            </div>

            <div class="item">
                <button class="titulo" type="button">
                    ¿Qué tipo de donaciones reciben?
                </button>

                <div class="contenido">
                    <p>
                        Recibimos donaciones económicas, alimento para perros
                        y gatos, artículos de limpieza y otros productos
                        necesarios para el cuidado de los animales.
                    </p>
                </div>
            </div>

            <div class="item">
                <button class="titulo" type="button">
                    ¿Puedo cuidar temporalmente a un animal?
                </button>

                <div class="contenido">
                    <p>
                        ¡Sí! Los hogares temporales ayudan a que los animales
                        rescatados tengan un lugar seguro mientras encuentran
                        una familia definitiva.
                    </p>
                </div>
            </div>

        </div>

    </section>

</main>

<?php include "footer.php"; ?>