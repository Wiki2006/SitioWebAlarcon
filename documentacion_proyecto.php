<?php
/**
 * DOCUMENTACIÓN TÉCNICA DEL PROYECTO WEB
 * ARCHIVO: documentacion_proyecto.php
 * PROYECTO: Desarrollo de un sitio web para la Unidad Educativa Nacional Santa Rosalía
 * DESCRIPCIÓN: Documentación completa que explica la arquitectura,
 *              funcionamiento y características de cada componente del proyecto.
 * 
 * ESTRUCTURA DEL PROYECTO:
 * ├── index.html              → Página principal (estructura semántica)
 * ├── css/style.css           → Hoja de estilos (diseño responsive)
 * ├── js/main.js              → Lógica JavaScript (interactividad)
 * ├── .htaccess               → Configuración del servidor Apache
 * ├── README.md               → Resumen del proyecto y guía rápida
 * ├── CAMBIOS_REALIZADOS.md   # Registro de mejoras de diseño
 * ├── error404.php            → Página de error personalizada
 * ├── assets/images/          → Recursos multimedia
 * └── documentacion_proyecto.php → Este archivo
 */

// Configuración dinámica de la página
$titulo_pagina = "Documentación Técnica - U.E.N. Santa Rosalía";
$version_proyecto = "1.0.0";
$fecha_actualizacion = "09 de abril de 2026";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Documentación técnica del sitio web de la Unidad Educativa Nacional Santa Rosalía">
    <title><?php echo htmlspecialchars($titulo_pagina); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Estilos para la documentación -->
    <style>
        :root {
            /* Paleta Institucional */
            --primary: #000000;
            --secondary: #a88100;
            --secondary-light: #d0992b;
            --accent: #b91c1c;
            --background: #ffffff;
            --surface: #f8f9fa;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e5e7eb;

            /* Sistema de Sombras */
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 20px 50px -12px rgba(0, 0, 0, 0.12);
            --shadow-xl: 0 25px 60px -15px rgba(0, 0, 0, 0.15);

            /* Transiciones */
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--text-main);
            line-height: 1.7;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* HEADER */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="2"/></svg>');
            background-size: 60px 60px;
            opacity: 0.3;
        }

        header h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        header .subtitle {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        header .version-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-size: 0.9rem;
            margin-top: 1rem;
            backdrop-filter: blur(10px);
        }

        /* NAV DE DOCUMENTACIÓN */
        .doc-nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-sm);
        }

        .doc-nav ul {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .doc-nav a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            color: var(--text-main);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .doc-nav a:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
        }

        /* SECCIONES PRINCIPALES */
        section {
            padding: 4rem 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .section-title p {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        /* GRID DE TARJETAS */
        .doc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .doc-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .doc-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transform: scaleX(0);
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .doc-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: var(--secondary);
        }

        .doc-card:hover::before {
            transform: scaleX(1);
        }

        .file-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .doc-card h3 {
            color: var(--primary);
            font-size: 1.6rem;
            margin-bottom: 1rem;
        }

        /* TECH STACK TAGS */
        .tech-stack {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin: 1rem 0;
        }

        .tech-tag {
            background: var(--surface);
            color: var(--text-main);
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid var(--border);
            transition: var(--transition);
        }

        .tech-tag:hover {
            background: var(--secondary);
            color: white;
            border-color: var(--secondary);
        }

        /* LISTAS DE FUNCIONALIDADES */
        .functionality-list {
            list-style: none;
            margin: 1rem 0;
        }

        .functionality-list li {
            padding: 0.7rem 0;
            border-bottom: 1px solid rgba(229, 231, 235, 0.5);
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .functionality-list li:last-child {
            border-bottom: none;
        }

        .functionality-list li::before {
            content: "✓";
            color: var(--secondary);
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* BLOQUES DE CÓDIGO */
        .code-example {
            background: #1e1e1e;
            color: #d4d4d4;
            border-radius: 0.75rem;
            padding: 1.25rem;
            margin: 1.5rem 0;
            font-family: 'Consolas', 'Monaco', monospace;
            font-size: 0.85rem;
            overflow-x: auto;
            border: 1px solid #333;
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .code-example code {
            color: inherit;
        }

        .code-keyword {
            color: #569cd6;
        }

        .code-string {
            color: #ce9178;
        }

        .code-comment {
            color: #6a9955;
        }

        .code-function {
            color: #dcdcaa;
        }

        .code-variable {
            color: #9cdcfe;
        }

        .code-selector {
            color: #d7ba7d;
        }

        .code-property {
            color: #9cdcfe;
        }

        /* HIGHLIGHT BOX */
        .highlight {
            background: linear-gradient(135deg, rgba(168, 129, 0, 0.08), rgba(168, 129, 0, 0.02));
            border-left: 4px solid var(--secondary);
            padding: 1.25rem;
            margin: 1.5rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
        }

        .highlight strong {
            color: var(--secondary);
        }

        /* TABLA COMPARATIVA */
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .comparison-table th,
        .comparison-table td {
            padding: 1rem 1.25rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .comparison-table th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .comparison-table tr:hover {
            background: var(--surface);
        }

        .comparison-table tr:last-child td {
            border-bottom: none;
        }

        /* ARQUITECTURA */
        .architecture-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .arch-item {
            background: var(--surface);
            padding: 1.5rem;
            border-radius: 1rem;
            border: 2px solid var(--border);
            transition: var(--transition);
        }

        .arch-item:hover {
            border-color: var(--secondary);
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .arch-item h4 {
            color: var(--primary);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .arch-item ul {
            list-style: none;
            margin-top: 1rem;
        }

        .arch-item ul li {
            padding: 0.4rem 0;
            padding-left: 1.5rem;
            position: relative;
        }

        .arch-item ul li::before {
            content: "•";
            color: var(--secondary);
            font-weight: 700;
            position: absolute;
            left: 0;
        }

        /* FOOTER */
        footer {
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 3rem 0;
            margin-top: 4rem;
            text-align: center;
        }

        footer p {
            color: var(--text-muted);
            margin: 0.5rem 0;
        }

        footer .social-links {
            margin-top: 1.5rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        footer .social-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        footer .social-links a:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .doc-grid {
                grid-template-columns: 1fr;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .doc-nav ul {
                flex-direction: column;
                align-items: center;
            }

            .comparison-table {
                font-size: 0.9rem;
            }

            .comparison-table th,
            .comparison-table td {
                padding: 0.75rem 0.5rem;
            }
        }

        /* ANIMACIONES */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .doc-card {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .doc-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .doc-card:nth-child(3) {
            animation-delay: 0.2s;
        }
    </style>
</head>

<body>

    <!-- HEADER PRINCIPAL -->
    <header>
        <div class="container">
            <h1><i class="fas fa-book-open"></i> Documentación Técnica</h1>
            <p class="subtitle">Sitio Web Institucional - Unidad Educativa Nacional Santa Rosalía</p>
            <span class="version-badge">
                <i class="fas fa-code-branch"></i> Versión <?php echo $version_proyecto; ?> |
                <i class="fas fa-calendar-alt"></i> <?php echo $fecha_actualizacion; ?>
            </span>
        </div>
    </header>

    <!-- NAVEGACIÓN DE DOCUMENTACIÓN -->
    <nav class="doc-nav">
        <ul>
            <li><a href="#archivos"><i class="fas fa-file-code"></i> Archivos</a></li>
            <li><a href="#arquitectura"><i class="fas fa-sitemap"></i> Arquitectura</a></li>
            <li><a href="#tecnologias"><i class="fas fa-layer-group"></i> Tecnologías</a></li>
            <li><a href="#funcionalidades"><i class="fas fa-bolt"></i> Funcionalidades</a></li>
            <li><a href="#comparativa"><i class="fas fa-table"></i> Comparativa</a></li>
        </ul>
    </nav>

    <main>
        <!-- SECCIÓN DE ARCHIVOS -->
        <section id="archivos">
            <div class="container">
                <div class="section-title">
                    <h2><i class="fas fa-folder-open"></i> Archivos del Proyecto</h2>
                    <p>Descripción detallada de cada componente del sistema</p>
                </div>

                <div class="doc-grid">

                    <!-- INDEX.HTML -->
                    <article class="doc-card">
                        <span class="file-icon">📄</span>
                        <h3>index.html</h3>
                        <div class="tech-stack">
                            <span class="tech-tag">HTML5</span>
                            <span class="tech-tag">Semántico</span>
                            <span class="tech-tag">SEO</span>
                            <span class="tech-tag">A11y</span>
                            <span class="tech-tag">Responsive</span>
                        </div>

                        <p><strong>Propósito:</strong> Página principal y punto de entrada del sitio web. Contiene la
                            estructura semántica completa y todos los elementos visuales que interactúa el usuario.</p>

                        <h4><i class="fas fa-cubes"></i> Componentes Principales:</h4>
                        <ul class="functionality-list">
                            <li><strong>Navbar Fijo:</strong> Menú de navegación sticky con logo institucional, enlaces
                                a secciones, botón de modo oscuro y CTA de pre-inscripción</li>
                            <li><strong>Hero Section:</strong> Portada con imagen de fondo de Venezuela, título
                                impactante, badge descriptivo y botones de acción</li>
                            <li><strong>Sección Misión y Visión:</strong> Dos tarjetas con iconos representativos y
                                texto descriptivo de los principios institucionales</li>
                            <li><strong>Sección Valores:</strong> Cuatro tarjetas representando Excelencia, Identidad
                                Nacional, Comunidad y Formación en Valores</li>
                            <li><strong>Niveles Académicos:</strong> Presentación de Primaria, Media General y Educación
                                Inclusiva con bordes de color diferenciados</li>
                            <li><strong>Footer:</strong> Información de contacto, enlaces rápidos, redes sociales y
                                copyright</li>
                            <li><strong>Modal Calendario:</strong> Ventana emergente con calendario escolar interactivo
                                generado dinámicamente</li>
                        </ul>

                        <div class="highlight">
                            <strong>Característica Clave:</strong> HTML semántico con etiquetas como
                            <code>&lt;header&gt;</code>, <code>&lt;nav&gt;</code>, <code>&lt;section&gt;</code>,
                            <code>&lt;article&gt;</code>, <code>&lt;footer&gt;</code> para mejorar SEO, accesibilidad
                            (A11y) y indexación en buscadores.
                        </div>

                        <div class="code-example">
                            <code><span class="code-comment">&lt;!-- Navbar con logo y navegación --&gt;</span>
<span class="code-selector">&lt;nav</span> <span class="code-property">class</span>=<span class="code-string">"navbar"</span> <span class="code-property">id</span>=<span class="code-string">"main-nav"</span><span class="code-selector">&gt;</span>
    <span class="code-selector">&lt;a</span> <span class="code-property">href</span>=<span class="code-string">"#"</span> <span class="code-property">class</span>=<span class="code-string">"logo"</span><span class="code-selector">&gt;</span>
        <span class="code-selector">&lt;img</span> <span class="code-property">src</span>=<span class="code-string">"assets/images/logo.png"</span> <span class="code-property">alt</span>=<span class="code-string">""</span> <span class="code-selector">/&gt;</span>
        <span class="code-selector">&lt;span&gt;</span>Unidad Educativa Nacional<span class="code-selector">&lt;/span&gt;</span> Santa Rosalia
    <span class="code-selector">&lt;/a&gt;</span>
    <span class="code-selector">&lt;ul</span> <span class="code-property">class</span>=<span class="code-string">"nav-links"</span><span class="code-selector">&gt;</span>
        <span class="code-selector">&lt;li&gt;&lt;a</span> <span class="code-property">href</span>=<span class="code-string">"#inicio"</span><span class="code-selector">&gt;</span>Inicio<span class="code-selector">&lt;/a&gt;&lt;/li&gt;</span>
        <span class="code-selector">&lt;li&gt;&lt;a</span> <span class="code-property">href</span>=<span class="code-string">"#mision_vision"</span><span class="code-selector">&gt;</span>Misión y Visión<span class="code-selector">&lt;/a&gt;&lt;/li&gt;</span>
        <span class="code-comment">&lt;!-- Más enlaces --&gt;</span>
    <span class="code-selector">&lt;/ul&gt;</span>
<span class="code-selector">&lt;/nav&gt;</span></code>
                        </div>
                    </article>

                    <!-- STYLE.CSS -->
                    <article class="doc-card">
                        <span class="file-icon">🎨</span>
                        <h3>style.css</h3>
                        <div class="tech-stack">
                            <span class="tech-tag">CSS3</span>
                            <span class="tech-tag">Variables</span>
                            <span class="tech-tag">Flexbox</span>
                            <span class="tech-tag">Grid</span>
                            <span class="tech-tag">Animations</span>
                            <span class="tech-tag">Glassmorphism</span>
                        </div>

                        <p><strong>Propósito:</strong> Sistema completo de estilos que define la apariencia visual,
                            diseño responsive, animaciones y efectos premium de toda la interfaz.</p>

                        <h4><i class="fas fa-palette"></i> Sistema de Diseño:</h4>
                        <ul class="functionality-list">
                            <li><strong>Variables CSS:</strong> 20+ variables para colores institucionales (negro,
                                dorado, rojo), tipografía, sombras y transiciones</li>
                            <li><strong>Modo Oscuro:</strong> Sistema dual con variables sobrescritas y transición suave
                                entre temas</li>
                            <li><strong>Tipografía:</strong> Google Fonts - Outfit (encabezados) e Inter (cuerpo de
                                texto)</li>
                            <li><strong>Sombras:</strong> Sistema escalonado de 5 niveles (sm, md, lg, xl, 2xl) para
                                profundidad visual</li>
                            <li><strong>Efectos Glass:</strong> Backdrop-filter blur para efecto vidrio esmerilado en
                                navbar y modales</li>
                            <li><strong>Gradient Effects:</strong> Degradados en botones, badges, bordes y fondos con
                                efectos shimmer</li>
                            <li><strong>Responsive:</strong> Mobile-first con breakpoints en 992px, 768px y 480px</li>
                        </ul>

                        <div class="highlight">
                            <strong>Técnica Avanzada:</strong> Pseudo-elementos <code>::before</code> y
                            <code>::after</code> para efectos de gradiente animados, shimmer en botones, y bordes
                            superiores en tarjetas que aparecen al hover con <code>transform: scaleX()</code>.
                        </div>

                        <div class="code-example">
                            <code><span class="code-comment">/* Variables del sistema */</span>
<span class="code-selector">:root</span> {
    <span class="code-property">--primary</span>: <span class="code-string">#000000</span>;
    <span class="code-property">--secondary</span>: <span class="code-string">#a88100</span>;
    <span class="code-property">--shadow-xl</span>: <span class="code-string">0 25px 60px -15px rgba(0,0,0,0.15)</span>;
    <span class="code-property">--transition</span>: <span class="code-string">all 0.4s cubic-bezier(0.4,0,0.2,1)</span>;
}

<span class="code-comment">/* Botón con gradiente y shimmer */</span>
<span class="code-selector">.btn-primary</span> {
    <span class="code-property">background</span>: <span class="code-function">linear-gradient</span>(135deg, var(--secondary), var(--secondary-light));
    <span class="code-property">box-shadow</span>: <span class="code-string">0 10px 30px rgba(201,162,39,0.5)</span>;
}

<span class="code-selector">.btn-primary::before</span> {
    <span class="code-property">background</span>: <span class="code-function">linear-gradient</span>(90deg, transparent, 
        <span class="code-function">rgba</span>(255,255,255,0.3), transparent);
}</code>
                        </div>
                    </article>

                    <!-- MAIN.JS -->
                    <article class="doc-card">
                        <span class="file-icon">⚡</span>
                        <h3>main.js</h3>
                        <div class="tech-stack">
                            <span class="tech-tag">ES6+</span>
                            <span class="tech-tag">DOM</span>
                            <span class="tech-tag">LocalStorage</span>
                            <span class="tech-tag">Observer</span>
                            <span class="tech-tag">RAF</span>
                        </div>

                        <p><strong>Propósito:</strong> Lógica interactiva que proporciona dinamismo al sitio, manejando
                            eventos, animaciones, persistencia de datos y funcionalidades avanzadas.</p>

                        <h4><i class="fas fa-cogs"></i> Funcionalidades Principales:</h4>
                        <ul class="functionality-list">
                            <li><strong>Modo Oscuro/Claro:</strong> Toggle con persistencia en localStorage, cambio de
                                ícono y transición suave</li>
                            <li><strong>Navbar Sticky:</strong> Efecto de contracción y sombra al hacer scroll,
                                optimizado con RequestAnimationFrame</li>
                            <li><strong>Menú Móvil:</strong> Menú hamburguesa full-screen con animación y cierre
                                automático al seleccionar</li>
                            <li><strong>Reveal on Scroll:</strong> Animaciones de aparición usando Intersection Observer
                                API (threshold: 0.15)</li>
                            <li><strong>Parallax Hero:</strong> Movimiento sutil del background al scroll (factor 0.5x)
                                con RAF</li>
                            <li><strong>Modal Calendario:</strong> Sistema de apertura/cierre con bloqueo de scroll del
                                body</li>
                            <li><strong>Calendario Dinámico:</strong> Generación automática de 12 meses con feriados
                                fijos y móviles de Venezuela</li>
                            <li><strong>Validación Forms:</strong> Manejo de errores con try-catch y feedback al usuario
                            </li>
                        </ul>

                        <div class="highlight">
                            <strong>Optimización:</strong> Uso de <code>RequestAnimationFrame</code> para scroll y
                            parallax, <code>Intersection Observer</code> para animaciones reveal, y validaciones de
                            existencia de elementos para evitar errores en consola.
                        </div>

                        <div class="code-example">
                            <code><span class="code-comment">// Intersection Observer para animaciones</span>
<span class="code-keyword">const</span> revealObserver = <span class="code-keyword">new</span> <span class="code-function">IntersectionObserver</span>(
    <span class="code-variable">(entries)</span> => {
        entries.<span class="code-function">forEach</span>(entry => {
            <span class="code-keyword">if</span> (entry.isIntersecting) {
                entry.target.classList.<span class="code-function">add</span>(<span class="code-string">'active'</span>);
                observer.<span class="code-function">unobserve</span>(entry.target);
            }
        });
    }, 
    { threshold: <span class="code-string">0.15</span> }
);

<span class="code-comment">// Parallax optimizado con RAF</span>
window.<span class="code-function">addEventListener</span>(<span class="code-string">'scroll'</span>, () => {
    window.<span class="code-function">requestAnimationFrame</span>(() => {
        <span class="code-keyword">const</span> scrollPos = window.scrollY;
        heroSection.style.backgroundPositionY = 
            <span class="code-variable">`${scrollPos * 0.5}px`</span>;
    });
});</code>
                        </div>
                    </article>

                    <!-- .HTACCESS -->
                    <article class="doc-card">
                        <span class="file-icon">🔧</span>
                        <h3>.htaccess</h3>
                        <div class="tech-stack">
                            <span class="tech-tag">Apache</span>
                            <span class="tech-tag">Rewrite</span>
                            <span class="tech-tag">SEO</span>
                            <span class="tech-tag">Security</span>
                        </div>

                        <p><strong>Propósito:</strong> Configuración del servidor Apache para manejo de URLs,
                            redirecciones, seguridad y gestión de errores.</p>

                        <h4><i class="fas fa-list-check"></i> Reglas Implementadas:</h4>
                        <ul class="functionality-list">
                            <li><strong>Options -Indexes:</strong> Previene el listado de directorios por seguridad</li>
                            <li><strong>AddDefaultCharset UTF-8:</strong> Establece codificación de caracteres universal
                            </li>
                            <li><strong>RewriteEngine On:</strong> Activa el motor de reescritura de URLs</li>
                            <li><strong>Forzar HTTPS:</strong> Redirección automática de HTTP a HTTPS (301)</li>
                            <li><strong>Quitar .php:</strong> URLs limpias para archivos PHP (/contacto → /contacto.php)
                            </li>
                            <li><strong>Quitar .html:</strong> URLs limpias para archivos HTML (/acerca → /acerca.html)
                            </li>
                            <li><strong>Error 404:</strong> Redirección a página de error personalizada (error404.php)
                            </li>
                        </ul>

                        <div class="highlight">
                            <strong>Beneficio SEO:</strong> Las URLs limpias sin extensiones mejoran la experiencia del
                            usuario y son preferidas por los motores de búsqueda.
                        </div>

                        <div class="code-example">
                            <code><span class="code-comment"># Forzar HTTPS</span>
<span class="code-selector">RewriteCond</span> %{HTTPS} off
<span class="code-selector">RewriteRule</span> ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

<span class="code-comment"># Quitar extensión .php</span>
<span class="code-selector">RewriteCond</span> %{REQUEST_FILENAME} !-d
<span class="code-selector">RewriteCond</span> %{REQUEST_FILENAME}.php -f
<span class="code-selector">RewriteRule</span> ^([^/]+)$ $1.php [L]

<span class="code-comment"># Manejo de error 404</span>
<span class="code-selector">ErrorDocument</span> 404 /error404.php</code>
                        </div>
                    </article>

                    <!-- ERROR404.PHP -->
                    <article class="doc-card">
                        <span class="file-icon">⚠️</span>
                        <h3>error404.php</h3>
                        <div class="tech-stack">
                            <span class="tech-tag">PHP</span>
                            <span class="tech-tag">HTML5</span>
                            <span class="tech-tag">CSS3</span>
                            <span class="tech-tag">UX</span>
                        </div>

                        <p><strong>Propósito:</strong> Página de error personalizada que se muestra cuando un usuario
                            intenta acceder a una URL que no existe.</p>

                        <h4><i class="fas fa-components"></i> Características:</h4>
                        <ul class="functionality-list">
                            <li><strong>Diseño Centrado:</strong> Layout full-height con flexbox para centrado perfecto
                            </li>
                            <li><strong>Código 404 Gigante:</strong> Número de error de 8rem con tipografía bold</li>
                            <li><strong>Icono Representativo:</strong> Ícono de búsqueda de Font Awesome (4rem)</li>
                            <li><strong>Mensaje Amigable:</strong> Texto cercano que guía al usuario de vuelta</li>
                            <li><strong>Botón de Retorno:</strong> CTA con estilo primario para volver al inicio</li>
                            <li><strong>Consistencia Visual:</strong> Usa las mismas variables CSS del proyecto</li>
                        </ul>

                        <div class="highlight">
                            <strong>UX Mejorado:</strong> En lugar de mostrar un error genérico del servidor, se
                            proporciona una experiencia coherente con la marca y una ruta clara de recuperación.
                        </div>
                    </article>

                    <!-- README.MD -->
                    <article class="doc-card">
                        <span class="file-icon">📖</span>
                        <h3>README.md</h3>
                        <div class="tech-stack">
                            <span class="tech-tag">Markdown</span>
                            <span class="tech-tag">Documentación</span>
                            <span class="tech-tag">Arquitectura</span>
                        </div>

                        <p><strong>Propósito:</strong> Guía rápida y resumen ejecutivo del proyecto. Es el primer punto
                            de contacto para desarrolladores y administradores.</p>

                        <h4><i class="fas fa-list"></i> Contenido:</h4>
                        <ul class="functionality-list">
                            <li><strong>Resumen del Proyecto:</strong> Visión general y objetivos</li>
                            <li><strong>Stack Tecnológico:</strong> Listado de herramientas principales</li>
                            <li><strong>Estructura de Carpetas:</strong> Mapa visual del repositorio</li>
                            <li><strong>Funcionalidades:</strong> Resumen de las capacidades del sistema</li>
                            <li><strong>Guía de Instalación:</strong> Pasos para desplegar el sitio</li>
                        </ul>
                    </article>

                    <!-- CAMBIOS_REALIZADOS.MD -->
                    <article class="doc-card">
                        <span class="file-icon">🔄</span>
                        <h3>CAMBIOS_REALIZADOS.md</h3>
                        <div class="tech-stack">
                            <span class="tech-tag">Markdown</span>
                            <span class="tech-tag">Changelog</span>
                            <span class="tech-tag">Revisiones</span>
                        </div>

                        <p><strong>Propósito:</strong> Registro histórico detallado de todas las modificaciones,
                            mejoras de diseño y actualizaciones del sistema.</p>

                        <h4><i class="fas fa-history"></i> Secciones:</h4>
                        <ul class="functionality-list">
                            <li><strong>Mejoras de Diseño:</strong> Detalle de cambios en CSS (gradientes, sombras)</li>
                            <li><strong>Actualizaciones de Lógica:</strong> Mejoras en el comportamiento JS</li>
                            <li><strong>Revisiones de Documentación:</strong> Registro de updates informativos</li>
                            <li><strong>Tablas Comparativas:</strong> Antes vs. Después de cada iteración</li>
                        </ul>
                    </article>

                </div>
            </div>
        </section>

        <!-- ARQUITECTURA DEL PROYECTO -->
        <section id="arquitectura" style="background: var(--surface);">
            <div class="container">
                <div class="section-title">
                    <h2><i class="fas fa-sitemap"></i> Arquitectura del Proyecto</h2>
                    <p>Separación de responsabilidades por capas</p>
                </div>

                <div class="architecture-grid">
                    <div class="arch-item">
                        <h4><i class="fas fa-layer-group" style="color: var(--secondary);"></i> Capa HTML</h4>
                        <p><strong>Responsabilidad:</strong> Estructura y semántica</p>
                        <ul>
                            <li>Contenido textual y multimedia</li>
                            <li>Elementos de navegación</li>
                            <li>Accesibilidad (ARIA labels)</li>
                            <li>SEO on-page (meta tags)</li>
                            <li>Referencias a CSS y JS</li>
                        </ul>
                    </div>

                    <div class="arch-item">
                        <h4><i class="fas fa-paint-brush" style="color: var(--secondary);"></i> Capa CSS</h4>
                        <p><strong>Responsabilidad:</strong> Presentación visual</p>
                        <ul>
                            <li>Sistema de colores y tipografía</li>
                            <li>Layout con Flexbox y Grid</li>
                            <li>Diseño responsive (mobile-first)</li>
                            <li>Animaciones y transiciones</li>
                            <li>Efectos premium (glass, gradient)</li>
                        </ul>
                    </div>

                    <div class="arch-item">
                        <h4><i class="fas fa-microchip" style="color: var(--secondary);"></i> Capa JS</h4>
                        <p><strong>Responsabilidad:</strong> Comportamiento dinámico</p>
                        <ul>
                            <li>Manejo de eventos del DOM</li>
                            <li>Animaciones al scroll</li>
                            <li>Persistencia (localStorage)</li>
                            <li>Generación de contenido</li>
                            <li>Validación de formularios</li>
                        </ul>
                    </div>

                    <div class="arch-item">
                        <h4><i class="fas fa-server" style="color: var(--secondary);"></i> Capa Servidor</h4>
                        <p><strong>Responsabilidad:</strong> Configuración y routing</p>
                        <ul>
                            <li>Redirección HTTPS</li>
                            <li>Rewrite de URLs</li>
                            <li>Manejo de errores HTTP</li>
                            <li>Seguridad (no listing)</li>
                            <li>Charset UTF-8</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight" style="text-align: center; max-width: 800px; margin: 3rem auto 0;">
                    <strong>✅ Beneficios de esta Arquitectura:</strong><br><br>
                    <strong>Separación de Concerns:</strong> Cada capa tiene una responsabilidad única y clara<br>
                    <strong>Mantenibilidad:</strong> Fácil de modificar y actualizar independientemente<br>
                    <strong>Rendimiento:</strong> Carga eficiente y optimizaciones específicas por capa<br>
                    <strong>Escalabilidad:</strong> Simple de extender con nuevas funcionalidades<br>
                    <strong>Reusabilidad:</strong> Componentes modulares que pueden replicarse
                </div>
            </div>
        </section>

        <!-- TECNOLOGÍAS UTILIZADAS -->
        <section id="tecnologias">
            <div class="container">
                <div class="section-title">
                    <h2><i class="fas fa-layer-group"></i> Tecnologías y Herramientas</h2>
                    <p>Stack tecnológico completo del proyecto</p>
                </div>

                <div class="doc-grid">
                    <div class="doc-card" style="grid-column: span 2;">
                        <h3><i class="fas fa-code"></i> Lenguajes y Frameworks</h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
                            <div>
                                <h4 style="color: var(--secondary); margin-bottom: 0.5rem;">Frontend Core</h4>
                                <ul class="functionality-list">
                                    <li><strong>HTML5:</strong> Estructura semántica</li>
                                    <li><strong>CSS3:</strong> Estilos avanzados</li>
                                    <li><strong>JavaScript ES6+:</strong> Lógica moderna</li>
                                </ul>
                            </div>
                            <div>
                                <h4 style="color: var(--secondary); margin-bottom: 0.5rem;">Librerías Externas</h4>
                                <ul class="functionality-list">
                                    <li><strong>Font Awesome 6.4:</strong> Iconos</li>
                                    <li><strong>Google Fonts:</strong> Tipografía</li>
                                </ul>
                            </div>
                            <div>
                                <h4 style="color: var(--secondary); margin-bottom: 0.5rem;">Servidor</h4>
                                <ul class="functionality-list">
                                    <li><strong>Apache:</strong> Web server</li>
                                    <li><strong>PHP:</strong> Procesamiento</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="doc-card">
                        <h3><i class="fas fa-rocket"></i> Patrones y Prácticas</h3>
                        <ul class="functionality-list">
                            <li><strong>Mobile-First:</strong> Diseño responsivo progresivo</li>
                            <li><strong>Performance:</strong> Optimización de scroll y animaciones</li>
                            <li><strong>SEO:</strong> HTML semántico y meta tags</li>
                            <li><strong>A11y:</strong> Accesibilidad web (ARIA)</li>
                            <li><strong>UX/UI:</strong> Experiencia de usuario intuitiva</li>
                            <li><strong>Clean Code:</strong> Código legible y organizado</li>
                        </ul>
                    </div>

                    <div class="doc-card">
                        <h3><i class="fas fa-wand-magic-sparkles"></i> Efectos Visuales</h3>
                        <ul class="functionality-list">
                            <li><strong>Gradient Shimmer:</strong> Brillo animado en botones</li>
                            <li><strong>Glassmorphism:</strong> Efecto vidrio esmerilado</li>
                            <li><strong>Shadow System:</strong> 5 niveles de profundidad</li>
                            <li><strong>Hover Animations:</strong> Transformaciones suaves</li>
                            <li><strong>Gradient Borders:</strong> Bordes degradados</li>
                            <li><strong>Parallax:</strong> Profundidad en scroll</li>
                        </ul>
                    </div>

                    <div class="doc-card">
                        <h3><i class="fas fa-gauge-high"></i> Optimizaciones</h3>
                        <ul class="functionality-list">
                            <li><strong>Intersection Observer:</strong> Animaciones eficientes</li>
                            <li><strong>RequestAnimationFrame:</strong> Scroll optimizado</li>
                            <li><strong>LocalStorage:</strong> Persistencia ligera</li>
                            <li><strong>CSS Variables:</strong> Temas dinámicos</li>
                            <li><strong>Debouncing:</strong> Control de eventos</li>
                            <li><strong>Lazy Loading:</strong> Carga bajo demanda</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- FUNCIONALIDADES DESTACADAS -->
        <section id="funcionalidades" style="background: var(--surface);">
            <div class="container">
                <div class="section-title">
                    <h2><i class="fas fa-bolt"></i> Funcionalidades Destacadas</h2>
                    <p>Características avanzadas implementadas</p>
                </div>

                <div class="doc-grid">
                    <div class="doc-card">
                        <h3><i class="fas fa-moon"></i> Modo Oscuro Inteligente</h3>
                        <p>Sistema de temas dual con persistencia de preferencias del usuario.</p>
                        <ul class="functionality-list">
                            <li>Toggle con animación de ícono</li>
                            <li>Guarda preferencia en localStorage</li>
                            <li>Transición suave entre temas</li>
                            <li>Variables CSS sobrescritas</li>
                            <li>Soporte para todos los componentes</li>
                        </ul>
                    </div>

                    <div class="doc-card">
                        <h3><i class="fas fa-calendar-alt"></i> Calendario Escolar Dinámico</h3>
                        <p>Calendario interactivo generado automáticamente con feriados venezolanos.</p>
                        <ul class="functionality-list">
                            <li>Generación de 12 meses con JS</li>
                            <li>Feriados fijos y móviles</li>
                            <li>Navegación entre años</li>
                            <li>Resaltado de fines de semana</li>
                            <li>Tooltips con nombres de festivos</li>
                        </ul>
                    </div>

                    <div class="doc-card">
                        <h3><i class="fas fa-eye"></i> Animaciones Reveal</h3>
                        <p>Aparición progresiva de elementos al hacer scroll.</p>
                        <ul class="functionality-list">
                            <li>Intersection Observer API</li>
                            <li>Threshold configurable (0.15)</li>
                            <li>Animación fade-in-up</li>
                            <li>Stagger effect en grids</li>
                            <li>Unobserve después de activar</li>
                        </ul>
                    </div>

                    <div class="doc-card">
                        <h3><i class="fas fa-arrows-alt-v"></i> Efecto Parallax</h3>
                        <p>Movimiento sutil del fondo del hero al hacer scroll.</p>
                        <ul class="functionality-list">
                            <li>Factor de movimiento 0.5x</li>
                            <li>RequestAnimationFrame</li>
                            <li>Límite de scroll (viewport)</li>
                            <li>Suavidad de 60fps</li>
                            <li>Sin librerías externas</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- TABLA COMPARATIVA -->
        <section id="comparativa">
            <div class="container">
                <div class="section-title">
                    <h2><i class="fas fa-table"></i> Comparativa de Mejoras</h2>
                    <p>Evolución del diseño y funcionalidades</p>
                </div>

                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th>Elemento</th>
                            <th>Versión Anterior</th>
                            <th>Versión Actual</th>
                            <th>Impacto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Sistema de Sombras</strong></td>
                            <td>3 niveles (sm, md, lg)</td>
                            <td>5 niveles (sm → 2xl)</td>
                            <td>Mayor profundidad visual</td>
                        </tr>
                        <tr>
                            <td><strong>Navbar</strong></td>
                            <td>Fondo sólido</td>
                            <td>Backdrop-filter blur</td>
                            <td>Efecto vidrio premium</td>
                        </tr>
                        <tr>
                            <td><strong>Botones Hero</strong></td>
                            <td>Color sólido</td>
                            <td>Gradiente + shimmer</td>
                            <td>Mayor contraste y atractivo</td>
                        </tr>
                        <tr>
                            <td><strong>Tarjetas</strong></td>
                            <td>Sin borde superior</td>
                            <td>Borde gradiente animado</td>
                            <td>Feedback hover sofisticado</td>
                        </tr>
                        <tr>
                            <td><strong>Iconos</strong></td>
                            <td>60px</td>
                            <td>65px</td>
                            <td>Mayor presencia visual</td>
                        </tr>
                        <tr>
                            <td><strong>Footer</strong></td>
                            <td>Sin decoración</td>
                            <td>Borde gradiente superior</td>
                            <td>Separación visual clara</td>
                        </tr>
                        <tr>
                            <td><strong>Social Links</strong></td>
                            <td>Texto con ícono</td>
                            <td>Botones circulares</td>
                            <td>Mejor affordance</td>
                        </tr>
                        <tr>
                            <td><strong>Scroll Animations</strong></td>
                            <td>Event listener básico</td>
                            <td>Intersection Observer</td>
                            <td>Rendimiento optimizado</td>
                        </tr>
                        <tr>
                            <td><strong>Parallax</strong></td>
                            <td>No existía</td>
                            <td>RAF optimizado</td>
                            <td>Profundidad y suavidad</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p><strong>Unidad Educativa Nacional Santa Rosalía</strong></p>
            <p>Forjando ciudadanos con valores y compromiso social</p>
            <p style="margin-top: 1.5rem; font-size: 0.9rem;">
                <i class="fas fa-code"></i> Desarrollado con HTML5, CSS3 y JavaScript ES6+
            </p>
            <p style="font-size: 0.85rem; color: var(--text-muted);">
                © <?php echo date('Y'); ?> - Todos los derechos reservados |
                Documento: <?php echo basename(__FILE__); ?>
            </p>

            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="mailto:info@school.edu.ve" aria-label="Email"><i class="fas fa-envelope"></i></a>
            </div>
        </div>
    </footer>

</body>

</html>