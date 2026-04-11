/**
 * ARCHIVO: main.js
 * PROYECTO: Sitio Web Institucional - U.E.N. Santa Rosalía
 * DESCRIPCIÓN: Lógica interactiva, animaciones y gestión de estado persistente.
 * VERSIÓN: 1.0.0
 * AUTORES: Luis Enrique Melendez Montilla, Anghelo Ramirez
 * FECHA ACTUALIZACIÓN: 09/04/2026
 *
 * FUNCIONALIDADES PRINCIPALES:
 * 1. Modo oscuro/claro con persistencia en localStorage
 * 2. Navegación sticky optimizada con RequestAnimationFrame
 * 3. Menú móvil full-screen con animaciones fluidas
 * 4. Revelado de elementos al hacer scroll (Intersection Observer)
 * 5. Efecto parallax suave en sección Hero
 * 6. Gestión de modales y bloqueo de scroll
 * 7. Calendario escolar interactivo y dinámico
 *
 * ENFOQUE: Rendimiento de alto nivel y accesibilidad (Web Vitals).
 */

'use strict';

document.addEventListener('DOMContentLoaded', () => {

    /* --- MODO OSCURO / CLARO --- */
    // Funcionalidad: Permite al usuario cambiar entre tema claro y oscuro
    // Persistencia: Guarda la preferencia en localStorage para recordarla en futuras visitas
    // Elementos: Botón de toggle con ícono que cambia según el estado

    const themeToggle = document.querySelector('#theme-toggle');
    const themeIcon = themeToggle?.querySelector('i');

    // Verificar preferencia guardada en localStorage al cargar la página
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (themeIcon) {
            themeIcon.classList.replace('fa-moon', 'fa-sun');
        }
    }

    // Evento de clic para cambiar el tema - Mejorado para móviles
    if (themeToggle) {
        // Añadir solo el evento click, los navegadores modernos manejan bien el touch en botones
        themeToggle.addEventListener('click', handleThemeToggle);

        function handleThemeToggle(e) {
            // Prevenir eventos duplicados en móviles
            e.preventDefault();
            e.stopPropagation();

            document.body.classList.toggle('dark-mode');

            // Cambiar ícono y guardar preferencia en localStorage
            if (document.body.classList.contains('dark-mode')) {
                themeIcon.classList.replace('fa-moon', 'fa-sun');
                localStorage.setItem('theme', 'dark');
            } else {
                themeIcon.classList.replace('fa-sun', 'fa-moon');
                localStorage.setItem('theme', 'light');
            }
        }
    }

    /* --- NAVEGACIÓN STICKY ANIMADA --- */
    // Funcionalidad: Barra de navegación que cambia de estilo al hacer scroll
    // Optimización: Usa RequestAnimationFrame para mejor rendimiento y evitar sobrecarga de eventos
    // Comportamiento: Aparece más compacta y con sombra al hacer scroll hacia abajo

    const navbar = document.querySelector('#main-nav');

    // Función optimizada para manejar el scroll con RequestAnimationFrame
    // Esto evita que el evento de scroll se dispare demasiadas veces, mejorando el rendimiento
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                const scrollPos = window.scrollY;
                if (scrollPos > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
                ticking = false;
            });
            ticking = true;
        }
    });

    /* --- MENÚ MÓVIL RESPONSIVE --- */
    // Funcionalidad: Menú hamburguesa para dispositivos móviles
    // Comportamiento: Al hacer clic, el menú se despliega o se oculta
    // Iconos: Cambia entre íconos de hamburguesa y X según el estado
    // Cierre automático: Al hacer clic en un enlace, el menú se cierra automáticamente

    const mobileMenuBtn = document.querySelector('#mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    const links = document.querySelectorAll('.nav-link');

    if (mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            const icon = mobileMenuBtn.querySelector('i');
            if (navLinks.classList.contains('active')) {
                icon.classList.replace('fa-bars', 'fa-times');
            } else {
                icon.classList.replace('fa-times', 'fa-bars');
            }
        });

        // Cerrar menú automáticamente al hacer clic en un enlace
        links.forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                mobileMenuBtn.querySelector('i').classList.replace('fa-times', 'fa-bars');
            });
        });
    }

    /* --- ANIMACIONES DE REVELACIÓN (REVEAL ON SCROLL) --- */
    // Funcionalidad: Animaciones de aparición al hacer scroll
    // Tecnología: Intersection Observer API para mejor rendimiento
    // Comportamiento: Los elementos aparecen con efecto de desvanecimiento al entrar en el viewport
    // Optimización: Deja de observar los elementos una vez que han sido revelados

    /**
     * Utilizamos Intersection Observer para detectar cuando los elementos entran
     * en el campo visual del usuario (viewport). Es mucho más eficiente que
     * manejar eventos de scroll directos, ya que no dispara eventos constantemente.
     */
    const reveals = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                // Dejamos de observar una vez que el elemento ha sido revelado
                // para mejorar el rendimiento
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15, // Se activa cuando el 15% del elemento es visible
        rootMargin: '0px 0px -30px 0px' // Margen de seguridad para la entrada
    });

    // Observar todos los elementos con clase 'reveal'
    reveals.forEach(reveal => revealObserver.observe(reveal));

    /* --- EFECTO PARALLAX SUAVE EN HERO --- */
    // Funcionalidad: Movimiento sutil del fondo del hero al hacer scroll
    // Comportamiento: Crea sensación de profundidad con efecto parallax
    // Optimización: Usa RequestAnimationFrame para rendimiento suave

    const heroSection = document.querySelector('.hero');
    let heroTicking = false;

    if (heroSection) {
        window.addEventListener('scroll', () => {
            if (!heroTicking) {
                window.requestAnimationFrame(() => {
                    const scrollPos = window.scrollY;
                    if (scrollPos < window.innerHeight) {
                        // Mover el fondo ligeramente más lento que el scroll
                        heroSection.style.backgroundPositionY = `${scrollPos * 0.5}px`;
                    }
                    heroTicking = false;
                });
                heroTicking = true;
            }
        });
    }

    /* --- MANEJO DE ERRORES Y CASOS EXTREMOS --- */
    // Ejemplo de validación de formulario para un sistema de admisión (mockup)
    const setupFormValidation = () => {
        const admissionForm = document.querySelector('#admission-form');

        if (!admissionForm) return; // Caso extremo: El formulario no existe en el DOM

        admissionForm.addEventListener('submit', (e) => {
            e.preventDefault();

            try {
                // Lógica de validación aquí
                console.log('Procesando solicitud de admisión...');
                // Simulación de éxito
                alert('¡Solicitud enviada correctamente! Nos contactaremos pronto.');
            } catch (error) {
                // Manejo de errores
                console.error('Error procesando formulario:', error);
                alert('Ocurrió un error inesperado. Por favor, intente de nuevo más tarde.');
            }
        });
    };

    setupFormValidation();

    /* --- MODAL CALENDARIO ESCOLAR --- */
    // Funcionalidad: Ventana modal que muestra el calendario escolar
    // Comportamiento: Se abre al hacer clic en el botón "Calendario Escolar"
    // Cierre: Se puede cerrar con el botón X o al hacer clic fuera del contenido
    // Scroll: Se bloquea el scroll del fondo mientras el modal está abierto

    const modal = document.querySelector('#modal-calendario');
    const btnCalendario = document.querySelector('#btn-calendario');
    const closeBtn = document.querySelector('.close-modal');

    if (btnCalendario && modal) {
        // Abrir modal al hacer clic en el botón
        btnCalendario.addEventListener('click', (e) => {
            e.preventDefault();
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Evita el scroll del fondo
        });

        // Cerrar modal al hacer clic en el botón X
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });

        // Cerrar modal al hacer clic fuera del contenido
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }

    /* --- CALENDARIO DINÁMICO NAVEGABLE --- */
    // Funcionalidad: Calendario interactivo que se genera dinámicamente con JavaScript
    // Características:
    // - Navegación entre años (anterior/siguiente)
    // - Resaltado de días festivos nacionales
    // - Diferenciación de fines de semana
    // - Generación automática de días y meses

    let displayedYear = 2026;

    // Feriados con fecha fija en Venezuela (formato MM-DD)
    const fixedHolidays = {
        "01-01": "Año Nuevo",
        "01-06": "Día de Reyes",
        "01-15": "Día del Maestro",
        "03-19": "Día de San José",
        "04-19": "Declaración de la Independencia",
        "05-01": "Día del Trabajador",
        "06-24": "Batalla de Carabobo",
        "07-05": "Firma del Acta de la Independencia",
        "07-24": "Natalicio de Simón Bolívar",
        "08-15": "Asunción de Nuestra Señora",
        "09-11": "Día de la Virgen de Coromoto",
        "10-12": "Día de la Resistencia Indígena",
        "11-01": "Día de Todos los Santos",
        "12-08": "Inmaculada Concepción",
        "12-24": "Nochebuena",
        "12-25": "Navidad"
    };

    // Algunos feriados movibles para años cercanos (Carnaval/Semana Santa)
    // Para simplificar en este proyecto universitario, usaremos estos:
    const movableHolidays = {
        "2026": { "02-16": "Carnaval", "02-17": "Carnaval", "04-02": "Jueves Santo", "04-03": "Viernes Santo" },
        "2027": { "02-08": "Carnaval", "02-09": "Carnaval", "03-25": "Jueves Santo", "03-26": "Viernes Santo" },
        "2028": { "02-28": "Carnaval", "02-29": "Carnaval", "04-13": "Jueves Santo", "04-14": "Viernes Santo" }
    };

    const generateCalendar = (year) => {
        const container = document.querySelector('#calendar-container');
        const display = document.querySelector('#current-year-display');
        if (!container || !display) return;

        display.textContent = `Calendario ${year}`;

        const months = [
            "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
        ];

        let html = '';
        months.forEach((monthName, index) => {
            const firstDay = new Date(year, index, 1).getDay();
            const daysInMonth = new Date(year, index + 1, 0).getDate();

            html += `
                <div class="calendar-month">
                    <h4>${monthName}</h4>
                    <div class="calendar-days-header">
                        <div>D</div><div>L</div><div>M</div><div>M</div><div>J</div><div>V</div><div>S</div>
                    </div>
                    <div class="calendar-days-grid">
            `;

            for (let i = 0; i < firstDay; i++) {
                html += `<div class="calendar-day empty"></div>`;
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const monthKey = String(index + 1).padStart(2, '0');
                const dayKey = String(day).padStart(2, '0');
                const fixedKey = `${monthKey}-${dayKey}`;

                let holidayName = fixedHolidays[fixedKey];

                // Buscar si hay feriado movible registrado para este año
                if (movableHolidays[year] && movableHolidays[year][fixedKey]) {
                    holidayName = movableHolidays[year][fixedKey];
                }

                const dayOfWeek = new Date(year, index, day).getDay();
                const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;

                let classes = 'calendar-day';
                if (holidayName) classes += ' holiday';
                if (isWeekend) classes += ' weekend';

                html += `<div class="${classes}" ${holidayName ? `title="${holidayName}"` : ''}>${day}</div>`;
            }

            html += `</div></div>`;
        });
        container.innerHTML = html;
    };

    // Controles de Navegación
    const btnNext = document.querySelector('#next-year');
    const btnPrev = document.querySelector('#prev-year');

    if (btnNext && btnPrev) {
        btnNext.addEventListener('click', () => {
            displayedYear++;
            generateCalendar(displayedYear);
        });
        btnPrev.addEventListener('click', () => {
            displayedYear--;
            generateCalendar(displayedYear);
        });
    }

    generateCalendar(displayedYear);

    // Mensaje de consola para desarrollo y depuración
    console.info('Sistema de inicio escolar de Academia Cambiar cargado con éxito. (Proyecto Univ)');
});
