/**
 * LUXOR NEGÓCIOS IMOBILIÁRIOS — Scripts do Site Institucional
 */
(function () {
  'use strict';

  // 1. Widget WhatsApp integrado ao CRM
  const waToggle = document.getElementById('luxorWaToggle');
  const waPopup = document.getElementById('luxorWaPopup');
  const waClose = document.getElementById('luxorWaClose');
  const waForm = document.getElementById('luxorWaForm');

  window.toggleLuxorWhatsApp = function (prefillMessage, propertyId) {
    if (!waPopup) return;
    if (prefillMessage) {
      const msgField = document.getElementById('wa_message');
      if (msgField) msgField.value = prefillMessage;
    }
    if (propertyId !== undefined) {
      const propField = document.getElementById('wa_property_id');
      if (propField) propField.value = propertyId || '';
    }
    waPopup.classList.toggle('open');
  };

  if (waToggle) {
    waToggle.addEventListener('click', function () {
      window.toggleLuxorWhatsApp();
    });
  }
  if (waClose && waPopup) {
    waClose.addEventListener('click', function () {
      waPopup.classList.remove('open');
    });
  }

  if (waForm) {
    waForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const name = (document.getElementById('wa_name')?.value || '').trim();
      const phone = (document.getElementById('wa_phone')?.value || '').trim();
      const message = (document.getElementById('wa_message')?.value || '').trim();
      const propertyId = document.getElementById('wa_property_id')?.value || '';
      const waNumber = waForm.dataset.whatsappNumber || '5527996968825';
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

      if (!name || !phone) return;

      try {
        await fetch('/api/whatsapp-lead', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({
            name: name,
            phone: phone,
            message: message,
            property_id: propertyId || null
          })
        });
      } catch (err) {
        // Continua abrindo o WhatsApp mesmo em caso de queda momentânea
      }

      const fullMsg = message + '\n\nNome: ' + name + '\nTelefone: ' + phone;
      const targetUrl = 'https://wa.me/' + waNumber.replace(/\D/g, '') + '?text=' + encodeURIComponent(fullMsg);
      window.open(targetUrl, '_blank', 'noopener');
      if (waPopup) waPopup.classList.remove('open');
    });
  }

  // 2. Banner de Cookies LGPD
  const cookieBanner = document.getElementById('luxorCookieBanner');
  const CONSENT_KEY = 'luxor_lgpd_cookies_v1';

  function hideCookieBanner() {
    if (cookieBanner) cookieBanner.classList.remove('show');
  }

  window.openCookiePreferences = function () {
    if (cookieBanner) cookieBanner.classList.add('show');
  };

  window.setLuxorCookieConsent = function (level) {
    try {
      localStorage.setItem(CONSENT_KEY, JSON.stringify({ level: level, ts: Date.now() }));
    } catch (err) {}
    hideCookieBanner();
  };

  if (cookieBanner) {
    let saved = null;
    try {
      saved = localStorage.getItem(CONSENT_KEY);
    } catch (err) {}
    if (!saved) {
      setTimeout(function () {
        cookieBanner.classList.add('show');
      }, 600);
    }
  }

  // 3. Filtro dinâmico de Bairros por Cidade
  const citySelects = document.querySelectorAll('[data-neighborhood-target]');
  citySelects.forEach(function (citySel) {
    citySel.addEventListener('change', async function () {
      const targetId = citySel.getAttribute('data-neighborhood-target');
      const targetSel = document.getElementById(targetId);
      if (!targetSel) return;

      const cityId = citySel.value;
      targetSel.innerHTML = '<option value="">Todos os bairros</option>';
      if (!cityId) return;

      try {
        const res = await fetch('/api/neighborhoods?city_id=' + encodeURIComponent(cityId));
        const json = await res.json();
        if (json.ok && Array.isArray(json.data)) {
          json.data.forEach(function (n) {
            const opt = document.createElement('option');
            opt.value = n.id;
            opt.textContent = n.name;
            targetSel.appendChild(opt);
          });
        }
      } catch (err) {}
    });
  });

  // 4. Galeria e Lightbox da Página do Imóvel
  const mainImg = document.getElementById('propertyMainImage');
  const lightbox = document.getElementById('luxorLightbox');
  const lightboxImg = document.getElementById('luxorLightboxImg');

  document.querySelectorAll('.property-thumb').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const src = btn.getAttribute('data-src');
      const alt = btn.getAttribute('data-alt') || '';
      if (mainImg && src) {
        mainImg.src = src;
        mainImg.alt = alt;
      }
      document.querySelectorAll('.property-thumb').forEach(function (b) {
        b.classList.remove('active');
      });
      btn.classList.add('active');
    });
  });

  if (mainImg && lightbox && lightboxImg) {
    mainImg.addEventListener('click', function () {
      lightboxImg.src = mainImg.src;
      lightboxImg.alt = mainImg.alt;
      lightbox.classList.add('open');
    });
    lightbox.addEventListener('click', function () {
      lightbox.classList.remove('open');
    });
  }
})();
