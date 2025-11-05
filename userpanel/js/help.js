/* ==========================
   HELP PAGE FUNCTIONALITY
========================== */

// ✅ Safe DOM load wrapper (executes only if help page exists)
document.addEventListener("DOMContentLoaded", () => {

  /* ----- Smooth FAQ Accordion ----- */
  const faqItems = document.querySelectorAll(".help-faq-item");
  if (faqItems.length) {
    faqItems.forEach(item => {
      const question = item.querySelector(".help-faq-question");
      const answer = item.querySelector(".help-faq-answer");

      question.addEventListener("click", () => {
        const isOpen = item.classList.contains("active");

        // Close all
        faqItems.forEach(i => {
          i.classList.remove("active");
          i.querySelector(".help-faq-answer").style.height = "0px";
        });

        // Toggle clicked
        if (!isOpen) {
          item.classList.add("active");
          answer.style.height = answer.scrollHeight + "px";
        } else {
          item.classList.remove("active");
          answer.style.height = "0px";
        }
      });
    });
  }

  /* ----- Scroll to Contact Form ----- */
  const helpCards = document.querySelectorAll(".help-card");
  const contactSection = document.querySelector(".help-contact");

  if (helpCards.length > 1 && contactSection) {
    helpCards[1].addEventListener("click", () => {
      contactSection.scrollIntoView({ behavior: "smooth" });
    });
  }

  /* ----- Form Submission ----- */
  const helpForm = document.getElementById("helpForm");
  if (helpForm) {
    helpForm.addEventListener("submit", e => {
      e.preventDefault();
      alert("✅ Thank you! Your message has been submitted successfully.");
      helpForm.reset();
    });
  }
});