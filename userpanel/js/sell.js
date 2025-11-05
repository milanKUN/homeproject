 const tabs = document.querySelectorAll('.tab');
    const ownerFields = document.getElementById('ownerFields');
    const formTitle = document.getElementById('formTitle');
    const formInner = document.getElementById('formInner');

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        // Switch active tab
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        // Add fade-out
        formInner.classList.remove('show');
        setTimeout(() => {
          // Toggle content
          if (tab.dataset.tab === 'broker') {
            ownerFields.style.display = 'none';
            formTitle.innerHTML = "Welcome <strong>Broker/Builder</strong>! Let’s get started";
          } else {
            ownerFields.style.display = 'block';
            formTitle.innerHTML = "New to <strong>Property?</strong> Let’s get you started";
          }

          // Fade back in
          formInner.classList.add('show');
        }, 200);
      });
    });

    // Option button toggle
    const options = document.querySelectorAll('.option');
    options.forEach(option => {
      option.addEventListener('click', () => {
        option.parentElement.querySelectorAll('.option').forEach(o => o.classList.remove('active'));
        option.classList.add('active');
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
