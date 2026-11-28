<?php include "header.php"; ?>

<main>

    <!-- Portada -->

    <section class="portada contenedor">

        <div class="portada-contenido">

            <h1>Huellitas San Carlos</h1>

            <h2>Una segunda oportunidad para quienes no tienen voz.</h2>

            <p>
                Trabajamos para rescatar, proteger y encontrar
                hogares responsables para perros y gatos que
                han sido abandonados o se encuentran en situación
                de vulnerabilidad.
            </p>

            <a href="contacto.php" class="boton">
                Quiero ayudar
            </a>

        </div>

        <div class="portada-imagen">

            <img src="./img/imagenperro1.jpg"
                alt="Perro rescatado esperando una familia">

        </div>

    </section>


    <!-- Problemática -->

    <section class="problematica contenedor">

        <h2>Una realidad que necesita nuestra ayuda</h2>

        <p>
            Muchos animales en San Carlos viven en las calles,
            expuestos al hambre, enfermedades, maltrato y abandono.
            En Huellitas San Carlos creemos que cada animal merece
            una vida digna, atención y una familia que lo quiera.
        </p>

        <p>
            Por eso trabajamos para brindarles protección,
            cuidados y nuevas oportunidades mediante el rescate,
            la adopción responsable y la colaboración de personas
            comprometidas con esta causa.
        </p>

    </section>


    <!-- Historias -->

    <section class="galeria contenedor">

        <h2>Historias que merecen un final feliz</h2>

        <p>
            Cada rescate representa una nueva oportunidad.
            Conoce algunos de nuestros pequeños protagonistas.
        </p>

        <div class="carrusel">

            <div class="carrusel-contenido" id="carruselContenido">

                <div class="carrusel-item">

                    <img src="./img/imagenrescate1.jpg"
                        alt="Perro rescatado">

                    <h3>Una nueva oportunidad</h3>

                    <p>
                        Después de vivir en las calles,
                        ahora espera encontrar una familia.
                    </p>

                </div>


                <div class="carrusel-item">

                    <img src="./img/imagenrescate2.jpg"
                        alt="Gato rescatado">

                    <h3>Un hogar lleno de amor</h3>

                    <p>
                        Los animales rescatados merecen
                        cariño, protección y una segunda oportunidad.
                    </p>

                </div>


                <div class="carrusel-item">

                    <img src="./img/imagenrescate3.jpg"
                        alt="Perro y voluntario">

                    <h3>Juntos podemos ayudar</h3>

                    <p>
                        Cada persona que colabora puede
                        cambiar la vida de un animal.
                    </p>

                </div>

            </div>

            <button type="button" class="carrusel-anterior"
                    id="anterior">
                &#10094;
            </button>

            <button type="button" class="carrusel-siguiente"
                    id="siguiente">
                &#10095;
            </button>

        </div>

    </section>


    <!-- Invitación a colaborar -->

    <section class="invitacion contenedor">

        <h2>¡Tú también puedes ser parte del cambio!</h2>

        <p>
            No necesitas tener un refugio para salvar una vida.
            Puedes ayudar mediante una adopción, donaciones,
            ofreciendo tu tiempo como voluntario o brindando
            un hogar temporal.
        </p>

        <a href="servicios.php" class="boton">
            Descubre cómo ayudar
        </a>

    </section>

</main>

<?php include "footer.php"; ?>