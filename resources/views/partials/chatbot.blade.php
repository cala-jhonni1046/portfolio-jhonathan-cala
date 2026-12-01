<!-- ============================================
     WIDGET FLOTANTE: CHATBOT CON GOOGLE GEMINI (TEXTO + VOZ)
     ============================================ -->
<div class="chatbot" id="chatbot" data-endpoint="{{ route('chatbot.message', [], false) }}" data-csrf="{{ csrf_token() }}">
  <!-- Botón flotante para abrir/cerrar el asistente -->
  <button type="button" class="chatbot__toggle" id="chatbot-toggle" aria-label="Abrir asistente virtual con IA" aria-expanded="false" aria-controls="chatbot-window">
    <span class="chatbot__toggle-pulse" aria-hidden="true"></span>
    <!-- Tooltip flotante al pasar el mouse -->
    <span class="chatbot__tooltip" role="tooltip">¿Preguntas? Hablá con mi asistente IA</span>
    <!-- Badge discreto de estado IA online -->
    <span class="chatbot__badge" aria-hidden="true">
      <span class="chatbot__badge-dot"></span>IA
    </span>
    <!-- Ícono SVG de robot asistente IA -->
    <svg class="chatbot__icon-open chatbot__robot-svg" width="32" height="32" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <!-- Antena -->
      <line x1="12" y1="7" x2="12" y2="3.8" stroke="#0f172a" stroke-width="1.8" stroke-linecap="round"/>
      <circle cx="12" cy="2.8" r="1.5" fill="#ffffff" stroke="#0f172a" stroke-width="0.8"/>
      <!-- Orejas laterales -->
      <rect x="1.6" y="10.8" width="2.4" height="4.8" rx="1.2" fill="#0f172a"/>
      <rect x="20" y="10.8" width="2.4" height="4.8" rx="1.2" fill="#0f172a"/>
      <!-- Cabeza redondeada minimalista -->
      <rect x="4" y="6.8" width="16" height="12.6" rx="4.8" fill="#0f172a" stroke="rgba(255,255,255,0.28)" stroke-width="0.9"/>
      <!-- Visor interior -->
      <rect x="6.2" y="9.4" width="11.6" height="7.4" rx="2.8" fill="#1e293b"/>
      <!-- Ojos luminosos -->
      <circle class="chatbot__robot-eye" cx="9.4" cy="12.6" r="1.45" fill="#38bdf8"/>
      <circle class="chatbot__robot-eye" cx="14.6" cy="12.6" r="1.45" fill="#38bdf8"/>
      <circle cx="9.85" cy="12.1" r="0.45" fill="#e0f2fe"/>
      <circle cx="15.05" cy="12.1" r="0.45" fill="#e0f2fe"/>
      <!-- Sonrisa amigable -->
      <path d="M9.8 15.1c.65.65 1.4.95 2.2.95s1.55-.3 2.2-.95" stroke="#7dd3fc" stroke-width="1.25" stroke-linecap="round"/>
    </svg>
    <!-- Ícono de cerrar -->
    <svg class="chatbot__icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <line x1="18" y1="6" x2="6" y2="18"/>
      <line x1="6" y1="6" x2="18" y2="18"/>
    </svg>
  </button>

  <!-- Ventana del chatbot -->
  <section class="chatbot__window" id="chatbot-window" role="dialog" aria-label="Asistente virtual de Jonatan Cala" aria-hidden="true">
    <!-- Cabecera -->
    <header class="chatbot__header">
      <div class="chatbot__header-info">
        <div class="chatbot__avatar" aria-hidden="true">
          <svg class="chatbot__robot-svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <line x1="12" y1="7" x2="12" y2="3.8" stroke="#0f172a" stroke-width="1.8" stroke-linecap="round"/>
            <circle cx="12" cy="2.8" r="1.5" fill="#ffffff" stroke="#0f172a" stroke-width="0.8"/>
            <rect x="1.6" y="10.8" width="2.4" height="4.8" rx="1.2" fill="#0f172a"/>
            <rect x="20" y="10.8" width="2.4" height="4.8" rx="1.2" fill="#0f172a"/>
            <rect x="4" y="6.8" width="16" height="12.6" rx="4.8" fill="#0f172a" stroke="rgba(255,255,255,0.28)" stroke-width="0.9"/>
            <rect x="6.2" y="9.4" width="11.6" height="7.4" rx="2.8" fill="#1e293b"/>
            <circle cx="9.4" cy="12.6" r="1.45" fill="#38bdf8"/>
            <circle cx="14.6" cy="12.6" r="1.45" fill="#38bdf8"/>
            <circle cx="9.85" cy="12.1" r="0.45" fill="#e0f2fe"/>
            <circle cx="15.05" cy="12.1" r="0.45" fill="#e0f2fe"/>
            <path d="M9.8 15.1c.65.65 1.4.95 2.2.95s1.55-.3 2.2-.95" stroke="#7dd3fc" stroke-width="1.25" stroke-linecap="round"/>
          </svg>
        </div>
        <div>
          <h3 class="chatbot__title">Asistente IA · Jonatan</h3>
          <span class="chatbot__status">
            <span class="chatbot__status-dot"></span>
            <span id="chatbot-status-text">Gemini AI · Texto y Voz</span>
          </span>
        </div>
      </div>

      <div class="chatbot__header-actions">
        <!-- Botón activar/silenciar lectura por voz (TTS) -->
        <button type="button" class="chatbot__action-btn is-active" id="chatbot-tts-toggle" title="Respuestas por voz activadas (clic para silenciar)" aria-label="Alternar respuestas por voz" aria-pressed="true">
          <svg class="chatbot__tts-on" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/>
            <path d="M15.54 8.46a5 5 0 0 1 0 7.07"/>
            <path d="M19.07 4.93a10 10 0 0 1 0 14.14"/>
          </svg>
          <svg class="chatbot__tts-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/>
            <line x1="23" y1="9" x2="17" y2="15"/>
            <line x1="17" y1="9" x2="23" y2="15"/>
          </svg>
        </button>

        <!-- Botón minimizar/cerrar -->
        <button type="button" class="chatbot__action-btn" id="chatbot-close" title="Cerrar chat" aria-label="Cerrar asistente">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"/>
            <line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </button>
      </div>
    </header>

    <!-- Historial de mensajes -->
    <div class="chatbot__messages" id="chatbot-messages" role="log" aria-live="polite">
      <div class="chatbot__msg chatbot__msg--bot">
        <div class="chatbot__bubble">
          ¡Hola! 👋 Soy el asistente con IA de <strong>Jonatan Cala</strong>. Podés escribirme o hablarme con el micrófono 🎤 para consultarme sobre sus proyectos, tecnologías, experiencia o contacto.
        </div>
      </div>

      <!-- Sugerencias rápidas -->
      <div class="chatbot__suggestions" id="chatbot-suggestions">
        <button type="button" class="chatbot__chip" data-prompt="¿Cuáles son los proyectos destacados de Jonatan?">🚀 Proyectos destacados</button>
        <button type="button" class="chatbot__chip" data-prompt="¿Qué tecnologías y habilidades domina Jonatan?">💻 Stack tecnológico</button>
        <button type="button" class="chatbot__chip" data-prompt="¿Cómo puedo contactar a Jonatan Cala?">📬 Cómo contactarlo</button>
      </div>
    </div>

    <!-- Barra de estado de voz (visible cuando escucha o habla) -->
    <div class="chatbot__voice-bar" id="chatbot-voice-bar" hidden>
      <span class="chatbot__voice-wave" aria-hidden="true">
        <span></span><span></span><span></span><span></span>
      </span>
      <span class="chatbot__voice-label" id="chatbot-voice-label">Escuchando... hablá ahora</span>
      <button type="button" class="chatbot__voice-stop" id="chatbot-voice-stop">Detener</button>
    </div>

    <!-- Formulario de entrada (Texto + Micrófono) -->
    <form class="chatbot__form" id="chatbot-form" autocomplete="off">
      <button type="button" class="chatbot__mic-btn" id="chatbot-mic-btn" title="Hablar por micrófono" aria-label="Hablar por micrófono" aria-pressed="false">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
          <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
          <line x1="12" y1="19" x2="12" y2="23"/>
          <line x1="8" y1="23" x2="16" y2="23"/>
        </svg>
      </button>

      <input
        type="text"
        id="chatbot-input"
        class="chatbot__input"
        placeholder="Escribí o hablá con el micrófono..."
        maxlength="1000"
        aria-label="Mensaje para el asistente"
      >

      <button type="submit" class="chatbot__send-btn" id="chatbot-send-btn" title="Enviar mensaje" aria-label="Enviar mensaje">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="22" y1="2" x2="11" y2="13"/>
          <polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </button>
    </form>
  </section>
</div>
