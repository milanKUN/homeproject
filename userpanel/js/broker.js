      // Smooth scroll from hero button to broker plan section
    document.addEventListener("DOMContentLoaded", () => {
      const heroBtn = document.querySelector(".hero-btn");
      const pricingSection = document.querySelector(".pricing-section");

      if (heroBtn && pricingSection) {
        heroBtn.addEventListener("click", (e) => {
          e.preventDefault();
          const headerOffset = 80;
          const sectionPosition = pricingSection.getBoundingClientRect().top + window.scrollY - headerOffset;
          window.scrollTo({ top: sectionPosition, behavior: "smooth" });
        });
      }
    });

      // plans code 

    const planButtons = document.querySelectorAll(".broker-plan-toggle button");
    const originalPrice = document.querySelector(".broker-plan-original-price");
    const discountedPrice = document.querySelector(".broker-plan-discounted-price");
    const duration = document.querySelector(".broker-plan-duration");
    const heading = document.querySelector(".broker-plan-heading");

    const plans = {
      3: {
        title: "Starter — For first-time brokers",
        original: 10000,
        discount: 995,
        duration: "3 months",
      },
      6: {
        title: "Professional — For growing portfolios",
        original: 20000,
        discount: 1707,
        duration: "6 months",
      },
      12: {
        title: "Premium — For power agents",
        original: 30000,
        discount: 2993,
        duration: "12 months",
      },
    };

    planButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        planButtons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");

        const plan = plans[btn.dataset.plan];
        originalPrice.textContent = `Rs ${plan.original.toLocaleString()}`;
        discountedPrice.textContent = `Rs ${plan.discount.toLocaleString()}`;
        duration.textContent = `/ ${plan.duration}`;
        heading.textContent = plan.title;
      });
    });



    /// faq section smmooth scroll
const faqBlocks = document.querySelectorAll(".faq-item");

faqBlocks.forEach((block) => {
  const question = block.querySelector(".faq-question");
  const answer = block.querySelector(".faq-answer");

  question.addEventListener("click", () => {
    const isActive = block.classList.contains("active");

    // Close all other FAQs
    faqBlocks.forEach((item) => {
      item.classList.remove("active");
      item.querySelector(".faq-answer").style.maxHeight = null;
    });

    // Toggle current FAQ
    if (!isActive) {
      block.classList.add("active");
      answer.style.maxHeight = answer.scrollHeight + "px";
    }
  });
});

// testimonial slider

  const reviewTrack = document.getElementById('reviewTrack');
  const reviewNext = document.getElementById('reviewNext');
  const reviewPrev = document.getElementById('reviewPrev');
  let reviewIndex = 0;

  function updateReviewSlider() {
    const card = document.querySelector('.review-card');
    if (!card) return;
    const gap = 30; // matches CSS gap
    const cardWidth = card.offsetWidth + gap;
    const visibleCards = window.innerWidth <= 992 ? 1 : 2;
    const totalCards = document.querySelectorAll('.review-card').length;
    const maxIndex = Math.max(0, totalCards - visibleCards);
    if (reviewIndex < 0) reviewIndex = maxIndex;
    if (reviewIndex > maxIndex) reviewIndex = 0;
    reviewTrack.style.transform = `translateX(${-reviewIndex * cardWidth}px)`;
  }

  reviewNext.addEventListener('click', () => {
    reviewIndex++;
    updateReviewSlider();
  });

  reviewPrev.addEventListener('click', () => {
    reviewIndex--;
    updateReviewSlider();
  });

  window.addEventListener('resize', updateReviewSlider);
  window.addEventListener('load', updateReviewSlider);

  /* === Touch/Swipe Support === */
  let startX = 0;
  let moveX = 0;
  let isDragging = false;

  reviewTrack.addEventListener('touchstart', (e) => {
    startX = e.touches[0].clientX;
    isDragging = true;
  });

  reviewTrack.addEventListener('touchmove', (e) => {
    if (!isDragging) return;
    moveX = e.touches[0].clientX;
  });

  reviewTrack.addEventListener('touchend', () => {
    if (!isDragging) return;
    const diff = startX - moveX;
    const swipeThreshold = 50; // Minimum swipe distance (px)
    if (diff > swipeThreshold) {
      // Swipe left → next
      reviewIndex++;
    } else if (diff < -swipeThreshold) {
      // Swipe right → previous
      reviewIndex--;
    }
    updateReviewSlider();
    isDragging = false;
  });
