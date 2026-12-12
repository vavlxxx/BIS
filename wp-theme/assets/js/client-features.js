/* Shared client-requested interactions. */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form.contact-form, #projectConsultationForm, #turnkeyCalcForm').forEach(form => {
    form.noValidate = true;
    // Preserve custom field validation, but require explicit consent before any AJAX handler.
    form.addEventListener('submit', event => {
      const consent = form.querySelector('input[type="checkbox"][name="privacy"][required]');
      if (consent && !consent.checked) {
        event.preventDefault();
        event.stopImmediatePropagation();
        consent.reportValidity();
      }
    }, true);
    form.querySelectorAll('input:not([type="hidden"]), textarea, select').forEach(field => {
      field.addEventListener('blur', () => validateField(field));
      field.addEventListener('input', () => { if (field.getAttribute('aria-invalid') === 'true') validateField(field); });
    });
  });
  document.querySelectorAll('.open-estimate-modal').forEach(button => {
    if (button.textContent.includes('Рассчитать смету и сроки')) button.classList.add('bis-estimate-action');
  });
  document.querySelectorAll('[data-gallery-section]').forEach(section => {
    const cards = [...section.querySelectorAll('[data-gallery-kind]')];
    const buttons = [...section.querySelectorAll('[data-gallery-filter]')];
    buttons.forEach(button => button.addEventListener('click', () => {
      const kind = button.dataset.galleryFilter;
      buttons.forEach(item => {
        const active = item === button;
        item.setAttribute('aria-pressed', String(active));
        item.classList.toggle('btn-primary', active); item.classList.toggle('btn-outline', !active);
      });
      cards.forEach(card => {
        card.hidden = kind !== 'all' && card.dataset.galleryKind !== kind;
      });
      section.querySelector('[data-gallery-empty]').hidden = cards.some(card => !card.hidden);
    }));
    initGalleryViewer(section);
  });
  document.querySelectorAll('[data-faq-section]').forEach(section => {
    const buttons = [...section.querySelectorAll('[data-faq-filter]')];
    buttons.forEach(button => button.addEventListener('click', () => {
      buttons.forEach(item => {
        const active = item === button;
        item.setAttribute('aria-pressed', String(active));
        item.classList.toggle('btn-primary', active); item.classList.toggle('btn-outline', !active);
      });
      section.querySelectorAll('[data-faq-categories]').forEach(item => {
        item.hidden = button.dataset.faqFilter !== 'all' && !item.dataset.faqCategories.split(',').includes(button.dataset.faqFilter);
        if (item.hidden) {
          item.open = false;
          if (item.classList.contains('active')) {
            item.classList.remove('active');
            const ans = item.querySelector('.faq-answer');
            if (ans) {
              ans.style.maxHeight = '0px';
              ans.style.overflow = 'hidden';
            }
          }
        }
      });
    }));
  });
  const message = document.querySelector('[data-service-message]');
  if (message) {
    const key = `bis_service_message_${message.dataset.serviceMessage}`;
    let shown = false; try { shown = sessionStorage.getItem(key) === '1'; } catch (e) {}
    if (!shown) window.setTimeout(() => {
      message.hidden = false;
      document.body.classList.add('bis-service-message-visible');
      void message.offsetWidth;
      requestAnimationFrame(() => message.classList.add('is-visible'));
      try { sessionStorage.setItem(key, '1'); } catch (e) {}
    }, 1200);
    const dismiss = () => { message.classList.remove('is-visible'); message.hidden = true; document.body.classList.remove('bis-service-message-visible'); };
    message.querySelectorAll('[data-service-message-close], .callback-btn, .bis-service-message__social').forEach(el => el.addEventListener('click', dismiss));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') dismiss(); });
  }
  // Modal focus and keyboard return for the newly global callback form.
  const callback = document.getElementById('callbackOverlay');
  if (callback) {
    callback.setAttribute('role','dialog'); callback.setAttribute('aria-modal','true'); callback.setAttribute('aria-label','Заказать обратный звонок');
    let trigger;
    document.querySelectorAll('.callback-btn, .callback-btn-mobile').forEach(button => button.addEventListener('click', (e) => { if (button.tagName === 'A') e.preventDefault(); trigger = button; requestAnimationFrame(() => callback.querySelector('input')?.focus()); }));
    callback.addEventListener('keydown', event => {
      if (event.key !== 'Tab') return;
      const items = [...callback.querySelectorAll('button, input, textarea, a[href]')].filter(el => !el.disabled && el.offsetParent !== null);
      const first = items[0], last = items.at(-1);
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
      if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
    });
    new MutationObserver(() => { if (!callback.classList.contains('active')) trigger?.focus(); }).observe(callback, {attributes:true,attributeFilter:['class']});
  }
});

function initGalleryViewer(section) {
  const dialog = section.querySelector('[data-gallery-dialog]');
  if (!dialog?.showModal) return;

  const media = dialog.querySelector('[data-gallery-media]');
  const closeButton = dialog.querySelector('[data-gallery-close]');
  const status = dialog.querySelector('[data-gallery-status]');
  const error = dialog.querySelector('[data-gallery-error]');
  const original = dialog.querySelector('[data-gallery-original]');
  const steps = [...dialog.querySelectorAll('[data-gallery-step]')];
  const photoLinks = [...section.querySelectorAll('[data-gallery-photo]')];
  let photos = [];
  let photoIndex = 0;
  let trigger;
  let swipeStart;

  const showMedia = (link, isVideo) => {
    const element = document.createElement(isVideo ? 'video' : 'img');
    const title = link.dataset.galleryTitle;
    if (isVideo) {
      element.controls = true;
      element.playsInline = true;
      element.setAttribute('aria-label', title || 'Видео');
      const poster = link.querySelector('img')?.src;
      if (poster) element.poster = poster;
    } else {
      element.alt = title || 'Фото';
    }

    error.hidden = true;
    original.href = link.href;
    element.addEventListener('error', () => {
      if (media.contains(element)) error.hidden = false;
    });
    status.textContent = photos.length > 1
      ? `${photoIndex + 1} / ${photos.length} · ${title}`
      : title;
    media.replaceChildren(element);
    element.src = link.href;
    if (isVideo) element.play().catch(() => {});
  };

  const step = (direction) => {
    if (photos.length < 2) return;
    photoIndex = (photoIndex + direction + photos.length) % photos.length;
    showMedia(photos[photoIndex], false);
  };

  section.querySelectorAll('[data-gallery-photo], [data-gallery-video]').forEach(link => {
    link.addEventListener('click', event => {
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || dialog.open) return;
      event.preventDefault();
      trigger = link;
      const isVideo = link.hasAttribute('data-gallery-video');
      photos = isVideo ? [] : photoLinks.filter(photo => !photo.closest('[data-gallery-kind]').hidden);
      photoIndex = photos.indexOf(link);
      steps.forEach(button => { button.hidden = photos.length < 2; });
      dialog.showModal();
      showMedia(link, isVideo);
    });
  });

  steps.forEach(button => button.addEventListener('click', () => step(Number(button.dataset.galleryStep))));
  closeButton.addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
  dialog.addEventListener('keydown', event => {
    if (photos.length < 2 || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
    event.preventDefault();
    step(event.key === 'ArrowLeft' ? -1 : 1);
  });
  media.addEventListener('pointerdown', event => {
    swipeStart = photos.length > 1 && event.pointerType === 'touch' && event.isPrimary
      ? { x: event.clientX, y: event.clientY }
      : null;
  });
  media.addEventListener('pointerup', event => {
    if (!swipeStart || !event.isPrimary) return;
    const dx = event.clientX - swipeStart.x;
    const dy = event.clientY - swipeStart.y;
    swipeStart = null;
    if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) step(dx < 0 ? 1 : -1);
  });
  media.addEventListener('pointercancel', () => { swipeStart = null; });
  dialog.addEventListener('close', () => {
    const video = media.querySelector('video');
    if (video) {
      video.pause();
      video.removeAttribute('src');
      video.load();
    }
    media.replaceChildren();
    swipeStart = null;
    trigger?.focus({ preventScroll: true });
  });
}
