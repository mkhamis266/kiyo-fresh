document.querySelectorAll('.comparison input').forEach(input => {
  const comparison = input.closest('.comparison');
  const update = () => comparison.style.setProperty('--pos', input.value + '%');
  input.addEventListener('input', update);
  update();
});
document.querySelectorAll('[data-pair]').forEach(button => button.addEventListener('click', () => {
  document.querySelectorAll('[data-pair]').forEach(tab => tab.setAttribute('aria-pressed', String(tab === button)));
  document.querySelectorAll('[data-comparison]').forEach(panel => { panel.hidden = panel.dataset.comparison !== button.dataset.pair; });
}));
const player = document.querySelector('#video-player');
if (player?.showModal) {
  const video = player.querySelector('video');
  document.querySelectorAll('[data-video]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault();
    video.src = link.href;
    player.showModal();
    video.play().catch(() => {});
  }));
  player.addEventListener('close', () => { video.pause(); video.removeAttribute('src'); video.load(); });
}
const bag = document.querySelector('#shopping-bag');
document.querySelector('[data-bag]')?.addEventListener('click', event => {
  if (!bag?.showModal || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
  event.preventDefault();
  bag.showModal();
});
bag?.addEventListener('click', event => {
  if (event.target !== bag) return;
  const bounds = bag.getBoundingClientRect();
  if (event.clientX < bounds.left || event.clientX > bounds.right ||
      event.clientY < bounds.top || event.clientY > bounds.bottom) bag.close();
});

const siteHeader = document.querySelector('.site-header');
if (siteHeader) {
  const updateHeaderBackground = () => {
    siteHeader.classList.toggle('is-scrolled', window.scrollY > 0);
  };
  updateHeaderBackground();
  window.addEventListener('scroll', updateHeaderBackground, { passive: true });
  window.addEventListener('pageshow', updateHeaderBackground);

  const menuButton = siteHeader.querySelector('.header-menu-toggle');
  const navigation = siteHeader.querySelector('.header-nav');
  const menu = document.querySelector('#mobile-navigation');
  if (menu?.showModal && menuButton && navigation) {
    const compactHeader = window.matchMedia('(max-width: 960px)');
    const utility = siteHeader.querySelector('.utility');
    const language = utility.querySelector('.header-language');
    const search = utility.querySelector('.header-search');
    const cart = utility.querySelector('[data-bag]');
    const account = utility.querySelector('a.header-icon:not([data-bag])');
    const updateMenuLayout = () => {
      menuButton.hidden = !compactHeader.matches;
      siteHeader.classList.toggle('has-menu-drawer', compactHeader.matches);
      if (compactHeader.matches) {
        menu.append(navigation);
        if (account) menu.append(account);

      } else {
        if (menu.open) menu.close();
        menuButton.after(navigation);
        if (language) search.before(language);
        if (account) cart.before(account);
      }
    };
    menuButton.addEventListener('click', () => {
      menu.showModal();
      menuButton.setAttribute('aria-expanded', 'true');
    });
    menu.addEventListener('close', () => {
      menuButton.setAttribute('aria-expanded', 'false');
    });
    menu.addEventListener('click', event => {
      if (event.target.closest('a[href]')) menu.close();
      if (event.target !== menu) return;
      const bounds = menu.getBoundingClientRect();
      if (event.clientX < bounds.left || event.clientX > bounds.right) menu.close();
    });
    compactHeader.addEventListener('change', updateMenuLayout);
    updateMenuLayout();
  }
}

document.querySelectorAll('[data-hero-carousel]').forEach(carousel => {
  const slides = [...carousel.querySelectorAll('[data-hero-slide]')];
  const buttons = [...carousel.querySelectorAll('[data-hero-select]')];
  const controls = carousel.querySelector('.hero-controls');
  const saleBar = document.querySelector('.sale-bar');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let activeIndex = 0;
  let finishFade;
  let requestedIndex = 0;
  let touchStart = null;
  let autoplayTimer;
  let pointerOver = false;

  const slideImages = slides.map(slide => {
    const image = slide.querySelector('.hero-image img');
    const source = slide.querySelector('.hero-image source[data-srcset]');
    if (source) {
      source.srcset = source.dataset.srcset;
      image.srcset = image.dataset.srcset;
      image.src = image.dataset.src;
    }
    return image;
  });

  function fitHeroToViewport() {
    // Use the document position so the sticky navbar does not change the height as users scroll.
    const top = carousel.getBoundingClientRect().top + window.scrollY;
    carousel.style.setProperty('--hero-top', `${Math.max(0, top)}px`);
  }

  fitHeroToViewport();
  window.addEventListener('resize', fitHeroToViewport);
  if ('ResizeObserver' in window) {
    const headerObserver = new ResizeObserver(fitHeroToViewport);
    if (siteHeader) headerObserver.observe(siteHeader);
    if (saleBar) headerObserver.observe(saleBar);
  }

  function scheduleAutoplay() {
    window.clearTimeout(autoplayTimer);
    if (slides.length < 2 || document.hidden || reducedMotion.matches ||
        pointerOver || touchStart || carousel.contains(document.activeElement)) return;
    autoplayTimer = window.setTimeout(() => showSlide((requestedIndex + 1) % slides.length), 7000);
  }

  async function showSlide(index) {
    requestedIndex = index;
    window.clearTimeout(autoplayTimer);
    try {
      await slideImages[index].decode();
    } catch {
      if (requestedIndex === index) scheduleAutoplay();
      return;
    }
    if (requestedIndex !== index) return;
    if (index === activeIndex) {
      scheduleAutoplay();
      return;
    }

    finishFade?.();
    const outgoing = slides[activeIndex];
    const incoming = slides[index];
    activeIndex = index;
    incoming.hidden = false;
    if (!reducedMotion.matches && typeof incoming.animate === 'function') {
      outgoing.classList.add('is-outgoing');
      outgoing.setAttribute('aria-hidden', 'true');
      const fade = incoming.animate([{ opacity: 0 }, { opacity: 1 }], {
        duration: 500,
        easing: 'ease-in-out',
      });
      const complete = () => {
        if (finishFade !== complete) return;
        finishFade = undefined;
        outgoing.hidden = true;
        outgoing.classList.remove('is-outgoing');
        outgoing.removeAttribute('aria-hidden');
        fade.cancel();
      };
      finishFade = complete;
      fade.finished.then(complete, complete);
    } else {
      outgoing.hidden = true;
    }
    buttons.forEach((button, position) => {
      button.setAttribute('aria-pressed', String(position === index));
    });
    scheduleAutoplay();
  }

  function adjacentSlide(index, direction) {
    const offset = getComputedStyle(controls).direction === 'rtl' ? -direction : direction;
    return (index + offset + slides.length) % slides.length;
  }

  buttons.forEach((button, index) => {
    button.addEventListener('click', () => showSlide(index));
    button.addEventListener('keydown', event => {
      if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
      event.preventDefault();
      const next = adjacentSlide(index, event.key === 'ArrowRight' ? 1 : -1);
      showSlide(next);
      buttons[next].focus();
    });
  });

  carousel.addEventListener('touchstart', event => {
    touchStart = event.touches.length === 1 && !event.target.closest('a, button')
      ? event.touches[0] : null;
    scheduleAutoplay();
  }, { passive: true });
  carousel.addEventListener('touchend', event => {
    if (!touchStart) return;
    const end = event.changedTouches[0];
    const horizontal = end.clientX - touchStart.clientX;
    const vertical = end.clientY - touchStart.clientY;
    touchStart = null;
    if (Math.abs(horizontal) >= 45 && Math.abs(horizontal) > Math.abs(vertical)) {
      showSlide(adjacentSlide(activeIndex, horizontal < 0 ? 1 : -1));
    } else {
      scheduleAutoplay();
    }
  }, { passive: true });
  carousel.addEventListener('touchcancel', () => {
    touchStart = null;
    scheduleAutoplay();
  });
  carousel.addEventListener('pointerenter', event => {
    if (event.pointerType === 'touch') return;
    pointerOver = true;
    scheduleAutoplay();
  });
  carousel.addEventListener('pointerleave', event => {
    if (event.pointerType === 'touch') return;
    pointerOver = false;
    scheduleAutoplay();
  });
  carousel.addEventListener('focusin', scheduleAutoplay);
  carousel.addEventListener('focusout', () => queueMicrotask(scheduleAutoplay));
  document.addEventListener('visibilitychange', scheduleAutoplay);
  reducedMotion.addEventListener('change', () => {
    if (reducedMotion.matches) finishFade?.();
    scheduleAutoplay();
  });
  controls.hidden = false;
  scheduleAutoplay();
});
if ('IntersectionObserver' in window && 'animate' in Element.prototype) {
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const home = document.querySelector('.kiyo-home');
  const blockSelector = [
    '.kiyo-approved-hero-copy', '.kiyo-approved-hero-actions', '.kiyo-hero-contents > li', '.kiyo-approved-hero-media',
    '.kiyo-products-heading', '.kiyo-approved-kit', '.kiyo-products-list > li',
    '.kiyo-hotspots-heading', '.kiyo-home-shoe', '.kiyo-home-hotspot-cards > li',
    '.kiyo-comparison-heading', '.kiyo-comparison-track',
    '.kiyo-home-steps > li', '.kiyo-routine-guide', '.kiyo-home-why > div',
    '.kiyo-expectations-card', '.kiyo-home-expectations > li',
    '.kiyo-video-intro', '.kiyo-video-card', '.kiyo-faq-list > details',
  ].join(', ');
  const blocks = home?.querySelectorAll(blockSelector) ?? [];
  const headingSelector = 'h2, .kiyo-approved-hero-copy, .kiyo-products-heading, .kiyo-hotspots-heading, .kiyo-comparison-heading';
  const blockDirections = ['inline', 'down', 'inline', 'up'];
  const directionByBlock = new Map();
  let directionIndex = 0;
  for (const block of blocks) {
    if (block.matches(headingSelector)) continue;
    directionByBlock.set(block, blockDirections[directionIndex % blockDirections.length]);
    directionIndex++;
  }

  const revealObserver = new IntersectionObserver(entries => {
    let blockIndex = 0;
    for (const { target, isIntersecting, boundingClientRect, intersectionRect, rootBounds } of entries) {
      if (!isIntersecting || !rootBounds) continue;
      const visibleHeight = Math.min(boundingClientRect.height, rootBounds.height) * 0.5;
      if (intersectionRect.height < visibleHeight || intersectionRect.width < boundingClientRect.width * 0.3) continue;
      revealObserver.unobserve(target);
      target.classList.remove('kiyo-reveal-pending');
      if (motion.matches || target.matches(':focus-within')) continue;

      const direction = directionByBlock.get(target) ?? 'inline';
      const inlineOffset = getComputedStyle(target).direction === 'rtl' ? '14px' : '-14px';
      const from = { inline: `${inlineOffset} 0`, down: '0 -12px', up: '0 12px' };
      const delay = target.matches(headingSelector) ? 0 : Math.min(blockIndex++, 3) * 55;
      if (target.matches('.kiyo-approved-hero-media')) target.classList.add('is-revealed');
      target.animate(
        [{ opacity: 0, translate: from[direction] },
          { opacity: 1, translate: 'none' }],
        { duration: 950, delay, fill: 'backwards', easing: 'cubic-bezier(0.33, 0, 0.3, 1)' }
      );
    }
  }, { rootMargin: '0px 0px -5%', threshold: Array.from({ length: 21 }, (_, index) => index / 20) });

  function observeReveal(target) {
    if (home?.contains(target)) target.classList.add('kiyo-reveal-pending');
    revealObserver.observe(target);
  }

  blocks.forEach(observeReveal);
  document.querySelectorAll('main section.section h2, .kiyo-home h2').forEach(title => {
    if (!home?.contains(title) || !title.closest(blockSelector)) observeReveal(title);
  });
}
