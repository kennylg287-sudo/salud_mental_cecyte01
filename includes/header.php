<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo_pagina) ? htmlspecialchars($titulo_pagina) : 'Salud Mental | CECyTE 01 Oaxaca'; ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <div class="brand">
            <span class="brand-badge">CECyTEO Plantel 01</span>
            <h1>Mente Sana CECyTE 01</h1>
        </div>
        <nav class="main-nav">
            <a href="index.php" class="<?php echo ($pagina_activa === 'inicio') ? 'active' : ''; ?>">Inicio</a>
            <a href="consejos.php" class="<?php echo ($pagina_activa === 'consejos') ? 'active' : ''; ?>">Consejos y Datos</a>
            <a href="videos.php" class="<?php echo ($pagina_activa === 'videos') ? 'active' : ''; ?>">Videos de Apoyo</a>
            <a href="ayuda.php" class="<?php echo ($pagina_activa === 'ayuda') ? 'active' : ''; ?>">Sitio de Ayuda y Citas</a>
            <a href="acerca_de.php" class="<?php echo ($pagina_activa === 'acerca_de') ? 'active' : ''; ?>">Acerca de</a>
        </nav>
    </div>
</header>
