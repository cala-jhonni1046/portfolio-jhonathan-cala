<!DOCTYPE html>
<!-- ============================================
  Layout principal del portafolio
  Comparte: metadatos, estilos, navbar y footer.
  El contenido de cada página se inyecta en
  @section('content').
  ============================================ -->
<html lang="es">
<head>
  <!-- === METADATOS BÁSICOS === -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- === SEO (optimización para buscadores) === -->
  <meta name="description" content="Portfolio profesional de desarrollador full stack. Especializado en Java, Spring Boot, HTML5, CSS3 y MySQL.">
  <meta name="keywords" content="desarrollador full stack, java, spring boot, portfolio, desarrollador web">
  <meta name="author" content="Jonatan Cala">

  <!-- === OPEN GRAPH (para compartir en redes sociales) === -->
  <meta property="og:title" content="Jonatan Cala | Full Stack Developer">
  <meta property="og:description" content="Portfolio profesional de desarrollador full stack con experiencia en tecnologías modernas.">
  <meta property="og:type" content="website">
  <meta name="theme-color" content="#0f172a">

  <!-- === TÍTULO DE LA PÁGINA (aparece en la pestaña del navegador) === -->
  <title>@yield('title', 'Jonatan Cala | Full Stack Developer')</title>

  <!-- === HOJA DE ESTILOS === -->
  <link rel="stylesheet" href="/style.css?v={{ filemtime(public_path('style.css')) }}">

  <!-- === FAVICON (ícono de la pestaña) === -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='6' fill='%2338bdf8'/%3E%3Ctext x='16' y='22' font-family='monospace' font-size='18' font-weight='bold' fill='%230f172a' text-anchor='middle'%3EJC%3C/text%3E%3C/svg%3E">
</head>
<body>

  <!-- ==========================================
  HEADER / BARRA DE NAVEGACIÓN SUPERIOR
  Se mantiene fija en la parte superior al hacer scroll
  ========================================== -->
  <header class="header" role="banner">
    <div class="container header__inner">
      <!-- Logo: muestra las iniciales con estilo de código -->
      <a href="#hero" class="logo js-anchor" aria-label="Ir al inicio">
        <span class="logo__text">&lt;<span class="logo__accent">JC</span>/&gt;</span>
      </a>

      <!-- Navegación principal: enlaces a las secciones de la landing -->
      <nav class="nav" role="navigation" aria-label="Navegación principal">
        <ul class="nav__list">
          <li class="nav__item"><a href="#hero" class="nav__link js-anchor">Inicio</a></li>
          <li class="nav__item"><a href="#sobremi" class="nav__link js-anchor">Sobre mí</a></li>
          <li class="nav__item"><a href="#habilidades" class="nav__link js-anchor">Habilidades</a></li>
          <li class="nav__item"><a href="#proyectos" class="nav__link js-anchor">Proyectos</a></li>
          <li class="nav__item"><a href="#experiencia" class="nav__link js-anchor">Experiencia</a></li>
          <li class="nav__item"><a href="#contacto" class="nav__link js-anchor">Contacto</a></li>
        </ul>
      </nav>

      <!-- Botón hamburguesa para menú móvil (solo visible en pantallas pequeñas) -->
      <button class="nav-toggle" aria-label="Abrir menú de navegación" aria-expanded="false">
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
      </button>
    </div>
  </header>

  <!-- ==========================================
  MAIN: contenido principal de cada página
  ========================================== -->
  <main role="main">
    @yield('content')
  </main>

  <!-- ==========================================
  FOOTER (Pie de página)
  Información adicional, enlaces y créditos
  ========================================== -->
  <footer class="footer" role="contentinfo">
    <div class="container">
      <!-- Grid superior: 3 columnas -->
      <div class="footer__inner">

        <!-- Columna 1: Marca y descripción -->
        <div class="footer__brand">
          <a href="#hero" class="logo js-anchor" aria-label="Ir al inicio">
            <span class="logo__text">&lt;<span class="logo__accent">JC</span>/&gt;</span>
          </a>
          <p class="footer__description">
            Full Stack Developer apasionado por crear soluciones tecnológicas innovadoras.
          </p>
        </div>

        <!-- Columna 2: Enlaces de navegación -->
        <div class="footer__links">
          <h3 class="footer__heading">Navegación</h3>
          <ul class="footer__nav">
            <li><a href="#hero" class="footer__link js-anchor">Inicio</a></li>
            <li><a href="#sobremi" class="footer__link js-anchor">Sobre mí</a></li>
            <li><a href="#habilidades" class="footer__link js-anchor">Habilidades</a></li>
            <li><a href="#proyectos" class="footer__link js-anchor">Proyectos</a></li>
            <li><a href="#experiencia" class="footer__link js-anchor">Experiencia</a></li>
            <li><a href="#contacto" class="footer__link js-anchor">Contacto</a></li>
          </ul>
        </div>

        <!-- Columna 3: Redes sociales -->
        <div class="footer__social">
          <h3 class="footer__heading">Redes sociales</h3>
          <div class="footer__social-links">
            <a href="https://github.com/cala-jhonni1046" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="GitHub">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12 24 5.37 18.63 0 12 0z"/></svg>
            </a>
            <a href="https://www.linkedin.com/in/jhonni-cala-196730308" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>
            <a href="mailto:calajhonni@gmail.com?subject=Contacto%20desde%20tu%20Portafolio" class="social-link" aria-label="Enviar correo a calajhonni@gmail.com" title="calajhonni@gmail.com">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </a>
            <a href="https://wa.me/5492612136410?text=Hola%20Jonatan%2C%20vi%20tu%20portafolio%20y%20me%20gustar%C3%ADa%20ponerme%20en%20contacto%20con%20vos." target="_blank" rel="noopener noreferrer" class="social-link social-link--whatsapp" aria-label="Escribir por WhatsApp a Jonatan Cala" title="WhatsApp · Respuesta rápida">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.71 1.46h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.17-3.42-8.42zM12.05 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.89-9.9 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/></svg>
            </a>
          </div>
        </div>
      </div>

      <!-- Barra inferior del footer -->
      <div class="footer__bottom">
        <p class="footer__copyright">&copy; 2026 Jonatan Cala. Todos los derechos reservados.</p>
        <p class="footer__credit">Diseñado con <span class="footer__heart" aria-label="amor">&hearts;</span> y código limpio</p>
      </div>
    </div>
  </footer>

  <!-- Botón flotante para volver arriba (controlado por js/main.js) -->
  <button class="back-to-top" id="back-to-top" type="button" aria-label="Volver arriba">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"/></svg>
  </button>

  @include('partials.chatbot')

  <!-- Script principal con las interacciones del portafolio -->
  <script src="/js/main.js?v={{ filemtime(public_path('js/main.js')) }}" defer></script>

</body>
</html>