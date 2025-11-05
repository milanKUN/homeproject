// ===== IMAGE SLIDER FUNCTIONALITY =====
document.querySelectorAll(".commercial-card").forEach((card) => {
  const images = card.querySelectorAll(".commercial-image img");
  const prevBtn = card.querySelector(".slider-btn.prev");
  const nextBtn = card.querySelector(".slider-btn.next");
  const dotsContainer = card.querySelector(".dots");

  let currentIndex = 0;

  // Create dots dynamically
  images.forEach((_, i) => {
    const dot = document.createElement("span");
    dot.classList.add("dot");
    if (i === 0) dot.classList.add("active");
    dotsContainer.appendChild(dot);
    dot.addEventListener("click", () => showSlide(i));
  });

  const dots = dotsContainer.querySelectorAll(".dot");

  function showSlide(index) {
    images.forEach((img, i) => {
      img.classList.toggle("active", i === index);
      dots[i].classList.toggle("active", i === index);
    });
    currentIndex = index;
  }

  prevBtn.addEventListener("click", () => {
    const newIndex = (currentIndex - 1 + images.length) % images.length;
    showSlide(newIndex);
  });

  nextBtn.addEventListener("click", () => {
    const newIndex = (currentIndex + 1) % images.length;
    showSlide(newIndex);
  });
});

// ===== HEART ICON TOGGLE =====
document.querySelectorAll(".commercial-heart").forEach((heart) => {
  heart.addEventListener("click", () => {
    heart.classList.toggle("active");
    if (heart.classList.contains("active")) {
      heart.innerHTML = '<i class="fa-solid fa-heart"></i>';
    } else {
      heart.innerHTML = '<i class="fa-regular fa-heart"></i>';
    }
  });
});
