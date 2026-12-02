
<!-- ════════════════════════════════════════════
     SECCIÓN: INICIO
     ════════════════════════════════════════════ -->
     <section id="hero" class="hero section" data-section data-section-label="Inicio">
       <!-- Figuras decorativas de fondo con efecto blur -->
       <div class="hero__bg" aria-hidden="true">
         <div class="hero__shape hero__shape--1"></div>
         <div class="hero__shape hero__shape--2"></div>
         <div class="hero__shape hero__shape--3"></div>
       </div>
       <div class="container hero__inner">
         <!-- Columna izquierda: texto y botones -->
         <div class="hero__content">
           <p class="hero__greeting">Hola, soy</p>
           <h1 class="hero__title">
             <span class="hero__name">Jonatan Cala</span>
             <span class="hero__role">Full Stack Developer</span>
           </h1>
           <p class="hero__description">
             Desarrollador full stack apasionado por crear aplicaciones web robustas y escalables.
             Especializado en Java, Spring Boot y tecnologías frontend modernas.
             Transformo ideas en soluciones digitales eficientes.
           </p>
           <!-- Botones de acción principal -->
           <div class="hero__actions">
             <a href="#contacto" class="btn btn--primary">
               <!-- Ícono SVG de sobre para el botón de contacto -->
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
               Contáctame
             </a>
             <a href="#proyectos" class="btn btn--outline">
               <!-- Ícono SVG de carpeta para ver proyectos -->
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
               Ver Proyectos
             </a>
             <!-- Menú desplegable para descargar CV en Español o Inglés -->
             <details class="cv-dropdown" id="cv-dropdown">
               <summary class="btn btn--outline cv-dropdown__trigger" aria-label="Descargar currículum en PDF">
                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                 Descargar CV
                 <svg class="cv-dropdown__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
               </summary>
               <div class="cv-dropdown__menu" role="menu">
                 <a href="{{ asset('cv/CV-Jonatan-Cala-ES.pdf') }}" download="CV-Jonatan-Cala-ES.pdf" class="cv-dropdown__item" role="menuitem">
                   <span class="cv-dropdown__badge">ES</span>
                   <span>Español (PDF)</span>
                 </a>
                 <a href="{{ asset('cv/CV-Jonatan-Cala-EN.pdf') }}" download="CV-Jonatan-Cala-EN.pdf" class="cv-dropdown__item" role="menuitem">
                   <span class="cv-dropdown__badge">EN</span>
                   <span>Inglés (PDF)</span>
                 </a>
               </div>
             </details>
           </div>
           <!-- Redes sociales -->
           <div class="hero__social">
             <a href="https://github.com/cala-jhonni1046" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="GitHub">
               <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12 24 5.37 18.63 0 12 0z"/></svg>
             </a>
             <a href="https://www.linkedin.com/in/jhonni-cala-196730308" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn">
               <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
             </a>
             <a href="mailto:calajhonni@gmail.com?subject=Contacto%20desde%20tu%20Portafolio" class="social-link" aria-label="Enviar correo a calajhonni@gmail.com" title="calajhonni@gmail.com">
               <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></polyline></svg>
             </a>
             <a href="https://wa.me/5492612136410?text=Hola%20Jonatan%2C%20vi%20tu%20portafolio%20y%20me%20gustar%C3%ADa%20ponerme%20en%20contacto%20con%20vos." target="_blank" rel="noopener noreferrer" class="social-link social-link--whatsapp" aria-label="Escribir por WhatsApp a Jonatan Cala" title="WhatsApp · Respuesta rápida">
               <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.71 1.46h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.17-3.42-8.42zM12.05 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.89-9.9 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/></svg>
             </a>
           </div>
         </div>
 
         <!-- Columna derecha: foto de perfil -->
         <div class="hero__image">
           <div class="hero__image-wrapper">
             <!--
               =============================================
               IMPORTANTE: Coloca tu foto de perfil aquí
               =============================================
               1. Guarda tu foto en la carpeta: img/profile.jpg
               2. Asegúrate que sea cuadrada (misma alto y ancho)
               3. Tamaño recomendado: 640x640 píxeles
               4. Cambia profile.svg por profile.jpg en src
 
               Ejemplo:
               <img src="img/profile.jpg" alt="Foto de Jonatan Cala" ...>
             -->
             <img src="/perfil.jpeg" alt="Foto de perfil de Jonatan Cala" class="hero__photo" width="320" height="320" loading="eager">
             <!-- Indicador de disponibilidad -->
             <div class="hero__status">
               <span class="hero__status-dot"></span>
               Disponible para proyectos
             </div>
           </div>
         </div>
</div>
      </section>
<!-- / SECCIÓN: INICIO -->
