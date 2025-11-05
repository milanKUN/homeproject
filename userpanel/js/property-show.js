
document.addEventListener("DOMContentLoaded", () => {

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

  // ===== HEADER SCROLL SHADOW =====
  window.addEventListener("scroll", () => {
    if (!header) return;
    header.classList.toggle("scrolled", window.scrollY > 20);
  });

  // ===== ❤️ Heart Toggle =====
  document.querySelectorAll(".heart, .rent-heart").forEach(heart => {
    heart.addEventListener("click", () => {
      heart.textContent = heart.textContent === "♡" ? "❤️" : "♡";
    });
  });

  

  // ===== 🏠 Image Slider =====
  document.querySelectorAll(".property-card, .rent-property-image").forEach(gallery => {
    const images = gallery.querySelectorAll("img");
    const dotsContainer = gallery.querySelector(".dots");
    const prevBtn = gallery.querySelector(".prev");
    const nextBtn = gallery.querySelector(".next");
    if (!images.length || !dotsContainer || !prevBtn || !nextBtn) return;

    let current = 0;

    // Create dots dynamically
    images.forEach((_, i) => {
      const dot = document.createElement("div");
      dot.classList.add("dot");
      if (i === 0) dot.classList.add("active");
      dot.addEventListener("click", () => showImage(i));
      dotsContainer.appendChild(dot);
    });

    const dots = dotsContainer.querySelectorAll(".dot");

    function showImage(i) {
      images[current].classList.remove("active");
      dots[current].classList.remove("active");
      current = i;
      images[current].classList.add("active");
      dots[current].classList.add("active");
    }

    prevBtn.addEventListener("click", () => showImage((current - 1 + images.length) % images.length));
    nextBtn.addEventListener("click", () => showImage((current + 1) % images.length));
  });

  // ===== 🧩 Right-Side Filter Slide =====
  const filterBtnMobile = document.querySelector(".filter-btn-mobile");
  const filterPanel = document.querySelector(".filter-panel");
  const globalOverlay = document.querySelector(".overlay"); // reuse overlay

  if (filterBtnMobile && filterPanel && globalOverlay) {
    // Create close button inside panel if not exists
    if (!filterPanel.querySelector(".close-btn")) {
      const closeBtn = document.createElement("button");
      closeBtn.textContent = "×";
      closeBtn.classList.add("close-btn");
      filterPanel.prepend(closeBtn);

      closeBtn.addEventListener("click", closeFilterPanel);
    }

    filterBtnMobile.addEventListener("click", (e) => {
      e.stopPropagation();
      filterPanel.classList.add("active");
      globalOverlay.classList.add("active");
      document.body.style.overflow = "hidden";
    });

    function closeFilterPanel() {
      filterPanel.classList.remove("active");
      globalOverlay.classList.remove("active");
      document.body.style.overflow = "";
    }

    globalOverlay.addEventListener("click", closeFilterPanel);

    document.addEventListener("click", (e) => {
      const isInsidePanel = filterPanel.contains(e.target);
      const isFilterButton = filterBtnMobile.contains(e.target);
      if (!isInsidePanel && !isFilterButton) closeFilterPanel();
    });

    filterPanel.querySelectorAll("select").forEach(sel => {
      sel.addEventListener("change", closeFilterPanel);
    });
  }

});

