// ===== SIDEBAR TOGGLE =====
  const sidebar = document.getElementById("sidebar");
  const sidebarOverlay = document.getElementById("overlay");
  const header = document.getElementById("header");

  function toggleSidebar() {
    if (!sidebar || !sidebarOverlay) return;
    sidebar.classList.toggle("active");
    sidebarOverlay.classList.toggle("active");
  }
  // Make it accessible for inline onclick in HTML
  window.toggleSidebar = toggleSidebar;

  // ===== MOBILE DROPDOWN =====
  function toggleMobileDropdown(event) {
    event.stopPropagation();
    const dropdown = event.currentTarget.nextElementSibling;
    dropdown.classList.toggle("show");
  }
  window.toggleMobileDropdown = toggleMobileDropdown;

  // Close dropdown when clicking outside
  window.addEventListener("click", () => {
    document.querySelectorAll(".mobile-dropdown-content").forEach(el => el.classList.remove("show"));
  });



        // --- Mobile Slider ---
const mobileSlider = document.getElementById("sliderImages");
if (mobileSlider) {
  const slides = mobileSlider.querySelectorAll("img");
  const leftArrow = document.getElementById("prevSlide");
  const rightArrow = document.getElementById("nextSlide");
  let index = 0;

  function showSlide(i) {
    if (i < 0) i = slides.length - 1;
    if (i >= slides.length) i = 0;
    mobileSlider.style.transform = `translateX(-${i * 100}%)`;
    index = i;
  }

  leftArrow?.addEventListener("click", () => showSlide(index - 1));
  rightArrow?.addEventListener("click", () => showSlide(index + 1));

  // Swipe Support
  let startX = 0;
  mobileSlider.addEventListener("touchstart", (e) => (startX = e.touches[0].pageX));
  mobileSlider.addEventListener("touchend", (e) => {
    let endX = e.changedTouches[0].pageX;
    if (startX - endX > 50) showSlide(index + 1);
    else if (endX - startX > 50) showSlide(index - 1);
  });
}

// --- Sticky Tabs ---
const tabs = document.querySelectorAll(".tab");
tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs.forEach((t) => t.classList.remove("active"));
    tab.classList.add("active");
    const section = document.getElementById(tab.dataset.target);
    if (section) {
      window.scrollTo({ top: section.offsetTop - 60, behavior: "smooth" });
    }
  });
});

// --- Lightbox Gallery ---
const galleryImages = [
  "images/pexels-pixabay-269077.jpg",
  "images/pexels-pixabay-302769.jpg",
  "images/pexels-pixabay-269077.jpg",
];

const galleryItems = document.querySelectorAll(".gallery-container [data-index]");
const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightboxImg");
const closeBtn = document.getElementById("closeBtn");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");
const openMore = document.getElementById("openMore");
let currentIndex = 0;

function openLightbox(index) {
  if (!lightbox || !lightboxImg) return;
  lightbox.classList.add("active");
  lightboxImg.src = galleryImages[index];
}

function changeImage(step) {
  currentIndex += step;
  if (currentIndex < 0) currentIndex = galleryImages.length - 1;
  if (currentIndex >= galleryImages.length) currentIndex = 0;
  lightboxImg.src = galleryImages[currentIndex];
}

galleryItems.forEach((item) => {
  item.addEventListener("click", () => {
    currentIndex = parseInt(item.getAttribute("data-index"));
    openLightbox(currentIndex);
  });
});

openMore?.addEventListener("click", (e) => {
  e.stopPropagation();
  currentIndex = 2;
  openLightbox(currentIndex);
});

prevBtn?.addEventListener("click", () => changeImage(-1));
nextBtn?.addEventListener("click", () => changeImage(1));
closeBtn?.addEventListener("click", () => lightbox.classList.remove("active"));
lightbox?.addEventListener("click", (e) => {
  if (e.target === lightbox) lightbox.classList.remove("active");
});

document.addEventListener("keydown", (e) => {
  if (!lightbox?.classList.contains("active")) return;
  if (e.key === "ArrowLeft") changeImage(-1);
  if (e.key === "ArrowRight") changeImage(1);
  if (e.key === "Escape") lightbox.classList.remove("active");
});

// --- Show More Amenities ---
const showMoreBtn = document.getElementById("showMoreBtn");
if (showMoreBtn) {
  showMoreBtn.addEventListener("click", function () {
    const hiddenItems = document.querySelectorAll(".hidden-amenity");
    hiddenItems.forEach((item) => item.classList.add("show"));
    this.style.display = "none"; // hide "+7" after click
  });
}

// --- Dynamic Circle Fill (Rating Progress) ---
document.querySelectorAll(".rating-item").forEach((item) => {
  const rating = parseFloat(item.dataset.rating);
  const progress = (rating / 5) * 100;
  const circle = item.querySelector(".progress");
  if (circle) circle.style.setProperty("--progress", progress);
});

// --- Neighbourhood Slider ---
const neighbourhoodSlider = document.getElementById("cardSlider");
const leftBtn = document.getElementById("leftBtn");
const rightBtn = document.getElementById("rightBtn");

if (neighbourhoodSlider) {
  leftBtn?.addEventListener("click", () => (neighbourhoodSlider.scrollLeft -= 300));
  rightBtn?.addEventListener("click", () => (neighbourhoodSlider.scrollLeft += 300));
}

// popup form code
const modal = document.getElementById("contactModal");
document.getElementById("openPopup").onclick = () => modal.classList.add("active");
document.getElementById("closePopup").onclick = () => modal.classList.remove("active");
window.onclick = (e) => { if (e.target === modal) modal.classList.remove("active"); };

document.querySelectorAll(".radio-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".radio-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
  });
});
   