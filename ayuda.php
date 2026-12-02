<?php
/**
 * Módulo de registro de estado de ánimo y solicitud de orientación.
 *
 * @author Kenny Germán López García
 * @author Jonathan Rafael Hernández Miguel
 *
 * @param string $valorCampo Valor de entrada enviado por el usuario.
 * @return string Cadena limpia sin espacios iniciales ni finales.
 */
// Convención [1. Nombres significativos]: función clara para limpiar entradas
function limpiarEntradaFormulario(string $valorCampo): string
{
    return trim($valorCampo);
}

require_once 'includes/conexion.php';

$mensajeAlerta = "";
$tipoAlerta = "";

// Convención [5. Guía de estilo del lenguaje]: llaves y operadores consistentes
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar_registro'])) {
    $matriculaAlumno = limpiarEntradaFormulario($_POST['matricula'] ?? '');
    $nombreAlumno = limpiarEntradaFormulario($_POST['nombre'] ?? '');
    $grupoAlumno = limpiarEntradaFormulario($_POST['grupo'] ?? '');
    $especialidadAlumno = limpiarEntradaFormulario($_POST['especialidad'] ?? '');
    $estadoAnimo = limpiarEntradaFormulario($_POST['estado_animo'] ?? 'Tranquilo');
    $motivoCita = limpiarEntradaFormulario($_POST['motivo'] ?? '');
    $comentarioAdicional = limpiarEntradaFormulario($_POST['comentario'] ?? '');

    if (!empty($matriculaAlumno) && !empty($nombreAlumno) && !empty($motivoCita)) {
        try {
            $conn->begin_transaction();

            $sqlBuscarAlumno = "SELECT id_alumno FROM alumnos WHERE matricula = ?";
            $stmtBuscarAlumno = $conn->prepare($sqlBuscarAlumno);
            $stmtBuscarAlumno->bind_param("s", $matriculaAlumno);
            $stmtBuscarAlumno->execute();
            $resultadoAlumno = $stmtBuscarAlumno->get_result();

            if ($filaAlumno = $resultadoAlumno->fetch_assoc()) {
                $idAlumno = $filaAlumno['id_alumno'];
            } else {
                // Convención [4. Longitud de líneas]: consulta dividida en líneas
                $sqlInsertarAlumno = (
                    "INSERT INTO alumnos (matricula, nombre, grupo, especialidad) "
                    . "VALUES (?, ?, ?, ?)"
                );
                $stmtInsertarAlumno = $conn->prepare($sqlInsertarAlumno);
                $stmtInsertarAlumno->bind_param(
                    "ssss",
                    $matriculaAlumno,
                    $nombreAlumno,
                    $grupoAlumno,
                    $especialidadAlumno
                );
                $stmtInsertarAlumno->execute();
                $idAlumno = $conn->insert_id;
            }

            $sqlInsertarCita = (
                "INSERT INTO citas_orientacion "
                . "(id_alumno, estado_animo, motivo, comentario) "
                . "VALUES (?, ?, ?, ?)"
            );
            $stmtInsertarCita = $conn->prepare($sqlInsertarCita);
            $stmtInsertarCita->bind_param(
                "isss",
                $idAlumno,
                $estadoAnimo,
                $motivoCita,
                $comentarioAdicional
            );
            $stmtInsertarCita->execute();

            $conn->commit();
            $mensajeAlerta = (
                "Tu solicitud fue enviada correctamente. El departamento de "
                . "Orientación Educativa se pondrá en contacto contigo."
            );
            $tipoAlerta = "success";
        } catch (Exception $e) {
            $conn->rollback();
            $mensajeAlerta = (
                "No se pudo enviar tu solicitud en este momento. "
                . "Inténtalo nuevamente."
            );
            $tipoAlerta = "error";
        }
    } else {
        $mensajeAlerta = "Por favor completa los campos obligatorios marcados con *.";
        $tipoAlerta = "error";
    }
}

$titulo_pagina = "Sitio de Ayuda y Citas | Mente Sana CECyTE 01";
$pagina_activa = "ayuda";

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
    <section class="hero hero-ayuda">
        <div>
            <h2>Red de Apoyo y Orientación Estudiantil</h2>
            <p>
                No tienes que atravesar momentos difíciles en silencio. Si te
                sientes abrumado, con ansiedad o simplemente necesitas conversar
                con alguien, en el <strong>CECyTE Plantel 01 Oaxaca</strong>
                cuentas con espacios seguros y confidenciales para escucharte y
                acompañarte.
            </p>
        </div>

        <div class="hero-img">
            <!-- Convención [4. Longitud de líneas]: atributos en líneas separadas -->
            <img
                src="img/apoyo.svg"
                alt="Apoyo estudiantil y orientación"
            >
        </div>
    </section>

    <section class="grid-2">
        <div class="card">
            <h3>Solicitar Orientación o Compartir cómo te Sientes</h3>

            <?php if ($mensajeAlerta !== ""): ?>
                <div class="alert alert-<?php echo $tipoAlerta; ?>">
                    <?php echo htmlspecialchars($mensajeAlerta); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="ayuda.php">
                <div class="form-group">
                    <label for="matricula">Matrícula *</label>
                    <input
                        type="text"
                        id="matricula"
                        name="matricula"
                        placeholder="Ej. 24354560"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        placeholder="Tu nombre completo"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="grupo">Grupo *</label>
                    <input
                        type="text"
                        id="grupo"
                        name="grupo"
                        placeholder="Ej. 502"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="especialidad">Especialidad *</label>
                    <select id="especialidad" name="especialidad" required>
                        <option value="Programación">Programación</option>
                        <option value="Soporte y Mantenimiento">
                            Soporte y Mantenimiento
                        </option>
                        <option value="Electrónica">Electrónica</option>
                        <option value="Diseño Grafico">Diseño Grafico</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="estado_animo">¿Cómo te sientes hoy? *</label>
                    <select id="estado_animo" name="estado_animo" required>
                        <option value="Tranquilo">Tranquilo</option>
                        <option value="Motivado">Motivado</option>
                        <option value="Cansado">Cansado</option>
                        <option value="Estresado">Estresado</option>
                        <option value="Abrumado">Abrumado</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="motivo">Motivo o tema *</label>
                    <input
                        type="text"
                        id="motivo"
                        name="motivo"
                        placeholder="Ej. Estrés por exámenes, orientación..."
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="comentario">
                        Comentario adicional (opcional)
                    </label>
                    <textarea
                        id="comentario"
                        name="comentario"
                        rows="3"
                        placeholder="Cuéntanos brevemente cómo podemos ayudarte..."
                    ></textarea>
                </div>

                <button
                    type="submit"
                    name="guardar_registro"
                    class="btn-primary btn-full-width"
                >
                    Enviar Solicitud
                </button>
            </form>
        </div>

        <div class="card">
            <h3>Canales de Apoyo y Acompañamiento</h3>
            <p>
                Pedir ayuda a tiempo es una muestra de cuidado personal. Cuando
                compartes lo que sientes, encuentras nuevas herramientas para
                manejar la presión escolar y emocional.
            </p>

            <div class="tip-box tip-box-espaciado">
                <strong>Orientación Educativa (Plantel 01):</strong>
                Acércate al departamento de orientación o con un docente de
                confianza dentro del plantel para recibir atención y seguimiento
                personalizado.
            </div>

            <div class="tip-box tip-box-espaciado">
                <strong>Línea de la Vida (México, 24/7):</strong>
                Llama sin costo al <strong>800 911 2000</strong>. Ofrece apoyo
                emocional gratuito y confidencial las 24 horas del día, los
                365 días del año.
            </div>

            <p class="nota-confidencialidad">
                Tu información se trata con respeto y confidencialidad para
                brindarte la orientación adecuada dentro de nuestra comunidad
                estudiantil.
            </p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>