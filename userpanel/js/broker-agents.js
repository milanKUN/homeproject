// ---- Scroll between About and Properties ----
const tabs = document.querySelectorAll('.broker-tab');
const stickyTabs = document.querySelector('.broker-tabs');
const header = document.getElementById('header');

function getStickyOffset() {
  // Calculate combined sticky area height (header + tabs)
  const headerHeight = header ? header.offsetHeight : 0;
  const tabsHeight = stickyTabs ? stickyTabs.offsetHeight : 0;
  return headerHeight + tabsHeight + 10; // +10px for safe spacing
}

tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    tabs.forEach(t => t.classList.remove('broker-active'));
    tab.classList.add('broker-active');

    const target = document.getElementById(tab.dataset.target);
    if (target) {
      const offset = getStickyOffset();
      const targetPosition = target.getBoundingClientRect().top + window.scrollY - offset;

      window.scrollTo({
        top: targetPosition,
        behavior: 'smooth'
      });

      // ✅ Optional fine-tuning for "Active Properties"
      if (tab.dataset.target === "properties") {
        setTimeout(() => window.scrollBy(0, -1), 500);
      }
    }
  });
});

// ---- Subtabs Filter ----
const subtabs = document.querySelectorAll('.broker-subtab');
const propertyCards = document.querySelectorAll('.broker-property-card');

function filterProperties(type) {
  propertyCards.forEach(card => {
    card.style.display = (card.dataset.type === type) ? 'block' : 'none';
  });
}

subtabs.forEach(subtab => {
  subtab.addEventListener('click', () => {
    subtabs.forEach(s => s.classList.remove('broker-active'));
    subtab.classList.add('broker-active');
    filterProperties(subtab.dataset.type);
  });
});

// ✅ Default: show "Buy" properties on load
document.addEventListener('DOMContentLoaded', () => {
  filterProperties('buy');
});

// ---- Drag scroll on subtabs ----
const subtabContainer = document.getElementById('broker-subtabs');
let isDown = false;
let startX;
let scrollLeft;

if (subtabContainer) {
  subtabContainer.addEventListener('mousedown', e => {
    isDown = true;
    startX = e.pageX - subtabContainer.offsetLeft;
    scrollLeft = subtabContainer.scrollLeft;
  });

  subtabContainer.addEventListener('mouseleave', () => isDown = false);
  subtabContainer.addEventListener('mouseup', () => isDown = false);

  subtabContainer.addEventListener('mousemove', e => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - subtabContainer.offsetLeft;
    const walk = (x - startX);
    subtabContainer.scrollLeft = scrollLeft - walk;
  });
}

// ---- Optional: Auto-highlight active tab while scrolling ----
window.addEventListener('scroll', () => {
  const about = document.getElementById('about');
  const properties = document.getElementById('properties');
  const scrollY = window.scrollY;
  const offset = getStickyOffset();

  if (about && properties) {
    if (scrollY >= properties.offsetTop - offset - 100) {
      tabs.forEach(t => t.classList.remove('broker-active'));
      document.querySelector('[data-target="properties"]').classList.add('broker-active');
    } else {
      tabs.forEach(t => t.classList.remove('broker-active'));
      document.querySelector('[data-target="about"]').classList.add('broker-active');
    }
  }
});
