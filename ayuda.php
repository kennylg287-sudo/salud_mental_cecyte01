<?php
require_once 'includes/conexion.php';

$mensaje = "";
$tipo_alerta = "";

// Procesar envío del formulario de apoyo
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar_registro'])) {
    $matricula = trim($_POST['matricula'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $grupo = trim($_POST['grupo'] ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');
    $estado_animo = $_POST['estado_animo'] ?? 'Tranquilo';
    $motivo = trim($_POST['motivo'] ?? '');
    $comentario = trim($_POST['comentario'] ?? '');

    if (!empty($matricula) && !empty($nombre) && !empty($motivo)) {
        try {
            $conn->begin_transaction();

            $stmt_check = $conn->prepare("SELECT id_alumno FROM alumnos WHERE matricula = ?");
            $stmt_check->bind_param("s", $matricula);
            $stmt_check->execute();
            $res = $stmt_check->get_result();

            if ($fila_al = $res->fetch_assoc()) {
                $id_alumno = $fila_al['id_alumno'];
            } else {
                $stmt_ins_al = $conn->prepare("INSERT INTO alumnos (matricula, nombre, grupo, especialidad) VALUES (?, ?, ?, ?)");
                $stmt_ins_al->bind_param("ssss", $matricula, $nombre, $grupo, $especialidad);
                $stmt_ins_al->execute();
                $id_alumno = $conn->insert_id;
            }

            $stmt_ins_cita = $conn->prepare("INSERT INTO citas_orientacion (id_alumno, estado_animo, motivo, comentario) VALUES (?, ?, ?, ?)");
            $stmt_ins_cita->bind_param("isss", $id_alumno, $estado_animo, $motivo, $comentario);
            $stmt_ins_cita->execute();

            $conn->commit();
            $mensaje = "Tu solicitud fue enviada correctamente. El departamento de Orientación Educativa se pondrá en contacto contigo.";
            $tipo_alerta = "success";
        } catch (Exception $e) {
            $conn->rollback();
            $mensaje = "No se pudo enviar tu solicitud en este momento. Inténtalo nuevamente.";
            $tipo_alerta = "error";
        }
    } else {
        $mensaje = "Por favor completa los campos obligatorios marcados con *.";
        $tipo_alerta = "error";
    }
}

$titulo_pagina = "Sitio de Ayuda y Citas | Mente Sana CECyTE 01";
$pagina_activa = "ayuda";
include 'includes/header.php';
?>

<main class="container">
    <div class="back-bar">
        <a href="index.php" class="btn-back">&larr; Volver a la Página Principal</a>
    </div>

    <section class="hero" style="grid-template-columns: 1.5fr 1fr;">
        <div>
            <h2>Red de Apoyo y Orientación Estudiantil</h2>
            <p>
                No tienes que atravesar momentos difíciles en silencio. Si te sientes abrumado, con ansiedad o simplemente necesitas conversar con alguien, 
                en el <strong>CECyTE Plantel 01 Oaxaca</strong> cuentas con espacios seguros y confidenciales para escucharte y acompañarte.
            </p>
        </div>
        <div class="hero-img">
            <img src="img/apoyo.svg" alt="Apoyo estudiantil y orientación">
        </div>
    </section>

    <section class="grid-2">
        <!-- Formulario de solicitud de orientación -->
        <div class="card">
            <h3>Solicitar Orientación o Compartir cómo te Sientes</h3>

            <?php if ($mensaje !== ""): ?>
                <div class="alert alert-<?php echo $tipo_alerta; ?>">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="ayuda.php">
                <div class="form-group">
                    <label for="matricula">Matrícula *</label>
                    <input type="text" id="matricula" name="matricula" placeholder="Ej. 24354560" required>
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required>
                </div>

                <div class="form-group">
                    <label for="grupo">Grupo *</label>
                    <input type="text" id="grupo" name="grupo" placeholder="Ej. 502" required>
                </div>

                <div class="form-group">
                    <label for="especialidad">Especialidad *</label>
                    <select id="especialidad" name="especialidad" required>
                        <option value="Programación">Programación</option>
                        <option value="Soporte y Mantenimiento">Soporte y Mantenimiento</option>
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
                    <input type="text" id="motivo" name="motivo" placeholder="Ej. Estrés por exámenes, orientación..." required>
                </div>

                <div class="form-group">
                    <label for="comentario">Comentario adicional (opcional)</label>
                    <textarea id="comentario" name="comentario" rows="3" placeholder="Cuéntanos brevemente cómo podemos ayudarte..."></textarea>
                </div>

                <button type="submit" name="guardar_registro" class="btn-primary" style="width:100%;">Enviar Solicitud</button>
            </form>
        </div>

        <!-- Información de apoyo y contacto -->
        <div class="card">
            <h3>Canales de Apoyo y Acompañamiento</h3>
            <p>
                Pedir ayuda a tiempo es una muestra de cuidado personal. Cuando compartes lo que sientes, encuentras nuevas herramientas para manejar la presión escolar y emocional.
            </p>
            <div class="tip-box" style="margin-bottom:1rem;">
                <strong>Orientación Educativa (Plantel 01):</strong> Acércate al departamento de orientación o con un docente de confianza dentro del plantel para recibir atención y seguimiento personalizado.
            </div>
            <div class="tip-box" style="margin-bottom:1rem;">
                <strong>Línea de la Vida (México, 24/7):</strong> Llama sin costo al <strong>800 911 2000</strong>. Ofrece apoyo emocional gratuito y confidencial las 24 horas del día, los 365 días del año.
            </div>
            <p style="font-size:0.93rem; color:#475569;">
                Tu información se trata con respeto y confidencialidad para brindarte la orientación adecuada dentro de nuestra comunidad estudiantil.
            </p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
