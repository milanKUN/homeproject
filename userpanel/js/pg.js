// Select all property cards
document.querySelectorAll('.pg-property-card').forEach((pgCard) => {
  const images = pgCard.querySelectorAll('.pg-property-image img');
  const nextBtn = pgCard.querySelector('.pg-slider-btn.next');
  const prevBtn = pgCard.querySelector('.pg-slider-btn.prev');
  const dotsContainer = pgCard.querySelector('.dots');
  const heart = pgCard.querySelector('.pg-heart');
  let current = 0;

  // --- Create dots dynamically ---
  dotsContainer.innerHTML = ''; // clear any existing dots (safety)
  images.forEach((_, i) => {
    const dot = document.createElement('span');
    dot.classList.add('dot');
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => {
      current = i;
      showImage(current);
    });
    dotsContainer.appendChild(dot);
  });

  const dots = dotsContainer.querySelectorAll('.dot');

  // --- Function to show image and update dots ---
  function showImage(index) {
    images.forEach((img, i) => img.classList.toggle('active', i === index));
    dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
  }

  // --- Next/Prev buttons ---
  nextBtn.addEventListener('click', () => {
    current = (current + 1) % images.length;
    showImage(current);
  });

  prevBtn.addEventListener('click', () => {
    current = (current - 1 + images.length) % images.length;
    showImage(current);
  });

  // --- Heart toggle ---
  heart.addEventListener('click', () => heart.classList.toggle('active'));
});
