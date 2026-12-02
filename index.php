<?php
/**
 * Página principal del portal Mente Sana CECyTE 01 Oaxaca.
 *
 * @author Kenny Germán López García
 * @author Jonathan Rafael Hernández Miguel
 *
 * @param string $etiquetaInicio Etiqueta o título inicial de portada.
 * @return string Etiqueta formateada sin espacios en los extremos.
 */
// Convención [1. Nombres significativos]: función descriptiva con parámetro tipado
function formatearEtiquetaInicio(string $etiquetaInicio): string
{
    return trim($etiquetaInicio);
}

$titulo_pagina = formatearEtiquetaInicio("Inicio | Mente Sana CECyTE 01 Oaxaca");
$pagina_activa = "inicio";

include 'includes/header.php';
?>
<!-- Convención [2. Indentación]: sangría consistente de 4 espacios por nivel -->
<main class="container">
    <!-- Convención [3. Uso de mayúsculas]: clases en kebab-case -->
    <section class="hero">
        <div>
            <h2>
                Tu bienestar emocional también es parte de tu éxito escolar
            </h2>
            <!-- Convención [4. Longitud de líneas]: párrafo separado en líneas cortas -->
            <p>
                Bienvenido al portal informativo de
                <strong>Salud Mental del CECyTE Plantel 01 Oaxaca</strong>.
                Aquí encontrarás información clara sobre cómo manejar el estrés
                académico, consejos prácticos para cuidar tu mente, videos de
                apoyo y un espacio directo para registrar tu estado de ánimo o
                solicitar orientación educativa.
            </p>
            <div class="hero-actions">
                <a href="ayuda.php" class="btn-primary">
                    Solicitar Ayuda / Registrar Ánimo
                </a>
                <a href="consejos.php" class="btn-secondary">
                    Ver Trucos y Datos Curiosos
                </a>
            </div>
        </div>

        <div class="hero-img">
            <!-- Convención [4. Longitud de líneas]: atributos en líneas separadas -->
            <img
                src="img/hero_calma.svg"
                alt="Ilustración sobre calma y salud mental estudiantil"
            >
        </div>
    </section>

    <section class="breathe-box">
        <h3 class="titulo-seccion">
            Pausa Rápida: Respiración 4 - 4 - 4 - 4
        </h3>
        <p class="descripcion-pausa">
            Si te sientes presionado antes de un examen o entrega, sigue esta
            guía de 16 segundos:
        </p>
        <div id="texto-respiracion" class="breathe-step">
            Presiona el botón para comenzar
        </div>
        <button
            type="button"
            class="btn-secondary"
            onclick="iniciarRespiracion()"
        >
            Iniciar ejercicio de 1 ciclo
        </button>
    </section>

    <h3 class="titulo-seccion titulo-explorar">
        Explora las secciones del portal
    </h3>

    <section class="grid-3">
        <article class="card">
            <h3>1. Consejos y Datos Interesantes</h3>
            <p>
                Aprende qué pasa en tu cerebro cuando duermes poco, cómo aplicar
                la regla de los 2 minutos contra la procrastinación y trucos
                sencillos para bajar la ansiedad.
            </p>
            <a href="consejos.php" class="btn-primary">Ir a Consejos</a>
        </article>

        <article class="card">
            <h3>2. Videos de Apoyo en YouTube</h3>
            <p>
                Selección de videos cortos sobre manejo del estrés escolar,
                técnicas de estudio saludable y cómo cuidar tu salud emocional
                en la preparatoria.
            </p>
            <a href="videos.php" class="btn-primary">Ver Videos</a>
        </article>

        <article class="card">
            <h3>3. Sitio de Ayuda y Registro</h3>
            <p>
                Registra cómo te sientes hoy o solicita una cita con Orientación
                Educativa. Este módulo está conectado en tiempo real a nuestra
                base de datos MySQL.
            </p>
            <a href="ayuda.php" class="btn-primary">Ir a Ayuda y Citas</a>
        </article>
    </section>

    <section class="card">
        <h3>¿Qué es la salud mental?</h3>
        <p>
            La salud mental incluye nuestro bienestar emocional, psicológico y
            social. Afecta la forma en que pensamos, sentimos y actuamos cuando
            enfrentamos la vida diaria, los retos de la preparatoria y la
            convivencia con compañeros y familia. Cuidarla no significa no tener
            problemas, sino contar con herramientas y apoyo para afrontarlos.
        </p>
        <div class="tip-box">
            <strong>Recuerda:</strong>
            Hablar de cómo te sientes con un docente, orientador o familiar es
            un paso saludable y valiente.
        </div>
    </section>
</main>

<script>
/**
 * Guía un ciclo de respiración 4-4-4-4 de 16 segundos en pantalla.
 *
 * @returns {void} No devuelve ningún valor.
 */
// Convención [1. Nombres significativos] y [5. Guía de estilo del lenguaje]: camelCase y espaciado claro
function iniciarRespiracion() {
    const elementoRespiracion = document.getElementById("texto-respiracion");
    if (!elementoRespiracion) {
        return;
    }

    elementoRespiracion.textContent = (
        "1. Inhala profundamente por la nariz (4 segundos)..."
    );

    setTimeout(() => {
        elementoRespiracion.textContent = (
            "2. Mantén el aire suavemente (4 segundos)..."
        );
    }, 4000);

    setTimeout(() => {
        elementoRespiracion.textContent = (
            "3. Exhala despacio por la boca (4 segundos)..."
        );
    }, 8000);

    setTimeout(() => {
        elementoRespiracion.textContent = (
            "4. Descansa antes de volver a inhalar (4 segundos)..."
        );
    }, 12000);

    setTimeout(() => {
        elementoRespiracion.textContent = (
            "Ciclo completado. Puedes repetirlo cuando lo necesites."
        );
    }, 16000);
}
</script>

<?php include 'includes/footer.php'; ?>