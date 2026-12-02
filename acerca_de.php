<?php
/**
 * Vista informativa "Acerca de" del portal Mente Sana CECyTE 01.
 *
 * @author Kenny Germán López García
 * @author Jonathan Rafael Hernández Miguel
 *
 * @param string $tituloTexto Título base de la sección actual.
 * @return string Título limpio sin espacios sobrantes.
 */
// Convención [1. Nombres significativos]: función descriptiva con parámetro tipado
function formatearTituloSeccion(string $tituloTexto): string
{
    return trim($tituloTexto);
}

$titulo_pagina = formatearTituloSeccion("Acerca de | Mente Sana CECyTE 01");
$pagina_activa = "acerca_de";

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
    <section class="hero hero-acerca">
        <div>
            <h2>Acerca del Proyecto y sus Desarrolladores</h2>
            <!-- Convención [4. Longitud de líneas]: texto dividido en líneas cortas -->
            <p>
                Este portal web fue elaborado como proyecto escolar en el
                <strong>CECyTE Plantel 01 Oaxaca</strong>, especialidad de
                <strong>Programación</strong> (Grupo 502), dentro del
                submódulo <strong>MIVSI: Construye Aplicaciones Web</strong>,
                bajo la guía de la docente
                <strong>Claudia Altamirano Casco</strong>.
            </p>
        </div>

        <div class="hero-img">
            <!-- Convención [4. Longitud de líneas]: atributos acomodados verticalmente -->
            <img
                src="img/apoyo.svg"
                alt="Equipo de desarrollo del proyecto"
            >
        </div>
    </section>

    <section class="grid-2">
        <article class="card">
            <h3>Kenny Germán López García</h3>
            <p>
                <strong>Especialidad / Grupo:</strong>
                Programación — Grupo 502
            </p>
            <p><strong>Rol y aportación en el proyecto:</strong></p>
            <p>
                Participó en la integración del entorno de desarrollo local
                (XAMPP y Visual Studio Code), el diseño de la estructura de
                páginas y estilos visuales, la conexión de la aplicación con la
                base de datos MySQL y la configuración del túnel con ngrok para
                pruebas en distintos dispositivos.
            </p>
        </article>

        <article class="card">
            <h3>Jonathan Rafael Hernández Miguel</h3>
            <p>
                <strong>Especialidad / Grupo:</strong>
                Programación — Grupo 502
            </p>
            <p><strong>Rol y aportación en el proyecto:</strong></p>
            <p>
                Colaboró en el diseño de las tablas en MySQL Workbench, la
                revisión de la información sobre salud mental y consejos
                estudiantiles, y las pruebas de registro y consulta de datos en
                la aplicación web.
            </p>
        </article>
    </section>

    <section class="card">
        <h3>Información Académica y Contacto</h3>
        <p>
            <strong>Submódulo:</strong>
            MIVSI — Construye Aplicaciones Web
        </p>
        <p>
            <strong>Plantel:</strong>
            Colegio de Estudios Científicos y Tecnológicos del Estado de Oaxaca
            (CECyTEO) — Plantel 01
        </p>
        <p>
            <strong>Correo de contacto:</strong>
            kennylg287@gmail.com
        </p>
        <p>
            <strong>Teléfono / Celular de contacto:</strong>
            954 224 2434
        </p>

        <div class="tip-box tip-box-acerca">
            <strong>Nota:</strong>
            Este sitio fue creado con fines educativos para promover el cuidado de
            la salud mental y el uso de herramientas de desarrollo web.
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>