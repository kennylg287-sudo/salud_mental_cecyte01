<?php
/**
 * Sección de consejos, hábitos saludables y datos sobre salud mental.
 *
 * @author Kenny Germán López García
 * @author Jonathan Rafael Hernández Miguel
 *
 * @param string $textoConsejo Texto de consejo o dato a normalizar.
 * @return string Texto sin espacios innecesarios en los extremos.
 */
// Convención [1. Nombres significativos]: función descriptiva para textos
function normalizarTextoConsejo(string $textoConsejo): string
{
    return trim($textoConsejo);
}

$titulo_pagina = normalizarTextoConsejo("Consejos y Datos | Mente Sana CECyTE 01");
$pagina_activa = "consejos";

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
    <section class="hero hero-consejos">
        <div>
            <h2>Datos interesantes y trucos para cuidar tu salud mental</h2>
            <!-- Convención [4. Longitud de líneas]: párrafo dividido en líneas cortas -->
            <p>
                Pequeños cambios en tu rutina diaria ayudan a mejorar tu
                concentración en clase, reducir el cansancio mental y mantener
                un mejor estado de ánimo durante el semestre.
            </p>
        </div>

        <div class="hero-img">
            <!-- Convención [4. Longitud de líneas]: atributos en líneas separadas -->
            <img
                src="img/habitos.svg"
                alt="Hábitos saludables para estudiantes"
            >
        </div>
    </section>

    <section class="grid-3">
        <article class="card">
            <h3>Dato #1: Dormir consolida lo que estudias</h3>
            <p>
                Durante el sueño profundo, el cerebro organiza y guarda lo que
                aprendiste en el día. Desvelarte antes de un examen reduce
                hasta en un 40% tu capacidad de retención.
            </p>
            <div class="tip-box">
                <strong>Truco:</strong>
                Deja el celular 30 minutos antes de dormir para que tu cerebro
                descanse de la luz azul.
            </div>
        </article>

        <article class="card">
            <h3>Dato #2: La regla de los 2 minutos</h3>
            <p>
                Cuando una tarea parece muy larga, el cerebro la evita para
                huir del estrés. Si algo toma menos de 2 minutos, hazlo al
                momento; si es largo, trabaja solo 5 minutos para romper el
                bloqueo.
            </p>
            <div class="tip-box">
                <strong>Truco:</strong>
                Divide tus proyectos de programación o tareas en listas de 3
                pasos cortos.
            </div>
        </article>

        <article class="card">
            <h3>Dato #3: Técnica 5-4-3-2-1 contra nervios</h3>
            <p>
                Si sientes mucha ansiedad antes de exponer, enfoca tu atención
                en el presente nombrando mentalmente: 5 cosas que ves, 4 que
                puedes tocar, 3 que escuchas, 2 que hueles y 1 que saboreas.
            </p>
            <div class="tip-box">
                <strong>Truco:</strong>
                Ayuda a frenar pensamientos acelerados en menos de un minuto.
            </div>
        </article>
    </section>

    <section class="grid-2">
        <article class="card">
            <h3>Higiene Digital en Preparatoria</h3>
            <p>
                Revisar redes sociales cada pocos minutos fragmenta tu atención
                y aumenta la sensación de fatiga mental. Silenciar
                notificaciones mientras estudias mejora tu enfoque y te deja
                más tiempo libre real.
            </p>
        </article>

        <article class="card">
            <h3>Señales de que necesitas hacer una pausa</h3>
            <p>
                Irritabilidad constante, dolor de cabeza frecuente, dificultad
                para dormir o falta de interés en actividades que antes
                disfrutabas son señales para detenerte, descansar y pedir apoyo.
            </p>
        </article>
    </section>
</main>

<?php include 'includes/footer.php'; ?>