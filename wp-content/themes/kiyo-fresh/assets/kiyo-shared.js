document.querySelectorAll('[data-kiyo-carousel]').forEach(carousel => {
  const track = carousel.querySelector('.kiyo-comparison-track');
  const cards = [...track.children];
  const [firstCard, secondCard] = cards;
  if (!secondCard) return;
  const controls = carousel.querySelector('.kiyo-comparison-controls');
  const previous = controls.querySelector('[data-kiyo-previous]');
  const next = controls.querySelector('[data-kiyo-next]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const direction = getComputedStyle(track).direction === 'rtl' ? -1 : 1;
  const autoplay = controls.querySelector('[data-kiyo-autoplay]');
  const loops = Boolean(autoplay);
  let firstRepeat;
  let settleTimer;
  let inView = !('IntersectionObserver' in window);
  let pointerOver = false;
  let touching = false;
  let timer;

  const cycleWidth = () => Math.abs(firstRepeat.offsetLeft - firstCard.offsetLeft);

  function normalizeLoop() {
    const cycle = cycleWidth();
    if (!cycle) return;

    const position = direction * track.scrollLeft;
    if (position < cycle - 1 || position >= cycle * 2 - 1) {
      const offset = ((Math.round(position) % cycle) + cycle) % cycle;
      track.scrollTo({ left: direction * (cycle + offset), behavior: 'instant' });
    }
  }

  const updateControls = () => {
    const position = Math.abs(track.scrollLeft);
    const limit = track.scrollWidth - track.clientWidth;
    previous.setAttribute('aria-disabled', String(limit < 2 || (!loops && position < 2)));
    next.setAttribute('aria-disabled', String(limit < 2 || (!loops && position >= limit - 2)));
    if (autoplay) autoplay.hidden = limit < 2 || reducedMotion.matches;
  };

  function scheduleAutoplay() {
    window.clearTimeout(timer);
    if (!autoplay || !inView || document.hidden || reducedMotion.matches || pointerOver || touching ||
        carousel.contains(document.activeElement) || autoplay.getAttribute('aria-pressed') === 'true' ||
        track.scrollWidth - track.clientWidth < 2) return;

    timer = window.setTimeout(() => {
      showAdjacentCard(1);
      scheduleAutoplay();
    }, 2000);
  }

  const showAdjacentCard = step => {
    const limit = track.scrollWidth - track.clientWidth;
    if (limit < 2) return;

    const distance = Math.abs(secondCard.offsetLeft - firstCard.offsetLeft);
    track.scrollBy({
      left: direction * step * distance,
      behavior: reducedMotion.matches ? 'auto' : 'smooth',
    });
  };

  previous.addEventListener('click', () => {
    if (previous.getAttribute('aria-disabled') === 'false') showAdjacentCard(-1);
  });
  next.addEventListener('click', () => {
    if (next.getAttribute('aria-disabled') === 'false') showAdjacentCard(1);
  });
  track.addEventListener('keydown', event => {
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    event.preventDefault();
    showAdjacentCard((event.key === 'ArrowRight' ? 1 : -1) * direction);
  });
  track.addEventListener('scroll', updateControls, { passive: true });
  if (loops) {
    const copyCards = () => cards.map(card => {
      const copy = card.cloneNode(true);
      copy.inert = true;
      copy.setAttribute('aria-hidden', 'true');
      copy.querySelectorAll('[id]').forEach(element => element.removeAttribute('id'));
      return copy;
    });
    const trailing = copyCards();
    firstRepeat = trailing[0];
    track.prepend(...copyCards());
    track.append(...trailing);
    track.scrollTo({ left: direction * cycleWidth(), behavior: 'instant' });

    if ('onscrollend' in track) {
      track.addEventListener('scrollend', normalizeLoop);
    } else {
      track.addEventListener('scroll', () => {
        window.clearTimeout(settleTimer);
        settleTimer = window.setTimeout(normalizeLoop, 150);
      }, { passive: true });
    }
  }
  window.addEventListener('resize', () => {
    updateControls();
    scheduleAutoplay();
  }, { passive: true });
  controls.hidden = false;
  updateControls();

  if (!autoplay) return;
  autoplay.addEventListener('click', () => {
    autoplay.setAttribute('aria-pressed', String(autoplay.getAttribute('aria-pressed') !== 'true'));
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
  for (const type of ['touchstart', 'touchend', 'touchcancel']) {
    carousel.addEventListener(type, event => {
      touching = event.touches.length > 0;
      scheduleAutoplay();
    }, { passive: true });
  }
  carousel.addEventListener('focusin', scheduleAutoplay);
  carousel.addEventListener('focusout', () => queueMicrotask(scheduleAutoplay));
  document.addEventListener('visibilitychange', scheduleAutoplay);
  reducedMotion.addEventListener('change', () => {
    updateControls();
    scheduleAutoplay();
  });
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      inView = entry.isIntersecting;
      scheduleAutoplay();
    }).observe(track);
  }
  scheduleAutoplay();
});
