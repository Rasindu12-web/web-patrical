/* Adapted from TemplateMo 595 3d coverflow (coverflow only) */
(function(){
  const items = document.querySelectorAll('.coverflow-item');
  const dotsContainer = document.getElementById('dots');
  const currentTitle = document.getElementById('current-title');
  const currentDescription = document.getElementById('current-description');
  const container = document.querySelector('.coverflow-container');
  if (!items.length || !dotsContainer || !currentTitle || !currentDescription || !container) return;

  let currentIndex = Math.min(3, items.length-1);
  let isAnimating = false;

  const imageData = Array.from(items).map((it) => ({
    title: it.getAttribute('data-title') || 'Featured',
    description: it.getAttribute('data-desc') || 'Popular medicine'
  }));

  // Create dots
  items.forEach((_, index) => {
    const dot = document.createElement('div');
    dot.className = 'dot';
    dot.onclick = () => goToIndex(index);
    dotsContainer.appendChild(dot);
  });

  const dots = document.querySelectorAll('.dot');
  let autoplayInterval = null;
  let isPlaying = true;

  function updateCoverflow() {
    if (isAnimating) return;
    isAnimating = true;

    items.forEach((item, index) => {
      let offset = index - currentIndex;

      if (offset > items.length / 2) offset -= items.length;
      else if (offset < -items.length / 2) offset += items.length;

      const absOffset = Math.abs(offset);
      const sign = Math.sign(offset);

      let translateX = offset * 220;
      let translateZ = -absOffset * 200;
      let rotateY = -sign * Math.min(absOffset * 60, 60);
      let opacity = 1 - (absOffset * 0.2);
      let scale = 1 - (absOffset * 0.1);

      if (absOffset > 3) {
        opacity = 0;
        translateX = sign * 800;
      }

      item.style.transform = `translateX(${translateX}px) translateZ(${translateZ}px) rotateY(${rotateY}deg) scale(${scale})`;
      item.style.opacity = opacity;
      item.style.zIndex = 100 - absOffset;
      item.classList.toggle('active', index === currentIndex);
    });

    dots.forEach((dot, index) => dot.classList.toggle('active', index === currentIndex));

    const currentData = imageData[currentIndex] || imageData[0];
    currentTitle.textContent = currentData.title;
    currentDescription.textContent = currentData.description;

    setTimeout(() => { isAnimating = false; }, 600);
  }

  function navigate(direction) {
    if (isAnimating) return;
    currentIndex = currentIndex + direction;
    if (currentIndex < 0) currentIndex = items.length - 1;
    else if (currentIndex >= items.length) currentIndex = 0;
    updateCoverflow();
  }

  function goToIndex(index) {
    if (isAnimating || index === currentIndex) return;
    currentIndex = index;
    updateCoverflow();
  }

  // Click on items to select
  items.forEach((item, index) => item.addEventListener('click', () => goToIndex(index)));
  document.querySelector('.nav-button.prev')?.addEventListener('click', () => { stopAutoplay(); navigate(-1); });
  document.querySelector('.nav-button.next')?.addEventListener('click', () => { stopAutoplay(); navigate(1); });

  // Touch swipe
  let touchStartX = 0, touchEndX = 0, isSwiping = false;
  container.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; isSwiping=true; }, {passive:true});
  container.addEventListener('touchend', (e) => {
    if (!isSwiping) return;
    touchEndX = e.changedTouches[0].screenX;
    const diffX = touchStartX - touchEndX;
    if (Math.abs(diffX) > 30) { stopAutoplay(); navigate(diffX>0 ? 1 : -1); }
    isSwiping=false;
  }, {passive:true});

  function startAutoplay() {
    autoplayInterval = setInterval(() => navigate(1), 4000);
    isPlaying = true;
  }
  function stopAutoplay() {
    if (autoplayInterval) { clearInterval(autoplayInterval); autoplayInterval=null; }
    isPlaying = false;
  }

  // init
  updateCoverflow();
  startAutoplay();
})();
