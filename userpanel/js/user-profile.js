document.addEventListener("DOMContentLoaded", () => {
  // ==============================
  // Desktop Sidebar Navigation
  // ==============================
  const menuItems = document.querySelectorAll("#sidebar-menu li");
  const sections = document.querySelectorAll(".content-section");

  if (menuItems.length && sections.length) {
    menuItems.forEach(item => {
      item.addEventListener("click", () => {
        menuItems.forEach(i => i.classList.remove("active"));
        sections.forEach(sec => sec.classList.remove("active"));

        item.classList.add("active");
        const targetSection = document.getElementById(item.dataset.target);
        if (targetSection) targetSection.classList.add("active");

        // Scroll to top for better UX
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    });
  }

  // ==============================
  // My Activity Tabs & Mobile Accordion
  // ==============================
  const activityTabs = document.querySelectorAll(".activity-tab");
  const activityContents = document.querySelectorAll(".activity-content");

  if (activityTabs.length && activityContents.length) {
    activityTabs.forEach(tab => {
      tab.addEventListener("click", () => {
        const targetId = tab.dataset.tab;

        // Remove active class from all tabs
        activityTabs.forEach(t => t.classList.remove("active"));

        // Hide all content sections
        activityContents.forEach(content => {
          content.style.display = "none";
          content.classList.remove("active");
        });

        // Activate clicked tab and its content
        tab.classList.add("active");
        const targetContent = document.getElementById(targetId);
        if (targetContent) {
          targetContent.style.display = "block";
          targetContent.classList.add("active");
        }
      });
    });

    // Show default tab on load
    const defaultTab = document.querySelector(".activity-tab.active");
    if (defaultTab) {
      const defaultContent = document.getElementById(defaultTab.dataset.tab);
      if (defaultContent) defaultContent.style.display = "block";
    }
  }

  // === Mobile Accordion Toggle ===
  const accordions = document.querySelectorAll(".accordion-section .accordion-header");
  accordions.forEach(header => {
    header.addEventListener("click", () => {
      header.classList.toggle("active");
      const content = header.nextElementSibling;
      if (content) content.classList.toggle("open");

      // Scroll into view when opening
      if (content && content.classList.contains("open")) {
        setTimeout(() => {
          header.scrollIntoView({ behavior: "smooth", block: "start" });
        }, 200);
      }
    });
  });



  
  // ==============================
  // Edit Profile Popup
  // ==============================
  const editButtons = document.querySelectorAll(".edit-profile-btn");
  const popup = document.getElementById("profilePopup");
  const cancelBtn = document.querySelector(".cancel-btn");
  const form = document.getElementById("editProfileForm");
  const nameField = document.getElementById("profileName");
  const emailField = document.getElementById("profileEmail");
  const profilePics = document.querySelectorAll(".profile-pic");

  if (editButtons.length && popup && cancelBtn && form) {
    // Open popup
    editButtons.forEach(btn => {
      btn.addEventListener("click", () => {
        popup.style.display = "flex";
      });
    });

    // Close popup
    cancelBtn.addEventListener("click", () => {
      popup.style.display = "none";
    });

    // Save changes
    form.addEventListener("submit", e => {
      e.preventDefault();

      const newName = nameField.value.trim();
      const newEmail = emailField.value.trim();
      const newImage = document.getElementById("profileImage").files[0];

      // Update text
      document.querySelectorAll(".sidebar h2, .profile-header h2").forEach(el => (el.textContent = newName));
      document.querySelectorAll(".sidebar p, .profile-header p").forEach(el => (el.textContent = newEmail));

      // Update all profile pictures
      if (newImage) {
        const reader = new FileReader();
        reader.onload = e => {
          profilePics.forEach(pic => {
            pic.style.backgroundImage = `url('${e.target.result}')`;
            pic.style.backgroundSize = "cover";
            pic.style.backgroundPosition = "center";
          });
        };
        reader.readAsDataURL(newImage);
      }

      popup.style.display = "none";
    });
  }

  // ==============================
  // Edit Listing Popup
  // ==============================
  const listingButtons = document.querySelectorAll(".action-btn");
  const listingPopup = document.getElementById("listingPopup");
  const cancelListingBtn = document.querySelector(".cancel-listing-btn");
  const listingForm = document.getElementById("editListingForm");
  let currentListingCard = null;

  if (listingButtons.length && listingPopup && cancelListingBtn && listingForm) {
    // Open popup
    listingButtons.forEach(btn => {
      btn.addEventListener("click", e => {
        e.preventDefault();
        currentListingCard = e.target.closest(".property-card");
        if (!currentListingCard) return;

        const title = currentListingCard.querySelector("h4")?.textContent || "";
        const price = currentListingCard.querySelector("h3")?.textContent.replace(/[₹,]/g, "").trim() || "";
        const location = currentListingCard.querySelector(".location")?.textContent || "";
        const details = currentListingCard.querySelector(".details")?.textContent || "";

        document.getElementById("listingTitle").value = title;
        document.getElementById("listingPrice").value = price;
        document.getElementById("listingLocation").value = location;
        document.getElementById("listingDetails").value = details;

        listingPopup.style.display = "flex";
      });
    });

    // Close popup
    cancelListingBtn.addEventListener("click", () => {
      listingPopup.style.display = "none";
    });

    // Save listing edits
    listingForm.addEventListener("submit", e => {
      e.preventDefault();
      if (!currentListingCard) return;

      const newTitle = document.getElementById("listingTitle").value;
      const newPrice = document.getElementById("listingPrice").value;
      const newLocation = document.getElementById("listingLocation").value;
      const newDetails = document.getElementById("listingDetails").value;
      const newImage = document.getElementById("listingImage").files[0];

      // Update fields
      currentListingCard.querySelector("h3").textContent = `₹${newPrice}`;
      currentListingCard.querySelector("h4").textContent = newTitle;
      currentListingCard.querySelector(".location").textContent = newLocation;
      currentListingCard.querySelector(".details").textContent = newDetails;

      if (newImage) {
        const reader = new FileReader();
        reader.onload = e => {
          currentListingCard.querySelector(".property-img").src = e.target.result;
        };
        reader.readAsDataURL(newImage);
      }

      listingPopup.style.display = "none";
    });
  }

  // ==============================
  // Handle Window Resize (Desktop Reset)
  // ==============================
  window.addEventListener("resize", () => {
    if (window.innerWidth > 900 && sections.length) {
      const activeMenu = document.querySelector("#sidebar-menu li.active");
      const target = activeMenu ? activeMenu.dataset.target : "activity";
      sections.forEach(sec => sec.classList.remove("active"));
      const el = document.getElementById(target);
      if (el) el.classList.add("active");
    }
  });
});
