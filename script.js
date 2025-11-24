document.addEventListener('DOMContentLoaded', () => {
  // Corrige referencia a style.css si viene con slash (por seguridad)
  const link = document.querySelector('link[href$="/style.css"], link[href$="style.css"]');
  if (link && link.getAttribute('href')?.startsWith('/')) link.setAttribute('href', 'style.css');

  function showToast(text, timeout = 3000) {
    let t = document.querySelector('.toast');
    if (!t) {
      t = document.createElement('div');
      t.className = 'toast';
      document.body.appendChild(t);
    }
    t.textContent = text;
    t.classList.add('show');
    clearTimeout(t.__to);
    t.__to = setTimeout(() => t.classList.remove('show'), timeout);
  }

  const forms = Array.from(document.querySelectorAll('form'));
  forms.forEach((form, i) => {
    // add center-form class (in case markup missing)
    form.classList.add('center-form');

    const card = document.createElement('section');
    card.className = 'form-card';
    // determine title
    const prev = form.previousElementSibling;
    let titleText = form.dataset.title || 'Formulario';
    if (prev && /^H[1-6]$/.test(prev.tagName)) {
      titleText = prev.textContent.trim();
      prev.remove();
    } else if (form.getAttribute('action')) {
      const a = form.getAttribute('action').replace(/^\//, '');
      if (a) titleText = decodeURIComponent(a);
    }

    const header = document.createElement('div');
    header.className = 'card-title';
    header.innerHTML = `<strong>${titleText}</strong><button type="button" class="toggle" aria-expanded="true" aria-label="Colapsar formulario">−</button>`;

    const body = document.createElement('div');
    body.className = 'card-body';

    // wrap form in card (but keep center-form for widths)
    form.parentNode.insertBefore(card, form);
    card.appendChild(header);
    card.appendChild(body);
    body.appendChild(form);

    // add entrance animation with slight stagger
    setTimeout(() => {
      card.classList.add('animate');
      form.classList.add('animate');
    }, 60 * i);

    const toggle = header.querySelector('.toggle');
    toggle.addEventListener('click', () => {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      card.classList.toggle('collapsed', expanded);
      toggle.setAttribute('aria-expanded', String(!expanded));
      toggle.textContent = expanded ? '+' : '−';
    });

    Array.from(form.querySelectorAll('input, textarea, select')).forEach((input) => {
      if (!input.name && input.id) input.name = input.id;
      if (!input.placeholder) {
        const lbl = form.querySelector(`label[for="${input.id}"]`);
        if (lbl) input.placeholder = lbl.textContent.trim();
      }
      input.addEventListener('input', () => input.classList.toggle('has-value', String(input.value).trim().length > 0));
      input.addEventListener('blur', () => {
        if (input.required && String(input.value).trim().length === 0) input.classList.add('invalid');
        else input.classList.remove('invalid');
      });
    });

    let submit = form.querySelector('button[type="submit"], input[type="submit"]');
    if (!submit) {
      submit = document.createElement('button');
      submit.type = 'submit';
      submit.textContent = 'Enviar';
      submit.className = 'btn';
      form.appendChild(submit);
    }

    if (!form.querySelector('.controls')) {
      const controls = document.createElement('div');
      controls.className = 'controls';
      if (submit.parentNode) controls.appendChild(submit);
      const resetBtn = document.createElement('button');
      resetBtn.type = 'button';
      resetBtn.className = 'btn secondary';
      resetBtn.textContent = 'Limpiar';
      resetBtn.addEventListener('click', () => {
        form.reset();
        form.querySelectorAll('.invalid').forEach(e => e.classList.remove('invalid'));
        showToast('Campos limpiados');
      });
      controls.appendChild(resetBtn);
      form.appendChild(controls);
    }

    form.addEventListener('submit', (ev) => {
      const required = Array.from(form.querySelectorAll('[required]'));
      const invalids = required.filter(r => String(r.value || '').trim().length === 0);
      if (invalids.length) {
        ev.preventDefault();
        invalids.forEach(i => i.classList.add('invalid'));
        showToast('Por favor complete los campos requeridos.');
        card.animate([{ transform: 'translateX(0)' }, { transform: 'translateX(-6px)' }, { transform: 'translateX(6px)' }, { transform: 'translateX(0)' }], { duration: 250 });
        return;
      }
      showToast('Enviando...');
    });

    form.setAttribute('novalidate', '');
  });

  // pequeño hook para limpiar historia clínica con botón externo
  const hcReset = document.getElementById('hc-reset');
  if (hcReset) {
    const hcForm = document.getElementById('historiaForm');
    hcReset.addEventListener('click', () => {
      hcForm.reset();
      hcForm.querySelectorAll('.invalid').forEach(e => e.classList.remove('invalid'));
      showToast('Historia limpiada');
    });
  }

  // Sistema de bienvenida y sesión de usuario
  (function() {
    // Verificar si el usuario está autenticado mediante una petición AJAX
    fetch('php/check_session.php')
      .then(response => response.json())
      .catch(() => ({ authenticated: false }))
      .then(data => {
        if (data.authenticated && data.nombre) {
          // Mostrar información de sesión en la navbar
          const userSessionDiv = document.getElementById('userSessionDiv');
          const welcomeMessage = document.getElementById('welcomeMessage');
          const welcomeModal = document.getElementById('welcomeModal');
          const welcomeText = document.getElementById('welcomeText');
          const closeWelcomeBtn = document.getElementById('closeWelcomeBtn');

          if (userSessionDiv && welcomeMessage) {
            userSessionDiv.style.display = 'block';
            welcomeMessage.textContent = `¡Hola, ${data.nombre}!`;
          }

          // Mostrar modal de bienvenida solo si es la primera carga
          if (welcomeModal && welcomeText && !sessionStorage.getItem('welcomeShown')) {
            welcomeText.textContent = `¡Hola ${data.nombre}! Bienvenido a Odes Odontólogos. Nos alegra verte de nuevo.`;
            welcomeModal.style.display = 'flex';
            sessionStorage.setItem('welcomeShown', 'true');

            if (closeWelcomeBtn) {
              closeWelcomeBtn.addEventListener('click', () => {
                welcomeModal.style.display = 'none';
              });
              // Cerrar también al hacer clic fuera del modal
              welcomeModal.addEventListener('click', (e) => {
                if (e.target === welcomeModal) {
                  welcomeModal.style.display = 'none';
                }
              });
            }
          }
        }
      });
  })();
});