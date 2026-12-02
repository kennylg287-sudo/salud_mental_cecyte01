<?php
/**
 * Sección de videos educativos sobre salud mental y manejo del estrés.
 *
 * @author Kenny Germán López García
 * @author Jonathan Rafael Hernández Miguel
 *
 * @param string $encabezadoVideo Encabezado de la sección de videos.
 * @return string Encabezado sin espacios sobrantes.
 */
// Convención [1. Nombres significativos]: función descriptiva con parámetro tipado
function limpiarEncabezadoVideo(string $encabezadoVideo): string
{
    return trim($encabezadoVideo);
}

$titulo_pagina = limpiarEncabezadoVideo("Videos de Apoyo | Mente Sana CECyTE 01");
$pagina_activa = "videos";

include 'includes/header.php';
?>
<!-- Convención [2. Indentación]: sangría consistente de 4 espacios por nivel -->
<main class="container">
    <div class="back-bar">
        <a href="index.php" class="btn-back">
            &larr; Volver a la Página Principal
        </a>
    </div>

    <!-- Convención [3. Uso de mayúsculas]: clases en kebab-case -->
    <section class="card card-intro-videos">
        <h3>
            Videos educativos en español sobre Salud Mental y Estrés
        </h3>
        <!-- Convención [4. Longitud de líneas]: párrafo dividido en líneas cortas -->
        <p>
            Aquí tienes videos en español sobre qué es la salud mental, cómo
            cuidarla y cómo manejar el estrés en la etapa estudiantil. Si en
            algún navegador YouTube restringe la reproducción directa dentro de la
            página, puedes abrir los enlaces en español directamente.
        </p>
    </section>

    <section class="grid-2">
        <article class="card">
            <h3>1. ¿Qué es la salud mental y cómo podemos cuidarla?</h3>

            <div class="video-frame">
                <!-- Convención [4. Longitud de líneas]: atributos acomodados verticalmente -->
                <iframe
                    src="https://www.youtube.com/embed/owr6b1WxWHM"
                    title="Qué es la salud mental y cómo podemos cuidarla"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    loading="lazy"
                ></iframe>
            </div>

            <p>
                Video en español sobre la importancia del bienestar emocional, el
                cuidado diario y cómo pedir apoyo cuando se necesita.
            </p>

            <a
                href="https://www.youtube.com/watch?v=owr6b1WxWHM"
                target="_blank"
                rel="noopener"
                class="btn-secondary"
            >
                Abrir video en español en YouTube
            </a>
        </article>

        <article class="card">
            <h3>2. Salud mental en jóvenes y manejo del estrés</h3>

            <div class="video-frame">
                <iframe
                    src="https://www.youtube.com/embed/gpqIZRj7dyQ"
                    title="La salud mental en jóvenes"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    loading="lazy"
                ></iframe>
            </div>

            <p>
                Conversación en español dirigida a jóvenes sobre emociones,
                presión cotidiana y cuidado de la salud mental.
            </p>

            <a
                href="https://www.youtube.com/watch?v=gpqIZRj7dyQ"
                target="_blank"
                rel="noopener"
                class="btn-secondary"
            >
                Abrir video en español en YouTube
            </a>
        </article>
    </section>
</main>

<?php include 'includes/footer.php'; ?>