const backToTop = document.querySelector('.footer-up');
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');

backToTop.addEventListener('click', () => {
  document.querySelector('.header-logo').focus({ preventScroll: true });
  window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
});

const mobileLayout = matchMedia('(width <= 1024px)');
const services = document.querySelector('[data-services]');
if (services && services.querySelector('[data-service]')) {
  const controls = [...services.querySelectorAll('[data-service]')];
  services.querySelector('.services-list').style.setProperty('--service-count', controls.length);
  const preview = services.querySelector('.services-media');
  const previewNumber = preview.querySelector('.service-preview-number');
  let previewImage = preview.querySelector('img');
  let desktopSelected = null;
  let currentDesktop = null;
  let mobileSelected = controls[0];
  let request = 0;

  async function updateImage(control) {
    const version = ++request;
    const source = control || controls[0];
    preview.dataset.variant = source.dataset.serviceNumber || source.dataset.service;
    if (preview.matches('a') && source.matches('a')) preview.href = source.href;
    previewNumber.textContent = source.dataset.serviceNumber || source.dataset.service;
    if (!source.dataset.image) {
      if (previewImage) previewImage.remove();
      previewImage = null;
      return;
    }
    const image = new Image();
    image.className = 'cover';
    image.alt = source.querySelector('.service-name').textContent;
    image.src = source.dataset.image;
    try {
      await image.decode();
    } catch {
      return;
    }
    if (version !== request) return;
    if (previewImage) previewImage.replaceWith(image);
    else preview.prepend(image);
    previewImage = image;
  }

  function showDesktopService(control) {
    if (control === currentDesktop) return;
    currentDesktop = control;
    for (const item of controls) item.setAttribute('aria-pressed', String(item === control));
    updateImage(control);
  }

  function showMobileService(control) {
    mobileSelected = control;
    for (const item of controls) {
      const open = item === control;
      const panel = document.getElementById(`service-details-${item.dataset.service}`);
      panel.hidden = !open;
      item.setAttribute('aria-expanded', String(open));
      item.removeAttribute('aria-pressed');
      item.querySelector('use').setAttribute('href', `/assets/svg/sprite.svg#mobile-${open ? 'minus' : 'plus'}`);
    }
    preview.hidden = !control;
    if (control) {
      document.getElementById(`service-details-${control.dataset.service}`).append(preview);
      updateImage(control);
    } else {
      ++request;
      services.append(preview);
    }
  }

  function syncServiceLayout() {
    if (mobileLayout.matches) {
      for (const item of controls) item.setAttribute('aria-controls', `service-details-${item.dataset.service}`);
      showMobileService(mobileSelected);
    } else {
      for (const item of controls) {
        item.removeAttribute('aria-expanded');
        item.setAttribute('aria-controls', 'service-preview');
        item.setAttribute('aria-pressed', String(item === desktopSelected));
        item.querySelector('use').setAttribute('href', '/assets/svg/sprite.svg#service-plus');
        document.getElementById(`service-details-${item.dataset.service}`).hidden = true;
      }
      preview.hidden = false;
      services.append(preview);
      currentDesktop = desktopSelected;
      updateImage(desktopSelected);
    }
  }

  for (const control of controls) {
    control.addEventListener('pointerenter', event => {
      if (!mobileLayout.matches && event.pointerType === 'mouse') showDesktopService(control);
    });
    control.addEventListener('focus', () => { if (!mobileLayout.matches) showDesktopService(control); });
    control.addEventListener('click', event => {
      if (mobileLayout.matches) {
        event.preventDefault();
        showMobileService(control === mobileSelected ? null : control);
      } else {
        desktopSelected = control;
        showDesktopService(control);
      }
    });
  }
  services.addEventListener('pointerleave', event => {
    if (!mobileLayout.matches && event.pointerType === 'mouse') showDesktopService(desktopSelected || currentDesktop || controls[0]);
  });
  mobileLayout.addEventListener('change', syncServiceLayout);
  syncServiceLayout();
}

// Shared header, menu and contacts on all static frontend pages.
const menu = document.querySelector('.frontend-page .mobile-menu');
const menuToggle = document.querySelector('.frontend-page .header-menu-toggle');
if (menu && menuToggle) {
  const background = [document.querySelector('main'), document.querySelector('.site-footer')];
  const header = document.querySelector('.site-header');
  // Hero and Footer remain the content sources for the repeated menu blocks.
  const actions = menu.querySelector('[data-menu-actions]');
  const heroActions = document.querySelector('.hero-actions');
  if (heroActions) actions.replaceChildren(...[...heroActions.children].map(action => action.cloneNode(true)));
  const phones = document.querySelector('.footer-phones').cloneNode(true);
  phones.className = 'data phone';
  phones.querySelector('span').remove();
  const address = document.querySelector('.footer-contact-details').cloneNode(true);
  address.className = 'body small mobile-menu-address flex flex-column';
  menu.querySelector('[data-menu-contacts]').append(phones, address);
  const socials = document.querySelector('.footer-socials').cloneNode(true);
  socials.className = 'mobile-menu-socials flex flex-wrap label caps';
  menu.querySelector('[data-menu-socials]').replaceWith(socials);
  function setMenuOpen(open, restoreFocus = true) {
    // Keep the close button inside the modal's accessible subtree without duplicating the header.
    if (open) menu.prepend(header);
    else menu.before(header);
    menu.hidden = !open;
    document.body.classList.toggle('menu-open', open);
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.querySelector('use').setAttribute('href', `/assets/svg/sprite.svg#mobile-${open ? 'close' : 'menu'}`);
    for (const element of background) element.inert = open;
    if (open) menu.querySelector('summary').focus();
    else if (restoreFocus) menuToggle.focus({ preventScroll: true });
  }
  menuToggle.addEventListener('click', () => setMenuOpen(menu.hidden));
  menu.addEventListener('click', event => {
    if (event.target.closest('a[href], [data-estimate-open]')) setMenuOpen(false, false);
  });
  document.addEventListener('keydown', event => {
    if (menu.hidden) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      setMenuOpen(false);
    }
    if (event.key === 'Tab') {
      const focusable = [...menu.querySelectorAll('a[href], button, summary')].filter(el => el.getClientRects().length);
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault(); last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault(); first.focus();
      }
    }
  });
  mobileLayout.addEventListener('change', () => {
    if (!mobileLayout.matches) setMenuOpen(false, false);
  });
}

// Escape closes the active popup; preserve each dialog's existing close cleanup.
document.addEventListener('keydown', event => {
  if (event.key !== 'Escape' || event.isComposing) return;
  const dialogs = [...document.querySelectorAll('dialog[open]')];
  const activeDialog = document.activeElement?.closest('dialog[open]') || dialogs.at(-1);
  if (!activeDialog) return;
  event.preventDefault();
  event.stopPropagation();
  activeDialog.close();
}, true);

// Shared calculation dialog. Native showModal supplies modal focus containment/inertness.
const estimatePopup = document.querySelector('#estimate-popup');
if (estimatePopup) {
  const estimateForm = estimatePopup.querySelector('form');
  const estimateStatus = estimatePopup.querySelector('.estimate-form-status');
  const attachment = estimateForm.elements.attachment;
  const filename = estimatePopup.querySelector('.estimate-file-name');
  const success = document.createElement('section');
  success.className = 'estimate-success';
  success.hidden = true;
  success.setAttribute('role', 'status');
  success.innerHTML = '<h2 class="heading estimate-title" tabindex="-1">Заявка отправлена</h2><p class="body large">Спасибо за обращение! Мы свяжемся с вами по указанным контактам.</p>';
  estimateForm.after(success);

  const question = estimateForm.elements.question;
  const questionLabels = [
    ['#estimate-title', 'Задать вопрос'],
    ['#estimate-description', 'Оставьте контакты и напишите вопрос. Мы свяжемся с вами.'],
    ['[type="submit"] .button-text', 'Отправить вопрос'],
    ['.estimate-success h2', 'Вопрос отправлен']
  ].map(([selector, label]) => {
    const node = estimatePopup.querySelector(selector);
    return { node, label, original: node.textContent };
  });
  const setQuestionMode = active => {
    question.disabled = !active;
    question.closest('label').hidden = !active;
    for (const name of ['comment', 'work', 'object', 'attachment']) {
      estimateForm.querySelectorAll('[name="' + name + '"]').forEach(input => {
        input.closest('label').hidden = active;
        input.disabled = active;
      });
    }
    syncEstimateFields();
    for (const entry of questionLabels) entry.node.textContent = active ? entry.label : entry.original;
    estimateForm.setAttribute('aria-label', active ? 'Задать вопрос' : 'Запрос расчёта');
    estimatePopup.querySelector('[data-estimate-close]').setAttribute('aria-label', 'Закрыть');
  };
  let estimateOpener = null;
  let backdropPress = false;
  const syncEstimateFields = () => {
    estimatePopup.querySelectorAll('[data-estimate-desktop]').forEach(field => { field.disabled = mobileLayout.matches || (!question.disabled && field.name === 'object'); });
    estimatePopup.querySelectorAll('[data-estimate-mobile]').forEach(field => { field.disabled = !mobileLayout.matches || !question.disabled; });
    estimatePopup.querySelector('[data-estimate-name]').placeholder = mobileLayout.matches ? 'Как к вам обращаться' : 'Фамилия, имя';
  };
  syncEstimateFields();
  mobileLayout.addEventListener('change', syncEstimateFields);
  document.addEventListener('click', event => {
    const opener = event.target.closest('[data-estimate-open]');
    if (!opener || estimatePopup.open) return;
    event.preventDefault();
    estimateOpener = opener;
    setQuestionMode(opener.hasAttribute('data-question'));
    success.hidden = true;
    estimateForm.hidden = false;
    estimatePopup.classList.remove('estimate-sent');
    estimateStatus.hidden = true;
    estimateStatus.textContent = '';
    estimatePopup.showModal();
    document.documentElement.classList.add('estimate-open');
    estimateForm.scrollTop = 0;
    estimatePopup.querySelector('#estimate-title').focus({ preventScroll: true });
  });
  estimatePopup.querySelector('[data-estimate-close]').addEventListener('click', () => estimatePopup.close());
  const outsideEstimate = event => {
    const rect = estimatePopup.getBoundingClientRect();
    return event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom;
  };
  estimatePopup.addEventListener('pointerdown', event => { backdropPress = event.target === estimatePopup && outsideEstimate(event); });
  estimatePopup.addEventListener('click', event => {
    if (backdropPress && event.target === estimatePopup && outsideEstimate(event)) estimatePopup.close();
    backdropPress = false;
  });
  estimatePopup.addEventListener('close', () => {
    document.documentElement.classList.remove('estimate-open');
    const target = estimateOpener?.getClientRects().length ? estimateOpener : document.querySelector('.header-menu-toggle');
    target?.focus({ preventScroll: true });
  });
  attachment.addEventListener('change', () => {
    const file = attachment.files[0];
    const error = file && file.size > 20 * 1024 * 1024 ? 'Размер файла не должен превышать 20 МБ.'
      : file && !/\.(pdf|docx?|xlsx?|zip)$/i.test(file.name) ? 'Выберите PDF, DOC, DOCX, XLS, XLSX или ZIP.' : '';
    attachment.setCustomValidity(error);
    filename.textContent = error || file?.name || '';
    filename.hidden = !filename.textContent;
    if (error) attachment.reportValidity();
  });
  estimateForm.addEventListener('submit', async event => {
    event.preventDefault();
    if (!question.disabled && !question.value.trim()) {
      question.focus();
      return;
    }
    const submit = estimateForm.querySelector('[type="submit"]');
    submit.disabled = true;
    estimateStatus.hidden = false;
    estimateStatus.textContent = '';
    estimateStatus.hidden = true;
    try {
      const tokenResponse = await fetch('/includes/do_action.php', {credentials:'same-origin'});
      const token = await tokenResponse.json();
      const data = new FormData(estimateForm); data.set('token', token.token);
      data.set('page_url', location.href);
     
      const response = await fetch('/includes/do_action.php', {method:'POST', body:data, credentials:'same-origin'});
      const result = await response.json();
      estimateStatus.textContent = result.message;
      if (response.ok && result.ok) {
        estimateForm.reset();
        attachment.setCustomValidity(''); filename.textContent = ''; filename.hidden = true;
        estimateForm.hidden = true; success.hidden = false;
        estimatePopup.classList.add('estimate-sent');
        success.querySelector('h2').focus({preventScroll:true});
      }
    } catch {
      estimateStatus.textContent = 'Не удалось отправить заявку. Попробуйте позже или позвоните нам.';
    } finally { submit.disabled = false; status.hidden = !status.textContent; }
    estimateStatus.hidden = !success.hidden;
    if (success.hidden) estimateStatus.scrollIntoView({ block: 'nearest' });
  });
}

// Use the original mobile arrow glyph, preserving the desktop symbols on wider screens.
const homeArrowUses = [...document.querySelectorAll('.frontend-page :is(.hero-actions, .build-card-arrow, .project-arrow, .about-copy, .catalog-project-info, .catalog-service-description, .request-submit, .mobile-menu-actions) use')]
  .filter(use => use.getAttribute('href').endsWith('#arrow-link'));
function syncHomeArrows() {
  for (const use of homeArrowUses) use.setAttribute('href', `/assets/svg/sprite.svg#${mobileLayout.matches ? 'mobile-arrow' : 'arrow-link'}`);
}
mobileLayout.addEventListener('change', syncHomeArrows);
syncHomeArrows();

const buildTrack = document.querySelector('#build-items');
const buildScroll = document.querySelector('.build-scroll');
if (buildTrack && buildScroll) {
  const scrollControl = buildScroll.querySelector('input');
  const scrollLimit = () => buildTrack.scrollWidth - buildTrack.clientWidth;

  function syncBuildScroll() {
    const limit = scrollLimit();
    scrollControl.value = limit > 0 ? Math.round(buildTrack.scrollLeft / limit * 1000) : 0;
  }

  scrollControl.addEventListener('input', () => {
    buildTrack.scrollLeft = scrollControl.value / 1000 * scrollLimit();
  });
  buildTrack.addEventListener('scroll', syncBuildScroll, { passive: true });
  new ResizeObserver(syncBuildScroll).observe(buildTrack);
  buildTrack.classList.add('has-scroll-control');
  buildScroll.hidden = false;
  syncBuildScroll();
}

// The static request form has no delivery endpoint yet.
document.querySelector('.request-form')?.addEventListener('submit', event => {
  event.preventDefault();
});

// A horizontal mouse gesture triggers one animated card transition.
if (buildTrack) {
  let drag = null;
  let suppressClickUntil = 0;
  buildTrack.classList.add('mouse-drag-scroll');
  buildTrack.addEventListener('pointerdown', event => {
    if (event.pointerType !== 'mouse' || event.button !== 0 || buildTrack.scrollWidth <= buildTrack.clientWidth) return;
    suppressClickUntil = 0;
    drag = { id: event.pointerId, x: event.clientX, y: event.clientY, left: buildTrack.scrollLeft, active: false };
  });
  window.addEventListener('pointermove', event => {
    if (!drag || event.pointerId !== drag.id) return;
    if (!(event.buttons & 1)) { finishDrag(); return; }
    const dx = event.clientX - drag.x;
    if (!drag.active) {
      if (Math.abs(dx) < 24 || Math.abs(dx) < Math.abs(event.clientY - drag.y)) return;
      drag.active = true;
      const cards = [...buildTrack.children];
      const origin = cards[0].getBoundingClientRect().left;
      const limit = Math.max(0, buildTrack.scrollWidth - buildTrack.clientWidth);
      const stops = [...new Set(cards.map(card => Math.min(limit, card.getBoundingClientRect().left - origin)))];
      const target = dx < 0
        ? stops.find(stop => stop > drag.left + 1) ?? limit
        : [...stops].reverse().find(stop => stop < drag.left - 1) ?? 0;
      buildTrack.scrollTo({ left: target, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
      buildTrack.setPointerCapture(drag.id);
      buildTrack.classList.add('is-mouse-dragging');
      const selection = getSelection();
      if (selection?.anchorNode && buildTrack.contains(selection.anchorNode)) selection.removeAllRanges();
    }
    event.preventDefault();
    // Further movement in this gesture does not move the strip again.
  }, { passive: false });
  function finishDrag() {
    if (!drag) return;
    const { id, active } = drag;
    drag = null;
    if (active) suppressClickUntil = performance.now() + 400;
    buildTrack.classList.remove('is-mouse-dragging');
    if (buildTrack.hasPointerCapture(id)) buildTrack.releasePointerCapture(id);
  }
  window.addEventListener('pointerup', event => { if (event.pointerId === drag?.id) finishDrag(); });
  window.addEventListener('pointercancel', event => { if (event.pointerId === drag?.id) finishDrag(); });
  buildTrack.addEventListener('lostpointercapture', finishDrag);
  window.addEventListener('blur', finishDrag);
  buildTrack.addEventListener('dragstart', event => { if (drag) event.preventDefault(); });
  buildTrack.addEventListener('click', event => {
    if (performance.now() < suppressClickUntil) {
      event.preventDefault();
      event.stopImmediatePropagation();
      suppressClickUntil = 0;
    }
  }, true);
}

// Project case controls; all selectors are scoped to the detail page.
const casePage = document.querySelector('.case-page');
if (casePage) {
  const openDesktopDetail = casePage.querySelector('[data-case-open-desktop]');
  const setCaseDetailDefault = () => { if (openDesktopDetail) openDesktopDetail.open = !mobileLayout.matches; };
  setCaseDetailDefault();
  mobileLayout.addEventListener('change', setCaseDetailDefault);
  const gallery = casePage.querySelector('.case-gallery-track');
  const galleryRange = casePage.querySelector('.case-gallery-scroll input');
  const galleryLimit = () => Math.max(0, gallery.scrollWidth - gallery.clientWidth);
  const syncGalleryRange = () => {
    galleryRange.value = galleryLimit() ? gallery.scrollLeft / galleryLimit() * 1000 : 0;
    galleryRange.disabled = galleryLimit() === 0;
    galleryRange.style.setProperty('--gallery-thumb-size', Math.min(100, gallery.clientWidth / gallery.scrollWidth * 100) + '%');
  };
  gallery.addEventListener('scroll', syncGalleryRange, { passive: true });
  galleryRange.addEventListener('input', () => { gallery.scrollLeft = galleryLimit() * galleryRange.value / 1000; });
  new ResizeObserver(syncGalleryRange).observe(gallery);
  const lightbox = casePage.querySelector('.case-lightbox');
  const photos = [...gallery.querySelectorAll('[data-case-photo]')];
  const thumbs = lightbox.querySelector('.gallery-popup-thumbs');
  let photoIndex = 0;
  let galleryOpener = null;
  const showPhoto = index => {
    photoIndex = (index + photos.length) % photos.length;
    const photo = photos[photoIndex];
    const image = lightbox.querySelector('.gallery-active-image');
    image.src = photo.href;
    image.alt = photo.querySelector('img').alt;
    lightbox.querySelector('.gallery-popup-caption').textContent = photo.querySelector('.case-caption').textContent;
    lightbox.querySelector('.gallery-popup-count').textContent = `${photoIndex + 1} / ${photos.length}`;
    [...thumbs.children].forEach((button, i) => button.setAttribute('aria-pressed', String(i === photoIndex)));
    thumbs.children[photoIndex]?.scrollIntoView({ block: 'nearest', inline: 'nearest' });
  };
  photos.forEach((photo, index) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.setAttribute('aria-label', `Фото ${index + 1}: ${photo.querySelector('img').alt}`);
    const preview = document.createElement('span');
    const image = photo.querySelector('img').cloneNode();
    image.alt = '';
    preview.append(image); button.append(preview); thumbs.append(button);
    button.addEventListener('click', () => showPhoto(index));
    photo.addEventListener('click', event => {
      event.preventDefault(); galleryOpener = photo;
      lightbox.showModal(); document.documentElement.classList.add('gallery-open');
      showPhoto(index);
    });
  });
  lightbox.querySelector('[data-gallery-prev]').addEventListener('click', () => showPhoto(photoIndex - 1));
  lightbox.querySelector('[data-gallery-next]').addEventListener('click', () => showPhoto(photoIndex + 1));
  lightbox.addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
      event.preventDefault(); showPhoto(photoIndex + (event.key === 'ArrowRight' ? 1 : -1));
    }
  });
  lightbox.querySelector('[data-case-close]').addEventListener('click', () => lightbox.close());
  lightbox.addEventListener('close', () => {
    document.documentElement.classList.remove('gallery-open');
    galleryOpener?.focus({ preventScroll: true });
  });
  const shareURL = new URL(location.href);
  shareURL.hash = '';
  casePage.querySelector('[data-case-share="telegram"]').href = 'https://t.me/share/url?url=' + encodeURIComponent(shareURL.href) + '&text=' + encodeURIComponent(document.title);
  casePage.querySelector('[data-case-share="vk"]').href = 'https://vk.com/share.php?url=' + encodeURIComponent(shareURL.href);
  let copyStatusTimer;
  casePage.querySelector('[data-case-copy]').addEventListener('click', async () => {
    const status = casePage.querySelector('.case-copy-status');
    try {
      if (navigator.clipboard && isSecureContext) await navigator.clipboard.writeText(shareURL.href);
      else {
        const field = document.createElement('textarea');
        field.value = shareURL.href;
        field.style.position = 'fixed';
        field.style.opacity = '0';
        document.body.append(field);
        field.select();
        const copied = document.execCommand('copy');
        field.remove();
        if (!copied) throw new Error('Copy unavailable');
        casePage.querySelector('[data-case-copy]').focus({ preventScroll: true });
      }
      status.textContent = 'Ссылка скопирована';
    } catch { status.textContent = 'Скопируйте адрес из строки браузера'; }
    clearTimeout(copyStatusTimer);
    copyStatusTimer = setTimeout(() => { status.textContent = ''; }, 5000);
  });
}
// Warehouse service rows: all visible on desktop, one expanded row on mobile.
const warehouseWorks = document.querySelector('[data-warehouse-works]');
if (warehouseWorks) {
  const rows = [...warehouseWorks.querySelectorAll('.warehouse-work')];
  let selected = rows[0];
  const renderWarehouseWorks = () => {
    for (const row of rows) {
      const expanded = !mobileLayout.matches || row === selected;
      row.querySelector('.warehouse-work-toggle').setAttribute('aria-expanded', String(expanded));
      row.querySelector('.catalog-service-media').hidden = !expanded;
      row.querySelector('.catalog-service-description').hidden = !expanded;
    }
  };
  for (const row of rows) row.querySelector('.warehouse-work-toggle').addEventListener('click', () => {
    selected = selected === row ? null : row;
    renderWarehouseWorks();
  });
  mobileLayout.addEventListener('change', renderWarehouseWorks);
  renderWarehouseWorks();
}


// Partners move automatically and pause on hover.
for (const panel of document.querySelectorAll('.partners-panel')) {
  const rows = [...panel.querySelectorAll('.partners-row')];
  for (const row of rows) {
    const originals = [...row.children];
    const appendNext = () => {
      const clone = originals[row.children.length % originals.length].cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      if (clone.matches('a, button, [tabindex]')) clone.setAttribute('tabindex', '-1');
      clone.querySelectorAll('a, button, [tabindex]').forEach(el => el.setAttribute('tabindex', '-1'));
      row.append(clone);
    };
    if (originals.length) {
      const gap = parseFloat(getComputedStyle(row).columnGap) || 0;
      const tileWidth = originals[0].getBoundingClientRect().width || 160;
      const count = Math.ceil(Math.max(panel.clientWidth, 1920) / (tileWidth + gap)) + 2;
      while (row.children.length < count) appendNext();
    }
  }
  const tracks = rows.map(row => {
    const originals = [...row.children];
    for (let copy = 0; copy < 2; copy++) {
      for (const tile of originals) {
        const clone = tile.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        if (clone.matches('a, button, [tabindex]')) clone.setAttribute('tabindex', '-1');
        clone.querySelectorAll('a, button, [tabindex]').forEach(el => el.setAttribute('tabindex', '-1'));
        row.append(clone);
      }
    }
    return { row, count: originals.length, offset: 0 };
  });
  let frame = 0;
  let previous = 0;
  let hovered = false;
  function stop() {
    cancelAnimationFrame(frame);
    frame = 0;
    previous = 0;
  }
  function tick(now) {
    const elapsed = previous ? Math.min(now - previous, 50) / 1000 : 0;
    previous = now;
    for (const track of tracks) {
      const first = track.row.children[0];
      const next = track.row.children[track.count];
      const cycle = next && first ? next.offsetLeft - first.offsetLeft : 0;
      if (cycle > 0) {
        track.offset = (track.offset + elapsed * 28) % cycle;
        track.row.style.transform = `translateX(${-track.offset}px)`;
      }
    }
    frame = requestAnimationFrame(tick);
  }
  function start() {
    if (!hovered && !document.hidden && !reducedMotion.matches && !frame) frame = requestAnimationFrame(tick);
  }
  panel.addEventListener('pointerenter', event => {
    if (event.pointerType !== 'mouse') return;
    hovered = true;
    stop();
  });
  panel.addEventListener('pointerleave', () => { hovered = false; start(); });
  document.addEventListener('visibilitychange', () => { stop(); start(); });
  reducedMotion.addEventListener('change', () => { stop(); start(); });
  start();
}

// Catalog photo previews share the project gallery dialog.
const catalogViewer = document.querySelector('.projects-page .case-lightbox, .catalog-page:not(.case-page) .case-lightbox');
if (catalogViewer) {
  let items = [], selected = 0, opener;
  const rail = catalogViewer.querySelector('.gallery-popup-thumbs');
  function renderCatalogPhoto(index) {
    selected = (index + items.length) % items.length;
    const source = items[selected].querySelector('img');
    const image = catalogViewer.querySelector('.gallery-active-image');
    image.src = items[selected].href; image.alt = source.alt;
    catalogViewer.querySelector('.gallery-popup-caption').textContent = source.alt;
    catalogViewer.querySelector('.gallery-popup-count').textContent = `${selected + 1} / ${items.length}`;
    [...rail.children].forEach((button, i) => button.setAttribute('aria-pressed', String(i === selected)));
  }
  for (const group of document.querySelectorAll('.catalog-project-photos')) {
    const photos = [...group.querySelectorAll('a')];
    photos.forEach((photo, index) => photo.addEventListener('click', event => {
      event.preventDefault(); items = photos; opener = photo; rail.replaceChildren();
      photos.forEach((entry, i) => {
        const button = document.createElement('button'); button.type = 'button'; button.setAttribute('aria-label', `Фото ${i + 1}`);
        const span = document.createElement('span'); span.append(entry.querySelector('img').cloneNode()); button.append(span); rail.append(button);
        button.addEventListener('click', () => renderCatalogPhoto(i));
      });
      renderCatalogPhoto(index); catalogViewer.showModal(); document.documentElement.classList.add('gallery-open');
    }));
  }
  catalogViewer.querySelector('[data-gallery-prev]').addEventListener('click', () => renderCatalogPhoto(selected - 1));
  catalogViewer.querySelector('[data-gallery-next]').addEventListener('click', () => renderCatalogPhoto(selected + 1));
  catalogViewer.querySelector('[data-case-close]').addEventListener('click', () => catalogViewer.close());
  catalogViewer.addEventListener('keydown', event => { if (['ArrowLeft','ArrowRight'].includes(event.key)) { event.preventDefault(); renderCatalogPhoto(selected + (event.key === 'ArrowRight' ? 1 : -1)); } });
  catalogViewer.addEventListener('close', () => { document.documentElement.classList.remove('gallery-open'); opener?.focus({preventScroll:true}); });
}


// Russian telephone mask shared by popup and page forms.
function phone_mask(input) {
  input.classList.add('phone_mask');
  input.inputMode = 'tel';
  input.placeholder = '+7 (___) ___-__-__';
  function format() {
    let digits = input.value.replace(/\D/g, '');
    if (digits.startsWith('7') || digits.startsWith('8')) digits = digits.slice(1);
    digits = digits.slice(0, 10);
    let value = digits ? '+7 (' + digits.slice(0, 3) : '';
    if (digits.length >= 3) value += ') ';
    if (digits.length > 3) value += digits.slice(3, 6);
    if (digits.length > 6) value += '-' + digits.slice(6, 8);
    if (digits.length > 8) value += '-' + digits.slice(8, 10);
    input.value = value;
    input.setCustomValidity(value && digits.length !== 10 ? 'Введите телефон полностью: +7 и 10 цифр.' : '');
  }
  input.addEventListener('input', event => {
    // Remove a digit when backspace reaches a formatting separator.
    if (event.inputType === 'deleteContentBackward' && /[) -]$/.test(input.value)) {
      input.value = input.value.replace(/[) -]+$/, '').slice(0, -1);
    }
    format();
  });
  input.addEventListener('blur', format);
  input.form?.addEventListener('reset', () => input.setCustomValidity(''));
  if (input.value) format();
}
document.querySelectorAll('input[type="tel"], input.phone_mask').forEach(phone_mask);

// Embedded request forms use the same protected endpoint as the popup.
for (const form of document.querySelectorAll('form.request-form')) {
  const status = document.createElement('p');
  status.className = 'body request-form-status'; status.setAttribute('role', 'status'); status.hidden = true; form.append(status);
  const file = form.querySelector('[type="file"]');
  file?.addEventListener('change', () => {
    const selected = file.files[0];
    file.setCustomValidity(selected && selected.size > 20 * 1024 * 1024 ? 'Размер файла не должен превышать 20 МБ.' : selected && !/\.(pdf|docx?|xlsx?|zip)$/i.test(selected.name) ? 'Недопустимый формат файла.' : '');
    file.reportValidity();
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const submit = form.querySelector('[type="submit"]');
    if (!submit || submit.disabled) return;
    submit.disabled = true; status.hidden = true; status.textContent = '';
    try {
      const token = await (await fetch('/includes/do_action.php', {credentials:'same-origin'})).json();
      const data = new FormData(form); data.set('token', token.token); data.set('page_url', location.href);
      const response = await fetch('/includes/do_action.php', {method:'POST', body:data, credentials:'same-origin'});
      const result = await response.json(); status.textContent = result.message;
      if (response.ok && result.ok) {
        form.reset();
        const success = document.createElement('section'); success.className = 'estimate-success'; success.setAttribute('role','status');
        success.innerHTML = '<h2 class="heading section" tabindex="-1">Заявка отправлена</h2><p class="body large">Спасибо! Мы свяжемся с вами по указанным контактам.</p>';
        form.after(success); form.hidden = true; success.querySelector('h2').focus({preventScroll:true});
      }
    } catch { status.textContent = 'Не удалось отправить заявку. Попробуйте позже или позвоните нам.'; }
    finally { submit.disabled = false; status.hidden = !status.textContent; }
  });
}

// Styled desktop selects; retain native selects for touch devices and form values.
if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
  document.querySelectorAll('.request-select-value select').forEach(select => {
    const host = select.closest('.request-select-value');
    host.classList.add('custom-select-host');
    const toggle = document.createElement('button'); toggle.type = 'button'; toggle.className = 'custom-select-toggle body field';
    toggle.setAttribute('aria-haspopup', 'listbox'); toggle.setAttribute('aria-expanded', 'false');
    const list = document.createElement('div'); list.className = 'custom-select-list'; list.hidden = true; list.setAttribute('role','listbox');
    const sync = () => { toggle.textContent = select.selectedOptions[0]?.textContent || ''; toggle.disabled = select.disabled; [...list.children].forEach((item,i) => item.setAttribute('aria-selected', String(i === select.selectedIndex))); };
    function close() { list.hidden = true; toggle.setAttribute('aria-expanded','false'); }
    [...select.options].forEach((option,index) => {
      const item = document.createElement('button'); item.type = 'button'; item.className = 'custom-select-option body field'; item.textContent = option.textContent; item.disabled = option.disabled; item.setAttribute('role','option');
      item.addEventListener('click', () => { select.selectedIndex = index; select.dispatchEvent(new Event('change',{bubbles:true})); sync(); close(); toggle.focus(); });
      list.append(item);
    });
    toggle.addEventListener('click', () => { const open = list.hidden; list.hidden = !open; toggle.setAttribute('aria-expanded',String(open)); if(open) (list.children[select.selectedIndex] || list.firstElementChild)?.focus(); });
    host.addEventListener('keydown', event => {
      if(event.key==='Escape'){event.preventDefault();event.stopPropagation();close();toggle.focus();}
      if(event.key==='ArrowDown'||event.key==='ArrowUp'){event.preventDefault();const items=[...list.children].filter(x=>!x.disabled);if(list.hidden){list.hidden=false;toggle.setAttribute('aria-expanded','true');}const i=items.indexOf(document.activeElement);items[(i+(event.key==='ArrowDown'?1:-1)+items.length)%items.length]?.focus();}
    });
    host.addEventListener('focusout', () => setTimeout(() => { if(!host.contains(document.activeElement))close(); },0));
    document.addEventListener('pointerdown', event => { if(!host.contains(event.target))close(); });
    select.addEventListener('change',sync); select.form?.addEventListener('reset',()=>setTimeout(sync,0));
    new MutationObserver(sync).observe(select,{attributes:true,attributeFilter:['disabled']});
    select.tabIndex=-1;select.classList.add('custom-select-native'); host.append(toggle,list);sync();
  });
}

// Keep details open during its closing transition; native details remains the fallback.
for (const item of document.querySelectorAll('.warehouse-faq-item')) {
  const summary = item.querySelector('summary');
  const answer = item.querySelector('.warehouse-faq-answer');
  if (!summary || !answer) continue;
  const panel = document.createElement('div');
  panel.className = 'faq-transition';
  const inner = document.createElement('div');
  inner.className = 'faq-transition-inner';
  answer.before(panel); panel.append(inner); inner.append(answer);
  let expanded = item.open;
  let closingTimer = 0;
  item.classList.toggle('faq-expanded', expanded);
  summary.setAttribute('aria-expanded', String(expanded));
  panel.inert = !expanded;
  summary.addEventListener('click', event => {
    event.preventDefault();
    clearTimeout(closingTimer);
    expanded = !expanded;
    summary.setAttribute('aria-expanded', String(expanded));
    panel.inert = !expanded;
    if (expanded) {
      item.open = true;
      // Establish the collapsed grid before starting the opening transition.
      panel.getBoundingClientRect();
      item.classList.add('faq-expanded');
    } else {
      item.classList.remove('faq-expanded');
      if (reducedMotion.matches) item.open = false;
      else closingTimer = setTimeout(() => { if (!expanded) item.open = false; }, 360);
    }
  });
}
// Project catalog filters use editable project tags; no navigation or page reload.
const projectFilters = document.querySelector('.project-filters');
if (projectFilters) {
  const buttons = [...projectFilters.querySelectorAll('[data-project-filter]')];
  const cards = [...document.querySelectorAll('.catalog-project')];
  const empty = document.querySelector('.project-filter-empty');
  const patterns = { metal: /металлоконструк/iu, pile: /шпунт/iu, roof: /кровл/iu, design: /кмд|проектир/iu, concrete: /монолит|бетон/iu };
  for (const button of buttons) button.addEventListener('click', () => {
    const kind = button.dataset.projectFilter;
    for (const item of buttons) {
      const active = item === button;
      item.classList.toggle('is-current', active);
      item.setAttribute('aria-pressed', String(active));
    }
    let visible = 0;
    for (const card of cards) {
      const matches = kind === 'all' || Boolean(patterns[kind]?.test(card.dataset.projectTags || ''));
      card.hidden = !matches;
      if (matches) visible++;
    }
    if (empty) empty.hidden = visible > 0;
  });
}
