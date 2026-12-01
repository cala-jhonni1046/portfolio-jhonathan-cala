/* =============================================
   Portafolio - Interacciones JavaScript
   Scroll suave, animaciones al aparecer, scroll spy,
   menú móvil, botón volver arriba y spotlight de tarjetas.
   ============================================= */
(function () {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Marca que JS está disponible para activar las animaciones (guard .js)
  document.documentElement.classList.add('js');

  /* =============================================
     MENÚ MÓVIL (hamburguesa)
     ============================================= */
  const navToggle = document.querySelector('.nav-toggle');
  const navList = document.querySelector('.nav__list');

  function closeMobileMenu() {
    if (!navList || !navToggle) return;
    navList.classList.remove('active');
    navToggle.classList.remove('active');
    navToggle.setAttribute('aria-expanded', 'false');
    navToggle.setAttribute('aria-label', 'Abrir menú de navegación');
  }

  if (navToggle && navList) {
    navToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = navList.classList.toggle('active');
      navToggle.classList.toggle('active', isOpen);
      navToggle.setAttribute('aria-expanded', String(isOpen));
      navToggle.setAttribute('aria-label', isOpen ? 'Cerrar menú de navegación' : 'Abrir menú de navegación');
    });

    // Cerrar al pulsar un enlace del menú
    navList.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', closeMobileMenu);
    });

    // Cerrar al hacer clic fuera del menú
    document.addEventListener('click', (e) => {
      if (!navToggle.contains(e.target) && !navList.contains(e.target)) {
        closeMobileMenu();
      }
    });

    // Cerrar con la tecla Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMobileMenu();
    });

    // Restablecer al pasar a escritorio
    window.addEventListener('resize', () => {
      if (window.innerWidth > 768) closeMobileMenu();
    });
  }

  /* =============================================
     DESPLEGABLE DE DESCARGA DE CV
     Cierra el menú al hacer clic fuera, elegir un PDF o pulsar Escape.
     ============================================= */
  const cvDropdown = document.getElementById('cv-dropdown');
  if (cvDropdown) {
    document.addEventListener('click', (e) => {
      if (cvDropdown.open && !cvDropdown.contains(e.target)) {
        cvDropdown.removeAttribute('open');
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && cvDropdown.open) {
        cvDropdown.removeAttribute('open');
      }
    });

    cvDropdown.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        cvDropdown.removeAttribute('open');
      });
    });
  }

  /* =============================================
     SCROLL SUAVE ENTRE SECCIONES
     Respeta la altura del header fijo y la
     preferencia de movimiento reducido.
     ============================================= */
  const header = document.querySelector('.header');
  const headerHeight = header ? header.offsetHeight : 72;

  const anchorLinks = document.querySelectorAll('a.js-anchor[href^="#"]');
  anchorLinks.forEach((link) => {
    link.addEventListener('click', (e) => {
      const id = link.getAttribute('href');
      if (!id || id.length < 2) return;

      const target = document.querySelector(id);
      if (!target) return;

      e.preventDefault();
      const top = Math.max(target.getBoundingClientRect().top + window.pageYOffset - headerHeight, 0);
      window.scrollTo({
        top,
        behavior: prefersReducedMotion ? 'auto' : 'smooth',
      });
    });
  });

  /* =============================================
     ANIMACIONES AL APARECER (reveal on scroll)
     Los elementos con .reveal entran con fade+slide
     cuando llegan al viewport. Las tarjetas de un
     mismo grupo se escalonan con un pequeño retraso.
     ============================================= */
  function staggerReveals() {
    document.querySelectorAll('[data-group]').forEach((group) => {
      const items = group.querySelectorAll('.reveal');
      items.forEach((item, i) => {
        item.style.animationDelay = `${Math.min(i * 90, 480)}ms`;
      });
    });
  }

  // Las barras de habilidades parten de 0 y se llenan al ver la tarjeta
  const skillFills = document.querySelectorAll('.skill-card__fill');
  skillFills.forEach((fill) => {
    fill.style.width = '0';
  });

  function animateSkillBar(el) {
    const fill = el.querySelector('.skill-card__fill');
    if (!fill) return;
    const target = parseInt(fill.getAttribute('aria-valuenow'), 10);
    if (!Number.isNaN(target)) {
      requestAnimationFrame(() => {
        fill.style.width = `${target}%`;
      });
    }
  }

  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;

      const el = entry.target;
      el.classList.add('is-visible');

      // Barras de habilidades
      if (el.classList.contains('skill-card')) {
        animateSkillBar(el);
      }

      // Al terminar la animación se libera para que los hovers funcionen
      const onAnimationEnd = () => {
        el.classList.remove('is-visible');
        el.classList.add('is-done');
        el.style.animationDelay = '';
        el.removeEventListener('animationend', onAnimationEnd);
      };
      el.addEventListener('animationend', onAnimationEnd, { once: true });

      observer.unobserve(el);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });

  document.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));
  staggerReveals();

  /* =============================================
     NAVEGACIÓN ACTIVA (scroll spy)
     Resalta el enlace de la sección visible.
     ============================================= */
  const sectionTargets = document.querySelectorAll('[data-section]');
  const sectionLinks = Array.prototype.filter.call(
    document.querySelectorAll('.nav__link'),
    (link) => (link.getAttribute('href') || '').startsWith('#')
  );

  function setActiveLink(id) {
    sectionLinks.forEach((link) => {
      link.classList.toggle('is-active', link.getAttribute('href') === `#${id}`);
    });
  }

  const spyObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        setActiveLink(entry.target.id);
      }
    });
  }, { rootMargin: '-40% 0px -55% 0px', threshold: 0 });

  sectionTargets.forEach((section) => spyObserver.observe(section));

  /* =============================================
     BOTÓN VOLVER ARRIBA
     ============================================= */
  const backToTop = document.getElementById('back-to-top');

  if (backToTop) {
    const toggleButton = () => {
      backToTop.classList.toggle('is-visible', window.pageYOffset > 450);
    };

    window.addEventListener('scroll', toggleButton, { passive: true });
    toggleButton();

    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });
  }

  /* =============================================
     SPOTLIGHT EN TARJETAS
     Un resplandor sutil sigue al cursor dentro de
     las tarjetas (solo en dispositivos con cursor).
     ============================================= */
  const spotlightCards = document.querySelectorAll('.card-spotlight');

  const pointerFine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (pointerFine) {
    spotlightCards.forEach((card) => {
      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
        card.style.setProperty('--my', `${e.clientY - rect.top}px`);
      });
    });
  }

  /* =============================================
     CHATBOT IA CON GOOGLE GEMINI (TEXTO + VOZ STT/TTS)
     ============================================= */
  const chatbot = document.getElementById('chatbot');
  if (chatbot) {
    const endpoint = chatbot.getAttribute('data-endpoint') || '/chatbot/message';
    const csrfToken = chatbot.getAttribute('data-csrf') || '';
    const toggleBtn = document.getElementById('chatbot-toggle');
    const closeBtn = document.getElementById('chatbot-close');
    const chatWindow = document.getElementById('chatbot-window');
    const messagesEl = document.getElementById('chatbot-messages');
    const suggestionsEl = document.getElementById('chatbot-suggestions');
    const formEl = document.getElementById('chatbot-form');
    const inputEl = document.getElementById('chatbot-input');
    const sendBtn = document.getElementById('chatbot-send-btn');
    const micBtn = document.getElementById('chatbot-mic-btn');
    const ttsToggleBtn = document.getElementById('chatbot-tts-toggle');
    const voiceBar = document.getElementById('chatbot-voice-bar');
    const voiceLabel = document.getElementById('chatbot-voice-label');
    const voiceStopBtn = document.getElementById('chatbot-voice-stop');
    const statusText = document.getElementById('chatbot-status-text');

    const chatHistory = [];
    let isSending = false;
    let isListening = false;
    let ttsEnabled = true;
    let lastInputWasVoice = false;

    // --- Síntesis de voz (Text-to-Speech) ---
    const synth = 'speechSynthesis' in window ? window.speechSynthesis : null;
    let preferredVoice = null;

    function loadSpanishVoice() {
      if (!synth) return;
      const voices = synth.getVoices();
      if (!voices.length) return;
      preferredVoice =
        voices.find((v) => /es[-_](AR|MX|ES|419|US)/i.test(v.lang) && /natural|google|microsoft/i.test(v.name)) ||
        voices.find((v) => /es[-_](AR|ES|MX|419)/i.test(v.lang)) ||
        voices.find((v) => /^es/i.test(v.lang)) ||
        null;
    }

    if (synth) {
      loadSpanishVoice();
      if (typeof synth.onvoiceschanged !== 'undefined') {
        synth.onvoiceschanged = loadSpanishVoice;
      }
    }

    function cleanTextForSpeech(text) {
      return String(text || '')
        .replace(/```[\s\S]*?```/g, '')
        .replace(/`([^`]+)`/g, '$1')
        .replace(/\[([^\]]+)\]\(([^)]+)\)/g, '$1')
        .replace(/https?:\/\/\S+/g, '')
        .replace(/[*_#~>|]/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
    }

    function hideVoiceBar() {
      if (!voiceBar) return;
      voiceBar.hidden = true;
      voiceBar.classList.remove('is-listening');
      if (statusText) statusText.textContent = 'Gemini AI · Texto y Voz';
    }

    function showVoiceBar(label, listeningMode) {
      if (!voiceBar || !voiceLabel) return;
      voiceLabel.textContent = label;
      voiceBar.classList.toggle('is-listening', Boolean(listeningMode));
      voiceBar.hidden = false;
    }

    function stopSpeaking() {
      if (synth && (synth.speaking || synth.pending)) {
        synth.cancel();
      }
      if (!isListening) {
        hideVoiceBar();
      }
    }

    function speakText(rawText, forceSpeak) {
      if (!synth) return;
      if (!ttsEnabled && !forceSpeak) return;

      const clean = cleanTextForSpeech(rawText);
      if (!clean) return;

      stopSpeaking();

      const utterance = new SpeechSynthesisUtterance(clean);
      utterance.lang = (preferredVoice && preferredVoice.lang) || 'es-AR';
      if (preferredVoice) {
        utterance.voice = preferredVoice;
      }
      utterance.rate = 1.02;
      utterance.pitch = 1.0;

      utterance.onstart = () => {
        showVoiceBar('🔊 Respondiendo en voz alta...', false);
        if (statusText) statusText.textContent = 'Hablando...';
      };

      utterance.onend = () => {
        if (!isListening) hideVoiceBar();
      };

      utterance.onerror = () => {
        if (!isListening) hideVoiceBar();
      };

      synth.speak(utterance);
    }

    if (ttsToggleBtn) {
      ttsToggleBtn.addEventListener('click', () => {
        ttsEnabled = !ttsEnabled;
        ttsToggleBtn.classList.toggle('is-active', ttsEnabled);
        ttsToggleBtn.setAttribute('aria-pressed', String(ttsEnabled));
        ttsToggleBtn.setAttribute(
          'title',
          ttsEnabled
            ? 'Respuestas por voz activadas (clic para silenciar)'
            : 'Respuestas por voz silenciadas (clic para activar)'
        );
        if (!ttsEnabled) {
          stopSpeaking();
        }
      });
    }

    // --- Reconocimiento de voz (Speech-to-Text) ---
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition || null;
    let recognition = null;

    if (SpeechRecognition && micBtn) {
      recognition = new SpeechRecognition();
      recognition.lang = 'es-AR';
      recognition.continuous = false;
      recognition.interimResults = true;
      recognition.maxAlternatives = 1;

      recognition.onstart = () => {
        isListening = true;
        stopSpeaking();
        micBtn.classList.add('is-listening');
        micBtn.setAttribute('aria-pressed', 'true');
        showVoiceBar('🎤 Escuchando... hablá ahora', true);
        if (statusText) statusText.textContent = 'Escuchando micrófono...';
      };

      recognition.onresult = (event) => {
        let interimTranscript = '';
        let finalTranscript = '';

        for (let i = event.resultIndex; i < event.results.length; i++) {
          const transcript = event.results[i][0].transcript;
          if (event.results[i].isFinal) {
            finalTranscript += transcript;
          } else {
            interimTranscript += transcript;
          }
        }

        if (inputEl) {
          inputEl.value = (finalTranscript || interimTranscript).trim();
        }

        if (finalTranscript.trim()) {
          lastInputWasVoice = true;
          sendMessage(finalTranscript.trim(), true);
        }
      };

      recognition.onerror = (event) => {
        isListening = false;
        micBtn.classList.remove('is-listening');
        micBtn.setAttribute('aria-pressed', 'false');
        hideVoiceBar();

        if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
          appendMessage('Para hablar por voz, permití el acceso al micrófono en tu navegador.', 'bot', false);
        }
      };

      recognition.onend = () => {
        isListening = false;
        micBtn.classList.remove('is-listening');
        micBtn.setAttribute('aria-pressed', 'false');
        if (!synth || !synth.speaking) {
          hideVoiceBar();
        }
      };

      micBtn.addEventListener('click', () => {
        if (isSending) return;
        if (isListening) {
          recognition.stop();
        } else {
          try {
            recognition.start();
          } catch (e) {
            recognition.stop();
          }
        }
      });
    } else if (micBtn) {
      micBtn.addEventListener('click', () => {
        appendMessage('Tu navegador actual no soporta reconocimiento de voz (probá en Chrome o Edge). Podés escribirme por texto.', 'bot', false);
      });
    }

    if (voiceStopBtn) {
      voiceStopBtn.addEventListener('click', () => {
        if (isListening && recognition) {
          recognition.stop();
        }
        stopSpeaking();
      });
    }

    // --- Abrir / Cerrar ventana del chat ---
    function setChatOpen(open) {
      chatbot.classList.toggle('is-open', open);
      if (toggleBtn) toggleBtn.setAttribute('aria-expanded', String(open));
      if (chatWindow) chatWindow.setAttribute('aria-hidden', String(!open));
      if (open && inputEl) {
        setTimeout(() => inputEl.focus(), 150);
      } else if (!open) {
        if (isListening && recognition) recognition.stop();
        stopSpeaking();
      }
    }

    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        const isOpen = chatbot.classList.contains('is-open');
        setChatOpen(!isOpen);
      });
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', () => setChatOpen(false));
    }

    // --- Renderizado de mensajes ---
    function scrollToBottom() {
      if (messagesEl) {
        messagesEl.scrollTop = messagesEl.scrollHeight;
      }
    }

    function appendMessage(text, sender, autoSpeak) {
      if (!messagesEl) return;

      const wrapper = document.createElement('div');
      wrapper.className = `chatbot__msg chatbot__msg--${sender}`;

      const bubble = document.createElement('div');
      bubble.className = 'chatbot__bubble';
      bubble.textContent = text;
      wrapper.appendChild(bubble);

      if (sender === 'bot' && synth) {
        const speakBtn = document.createElement('button');
        speakBtn.type = 'button';
        speakBtn.className = 'chatbot__speak-btn';
        speakBtn.innerHTML = '🔊 Escuchar';
        speakBtn.addEventListener('click', () => speakText(text, true));
        wrapper.appendChild(speakBtn);
      }

      messagesEl.appendChild(wrapper);
      scrollToBottom();

      if (sender === 'bot' && autoSpeak) {
        speakText(text, false);
      }
    }

    function showTypingIndicator() {
      if (!messagesEl) return null;
      const wrapper = document.createElement('div');
      wrapper.className = 'chatbot__msg chatbot__msg--bot';
      wrapper.innerHTML = '<div class="chatbot__bubble"><div class="chatbot__typing"><span></span><span></span><span></span></div></div>';
      messagesEl.appendChild(wrapper);
      scrollToBottom();
      return wrapper;
    }

    async function sendMessage(rawText, fromVoice) {
      const message = String(rawText || '').trim();
      if (!message || isSending) return;

      isSending = true;
      lastInputWasVoice = Boolean(fromVoice);

      if (inputEl) inputEl.value = '';
      if (sendBtn) sendBtn.disabled = true;
      if (suggestionsEl) suggestionsEl.style.display = 'none';

      if (isListening && recognition) {
        recognition.stop();
      }
      stopSpeaking();

      appendMessage(message, 'user', false);
      const typingNode = showTypingIndicator();

      try {
        const response = await fetch(endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({
            message,
            history: chatHistory.slice(-10),
          }),
        });

        const data = await response.json().catch(() => ({}));
        if (typingNode) typingNode.remove();

        if (response.ok && data.reply) {
          chatHistory.push({ role: 'user', text: message });
          chatHistory.push({ role: 'model', text: data.reply });
          appendMessage(data.reply, 'bot', ttsEnabled || lastInputWasVoice);
        } else {
          const errMsg = data.error || 'Ocurrió un inconveniente al consultar al asistente. Intentá de nuevo en unos segundos.';
          appendMessage(errMsg, 'bot', false);
        }
      } catch (err) {
        if (typingNode) typingNode.remove();
        appendMessage('No se pudo conectar con el servidor. Verificá tu conexión e intentá nuevamente.', 'bot', false);
      } finally {
        isSending = false;
        if (sendBtn) sendBtn.disabled = false;
      }
    }

    if (formEl) {
      formEl.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!inputEl) return;
        sendMessage(inputEl.value, false);
      });
    }

    if (suggestionsEl) {
      suggestionsEl.querySelectorAll('.chatbot__chip').forEach((chip) => {
        chip.addEventListener('click', () => {
          const prompt = chip.getAttribute('data-prompt');
          if (prompt) sendMessage(prompt, false);
        });
      });
    }
  }
})();