/* ===== TABS FUNCTION ===== */
function switchTab(event) {
  const tabs = document.querySelectorAll(".tab-btn");
  tabs.forEach(tab => tab.classList.remove("active"));
  event.currentTarget.classList.add("active");
}



/* ===== DROPDOWN (DESKTOP) ===== */
document.querySelectorAll(".dropdown-toggle").forEach((toggle) => {
  toggle.addEventListener("click", (e) => {
    e.preventDefault();
    const dropdown = toggle.closest(".dropdown");
    const isActive = dropdown.classList.contains("active");
    document.querySelectorAll(".dropdown").forEach((d) => d.classList.remove("active"));
    if (!isActive) dropdown.classList.add("active");
  });
});

document.addEventListener("click", (e) => {
  if (!e.target.closest(".dropdown")) {
    document.querySelectorAll(".dropdown").forEach((d) => d.classList.remove("active"));
  }
});

/* ===== SIDEBAR ===== */
function toggleSidebar() {
  document.getElementById("sidebar")?.classList.toggle("active");
  document.getElementById("overlay")?.classList.toggle("active");
}

/* ===== MOBILE DROPDOWN ===== */
function toggleMobileDropdown(event) {
  event.preventDefault();
  const dropdown = event.target.closest(".mobile-dropdown");
  dropdown?.classList.toggle("active");
}

/* ===== HEADER SHADOW ===== */
window.addEventListener("scroll", () => {
  document.getElementById("header")?.classList.toggle("scrolled", window.scrollY > 20);
});




/* ========================= Slider 1: card-show =========================== */
(() => {
  const sliderShow = document.getElementById("card-slider-show");
  if (!sliderShow) return;

  const leftBtnShow = sliderShow.parentElement.querySelector(".slider-btn.left");
  const rightBtnShow = sliderShow.parentElement.querySelector(".slider-btn.right");

  rightBtnShow?.addEventListener("click", () => {
    sliderShow.scrollBy({ left: sliderShow.offsetWidth, behavior: "smooth" });
  });

  leftBtnShow?.addEventListener("click", () => {
    sliderShow.scrollBy({ left: -sliderShow.offsetWidth, behavior: "smooth" });
  });
})();

/* ========================= Slider 2: card-high =========================== */
(() => {
  const sliderHigh = document.getElementById("card-slider-high");
  if (!sliderHigh) return;

  const leftBtnHigh = sliderHigh.parentElement.querySelector(".slider-btn.left");
  const rightBtnHigh = sliderHigh.parentElement.querySelector(".slider-btn.right");

  function getCardWidth() {
    const card = sliderHigh.querySelector(".card-high");
    return card ? card.offsetWidth + 20 : 300;
  }

  rightBtnHigh?.addEventListener("click", () => {
    sliderHigh.scrollBy({ left: getCardWidth() * 2, behavior: "smooth" });
  });

  leftBtnHigh?.addEventListener("click", () => {
    sliderHigh.scrollBy({ left: -getCardWidth() * 2, behavior: "smooth" });
  });
})();

/* ========================= Slider 3: card-devlop =========================== */
(() => {
  const sliderDevlop = document.getElementById("card-slider-devlop");
  if (!sliderDevlop) return;

  const leftBtnDevlop = sliderDevlop.parentElement.querySelector(".slider-btn-devlop.left");
  const rightBtnDevlop = sliderDevlop.parentElement.querySelector(".slider-btn-devlop.right");

  function getCardWidth() {
    const card = sliderDevlop.querySelector(".card-devlop");
    return card ? card.offsetWidth + 20 : 300;
  }

  rightBtnDevlop?.addEventListener("click", () => {
    sliderDevlop.scrollBy({ left: getCardWidth() * 2, behavior: "smooth" });
  });

  leftBtnDevlop?.addEventListener("click", () => {
    sliderDevlop.scrollBy({ left: -getCardWidth() * 2, behavior: "smooth" });
  });

  // Touch drag
  let isDown = false;
  let startX;
  let scrollLeft;

  sliderDevlop.addEventListener(
    "touchstart",
    (e) => {
      isDown = true;
      startX = e.touches[0].pageX;
      scrollLeft = sliderDevlop.scrollLeft;
    },
    { passive: true }
  );

  sliderDevlop.addEventListener(
    "touchmove",
    (e) => {
      if (!isDown) return;
      const x = e.touches[0].pageX;
      const walk = (x - startX) * 1.2;
      sliderDevlop.scrollLeft = scrollLeft - walk;
    },
    { passive: true }
  );

  ["touchend", "touchcancel"].forEach((evt) =>
    sliderDevlop.addEventListener(evt, () => (isDown = false))
  );
})();

/* ========================= Feat_Develop Tabs + Slider =========================== */
(() => {
  document.querySelectorAll(".Feat_Develop-tabs").forEach((tabGroup) => {
    const container = tabGroup.nextElementSibling;
    const mainImg = container?.querySelector(".Feat_Develop-main-img");
    const infoBox = container?.querySelector(".Feat_Develop-project-info");

    tabGroup.querySelectorAll(".Feat_Develop-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        tabGroup.querySelectorAll(".Feat_Develop-tab").forEach((t) => t.classList.remove("active"));
        tab.classList.add("active");

        if (!mainImg || !infoBox) return;
        mainImg.classList.add("Feat_Develop-fade-out");
        setTimeout(() => {
          mainImg.src = tab.dataset.img || mainImg.src;
          infoBox.innerHTML = `
            <strong>${tab.dataset.name || ""}</strong>
            <span>${tab.dataset.location || ""}</span>
            <span>${tab.dataset.price || ""}</span>
          `;
          mainImg.classList.remove("Feat_Develop-fade-out");
        }, 300);
      });
    });
  });

  // Slider
  const sliderFeat = document.querySelector(".Feat_Develop-slider");
  const prevBtn = document.querySelector(".slider-btn-Featured.left");
  const nextBtn = document.querySelector(".slider-btn-Featured.right");

  if (!sliderFeat || !prevBtn || !nextBtn) return;

  let currentIndex = 0;

  function updateSlider() {
    const cards = sliderFeat.querySelectorAll(".Feat_Develop-card");
    if (!cards.length) return;

    const cardWidth = cards[0].offsetWidth + 20;
    const totalCards = cards.length;
    const visibleCards = window.innerWidth <= 768 ? 1 : 3;
    const maxIndex = Math.max(0, totalCards - visibleCards);
    currentIndex = Math.min(currentIndex, maxIndex);

    if (window.innerWidth > 768) {
      const offset = Math.min(currentIndex * cardWidth, maxIndex * cardWidth);
      sliderFeat.style.transform = `translateX(-${offset}px)`;
    }
  }

  nextBtn.addEventListener("click", () => {
    const cards = sliderFeat.querySelectorAll(".Feat_Develop-card");
    if (!cards.length) return;
    const cardWidth = cards[0].offsetWidth + 20;

    if (window.innerWidth <= 768) {
      sliderFeat.scrollBy({ left: cardWidth, behavior: "smooth" });
    } else {
      if (currentIndex < cards.length - 3) {
        currentIndex++;
        updateSlider();
      }
    }
  });

  prevBtn.addEventListener("click", () => {
    if (window.innerWidth <= 768) {
      sliderFeat.scrollBy({ left: -200, behavior: "smooth" });
    } else if (currentIndex > 0) {
      currentIndex--;
      updateSlider();
    }
  });

  window.addEventListener("resize", updateSlider);
  updateSlider();
})();


// plans card section code

function switchPlan(event, planId) {
  // Remove active from all buttons
  document.querySelectorAll(".plan-toggle").forEach(btn => btn.classList.remove("active"));
  event.target.classList.add("active");

  // Hide all plan sections
  document.querySelectorAll(".plan-content").forEach(content => content.style.display = "none");

  // Show selected plan section
  document.getElementById(planId).style.display = "block";
}


/* ========================= News and Articles =========================== */
(() => {
  const cardsContainer = document.querySelector(".news-cards");
  const prevBtn = document.querySelector(".prev");
  const nextBtn = document.querySelector(".next");

  if (!cardsContainer || !prevBtn || !nextBtn) return;

  let currentIndex = 0;
  let startX = 0;
  let isDragging = false;
  let currentTranslate = 0;
  let prevTranslate = 0;
  let animationID = 0;

  const cards = document.querySelectorAll(".news-card");
  const gap = 20;

  function getVisibleCards() {
    if (window.innerWidth <= 600) return 1;
    if (window.innerWidth <= 992) return 2;
    return 3;
  }

  function getCardWidth() {
    return cards[0].offsetWidth + gap;
  }

  function updateSlider(animate = true) {
    const visibleCards = getVisibleCards();
    const maxIndex = Math.max(0, cards.length - visibleCards);
    currentIndex = Math.max(0, Math.min(currentIndex, maxIndex));
    currentTranslate = -(currentIndex * getCardWidth());
    cardsContainer.style.transition = animate ? "transform 0.5s ease" : "none";
    cardsContainer.style.transform = `translateX(${currentTranslate}px)`;
    prevTranslate = currentTranslate;
  }

  nextBtn.addEventListener("click", () => {
    currentIndex++;
    updateSlider();
  });

  prevBtn.addEventListener("click", () => {
    currentIndex--;
    updateSlider();
  });

  const startDrag = (e) => {
    isDragging = true;
    startX = e.type.includes("mouse") ? e.pageX : e.touches[0].clientX;
    cardsContainer.style.transition = "none";
    cancelAnimationFrame(animationID);
  };

  const drag = (e) => {
    if (!isDragging) return;
    const currentX = e.type.includes("mouse") ? e.pageX : e.touches[0].clientX;
    const diff = currentX - startX;
    currentTranslate = prevTranslate + diff;
    setSliderPosition();
  };

  const endDrag = (e) => {
    if (!isDragging) return;
    isDragging = false;
    const endX = e.type.includes("mouse") ? e.pageX : e.changedTouches[0].clientX;
    const diff = endX - startX;
    const threshold = getCardWidth() / 4;
    if (diff < -threshold) currentIndex++;
    if (diff > threshold) currentIndex--;
    updateSlider();
  };

  function setSliderPosition() {
    cardsContainer.style.transform = `translateX(${currentTranslate}px)`;
    animationID = requestAnimationFrame(setSliderPosition);
  }

  ["touchstart", "mousedown"].forEach((evt) =>
    cardsContainer.addEventListener(evt, startDrag, { passive: true })
  );
  ["touchmove", "mousemove"].forEach((evt) =>
    cardsContainer.addEventListener(evt, drag, { passive: true })
  );
  ["touchend", "mouseup", "mouseleave"].forEach((evt) =>
    cardsContainer.addEventListener(evt, endDrag, { passive: true })
  );

  window.addEventListener("resize", () => updateSlider(false));
  window.addEventListener("load", updateSlider);
})();

/* ========================= Newly Added Properties =========================== */

(() => {
  const sliders = document.querySelectorAll('.slider-container-new');
  sliders.forEach((container) => {
    const slider = container.querySelector('.slider');
    const nextBtn = container.querySelector('.right');
    const prevBtn = container.querySelector('.left');

    if (!slider || !nextBtn || !prevBtn) return;

    nextBtn.addEventListener('click', () => {
      slider.scrollBy({ left: slider.offsetWidth, behavior: 'smooth' });
    });

    prevBtn.addEventListener('click', () => {
      slider.scrollBy({ left: -slider.offsetWidth, behavior: 'smooth' });
    });
  });
})();



/* ========================= Seller Recommendation =========================== */

(() => {
  const sliders = document.querySelectorAll(".slider-seller");
  const nextSeller = document.getElementById("nextSeller");
  const prevSeller = document.getElementById("prevSeller");
  if (!sliders.length || !nextSeller || !prevSeller) return;

  // Function to get card width dynamically
  function getCardWidth(slider) {
    const card = slider.querySelector(".card-seller");
    return card ? card.offsetWidth + 20 : 300;
  }

  // Scroll Right
  nextSeller.addEventListener("click", () => {
    sliders.forEach(slider => {
      slider.scrollBy({ left: getCardWidth(slider), behavior: "smooth" });
    });
  });

  // Scroll Left
  prevSeller.addEventListener("click", () => {
    sliders.forEach(slider => {
      slider.scrollBy({ left: -getCardWidth(slider), behavior: "smooth" });
    });
  });
})();


/* ========================= Footer Tabs =========================== */
(() => {
  const tabs = document.querySelectorAll(".tab-link");
  const contents = document.querySelectorAll(".tab-content");
  const tabHeader = document.getElementById("tabHeader");
  if (!tabHeader || !tabs.length) return;

  let isDown = false;
  let startX, scrollLeft;
  let isDragging = false;

  tabs.forEach((tab) => {
    tab.addEventListener("click", (e) => {
      e.preventDefault();
      if (isDragging) return;
      tabs.forEach((t) => t.classList.remove("active"));
      contents.forEach((c) => c.classList.remove("active"));
      tab.classList.add("active");
      document.getElementById(tab.dataset.tab)?.classList.add("active");
      tabHeader.scrollTo({
        left: tab.offsetLeft - tabHeader.clientWidth / 2 + tab.clientWidth / 2,
        behavior: "smooth",
      });
    });
  });

  tabHeader.addEventListener("mousedown", (e) => {
    isDown = true;
    startX = e.pageX;
    scrollLeft = tabHeader.scrollLeft;
  });
  tabHeader.addEventListener("mouseleave", () => (isDown = false));
  tabHeader.addEventListener("mouseup", () => {
    isDown = false;
    setTimeout(() => (isDragging = false), 100);
  });
  tabHeader.addEventListener("mousemove", (e) => {
    if (!isDown) return;
    e.preventDefault();
    isDragging = true;
    const walk = (e.pageX - startX) * 1.2;
    tabHeader.scrollLeft = scrollLeft - walk;
  });

  tabHeader.addEventListener("touchstart", (e) => {
    isDown = true;
    startX = e.touches[0].pageX;
    scrollLeft = tabHeader.scrollLeft;
  });
  tabHeader.addEventListener("touchmove", (e) => {
    if (!isDown) return;
    isDragging = true;
    const walk = (e.touches[0].pageX - startX) * 1.2;
    tabHeader.scrollLeft = scrollLeft - walk;
  });
  tabHeader.addEventListener("touchend", () => {
    isDown = false;
    setTimeout(() => (isDragging = false), 100);
  });
})();



// Top picks slider================================================
const cardData = [
  {
    thumbs: [
      "images/toppick1.jpg",
      "https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=400",
      "https://images.unsplash.com/photo-1599423300746-b62533397364?w=400"
    ],
    properties: [
      {
        image: "images/toppick1.jpg",
        builderLogo: "images/medium.jpg",
        builderName: "S. Gambhir Buildtech",
        builderLink: "#",
        propertyName: "S Gambhir Skyline Apartments",
        propertyLocation: "Dwarka Mor, South West Delhi",
        price: "₹35.0 L - 1.1 Cr",
        details: "2, 3, 4 BHK Builder Floors"
      },
      {
        image: "https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=900",
        builderLogo: "https://via.placeholder.com/55",
        builderName: "Guru Ji Homes",
        builderLink: "#",
        propertyName: "Guru Ji Innovative Floors",
        propertyLocation: "Dwarka Mor, South West Delhi",
        price: "₹60.0 L - 1.0 Cr",
        details: "3 BHK Builder Floor"
      },
      {
        image: "https://images.unsplash.com/photo-1599423300746-b62533397364?w=900",
        builderLogo: "https://via.placeholder.com/55",
        builderName: "Infinity Innovations",
        builderLink: "#",
        propertyName: "The Sunrise Apartments",
        propertyLocation: "Uttam Nagar, New Delhi",
        price: "₹70.0 L - 1.2 Cr",
        details: "3, 4 BHK Builder Floors"
      }
    ]
  },
  {
    thumbs: [
      "images/toppick2.jpg",
      "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400",
      "https://images.unsplash.com/photo-1599423300746-b62533397364?w=400"
    ],
    properties: [
      {
        image: "images/toppick2.jpg",
        builderLogo: "images/medium.png",
        builderName: "Elite Constructions",
        builderLink: "#",
        propertyName: "Elite Heights",
        propertyLocation: "Sector 15, Gurugram",
        price: "₹85.0 L - 1.5 Cr",
        details: "2, 3 BHK Apartments"
      },
      {
        image: "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900",
        builderLogo: "https://via.placeholder.com/55",
        builderName: "Skyline Group",
        builderLink: "#",
        propertyName: "Skyline Vista Homes",
        propertyLocation: "Noida Sector 76",
        price: "₹95.0 L - 1.7 Cr",
        details: "3, 4 BHK Builder Floors"
      },
      {
        image: "https://images.unsplash.com/photo-1599423300746-b62533397364?w=900",
        builderLogo: "https://via.placeholder.com/55",
        builderName: "Urban Builders",
        builderLink: "#",
        propertyName: "Urban Luxe Apartments",
        propertyLocation: "Dwarka Mor, Delhi",
        price: "₹75.0 L - 1.3 Cr",
        details: "2, 3 BHK Builder Floors"
      }
    ]
  },
  {
    thumbs: [
      "images/toppick1.jpg",
      "https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?w=400",
      "https://images.unsplash.com/photo-1580587771525-78b9dba3b914?w=400"
    ],
    properties: [
      {
        image: "images/toppick1.jpg",
        builderLogo: "https://via.placeholder.com/55",
        builderName: "DreamLand Developers",
        builderLink: "#",
        propertyName: "Dreamland Residency",
        propertyLocation: "Rajouri Garden, New Delhi",
        price: "₹1.2 Cr - 2.0 Cr",
        details: "3, 4, 5 BHK Flats"
      },
      {
        image: "https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?w=900",
        builderLogo: "https://via.placeholder.com/55",
        builderName: "Silver Homes",
        builderLink: "#",
        propertyName: "Silver Edge Floors",
        propertyLocation: "Punjabi Bagh, New Delhi",
        price: "₹1.5 Cr - 2.2 Cr",
        details: "3, 4 BHK Builder Floors"
      },
      {
        image: "https://images.unsplash.com/photo-1580587771525-78b9dba3b914?w=900",
        builderLogo: "https://via.placeholder.com/55",
        builderName: "Bright Builders",
        builderLink: "#",
        propertyName: "Bright Horizon Apartments",
        propertyLocation: "Janakpuri, New Delhi",
        price: "₹1.0 Cr - 1.8 Cr",
        details: "2, 3 BHK Builder Floors"
      }
    ]
  }
];

const slider = document.getElementById('cardSlider');

cardData.forEach((cardSet, cardIndex) => {
  const wrapper = document.createElement('div');
  wrapper.classList.add('card-wrapper');
  wrapper.innerHTML = `
    <div class="thumbnail-bar" id="thumbBar-${cardIndex}">
      ${cardSet.thumbs.map((t,i)=>`<div class="thumb ${i===0?'active':''}" data-index="${i}"><img src="${t}" alt=""></div>`).join('')}
    </div>
    <div class="card">
      <div class="card-image"><img id="mainImage-${cardIndex}" src="${cardSet.properties[0].image}" alt=""></div>
      <div class="card-info">
        <div>
          <div class="builder">
            <img id="builderLogo-${cardIndex}" src="${cardSet.properties[0].builderLogo}" alt="">
            <div class="builder-text">
              <h3 id="builderName-${cardIndex}">${cardSet.properties[0].builderName}</h3>
              <a href="${cardSet.properties[0].builderLink}" id="builderLink-${cardIndex}">View Projects</a>
            </div>
          </div>
          <div class="property-name" id="propertyName-${cardIndex}">${cardSet.properties[0].propertyName}</div>
          <div class="property-location" id="propertyLocation-${cardIndex}">${cardSet.properties[0].propertyLocation}</div>
          <div class="price" id="propertyPrice-${cardIndex}">${cardSet.properties[0].price}</div>
          <div class="details" id="propertyDetails-${cardIndex}">${cardSet.properties[0].details}</div>
        </div>
        <button class="contact-btn">Contact</button>
      </div>
    </div>
  `;
  slider.appendChild(wrapper);

  // Thumbnail logic
  const thumbs = wrapper.querySelectorAll('.thumb');
  const mainImage = wrapper.querySelector(`#mainImage-${cardIndex}`);
  const builderLogo = wrapper.querySelector(`#builderLogo-${cardIndex}`);
  const builderName = wrapper.querySelector(`#builderName-${cardIndex}`);
  const builderLink = wrapper.querySelector(`#builderLink-${cardIndex}`);
  const propertyName = wrapper.querySelector(`#propertyName-${cardIndex}`);
  const propertyLocation = wrapper.querySelector(`#propertyLocation-${cardIndex}`);
  const propertyPrice = wrapper.querySelector(`#propertyPrice-${cardIndex}`);
  const propertyDetails = wrapper.querySelector(`#propertyDetails-${cardIndex}`);

  thumbs.forEach((thumb, index) => {
    thumb.addEventListener('click', () => {
      thumbs.forEach(t => t.classList.remove('active'));
      thumb.classList.add('active');
      const prop = cardSet.properties[index];
      mainImage.src = prop.image;
      builderLogo.src = prop.builderLogo;
      builderName.textContent = prop.builderName;
      builderLink.href = prop.builderLink;
      propertyName.textContent = prop.propertyName;
      propertyLocation.textContent = prop.propertyLocation;
      propertyPrice.textContent = prop.price;
      propertyDetails.textContent = prop.details;
    });
  });
});

// Arrow control
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');

prevBtn.addEventListener('click', () => {
  slider.scrollBy({ left: -slider.offsetWidth, behavior: 'smooth' });
});
nextBtn.addEventListener('click', () => {
  slider.scrollBy({ left: slider.offsetWidth, behavior: 'smooth' });
});













