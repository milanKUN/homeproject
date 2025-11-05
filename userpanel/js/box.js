const slider = document.querySelector('.slider');
  const prevBtn = document.querySelector('.prev');
  const nextBtn = document.querySelector('.next');

  let currentIndex = 0;

  nextBtn.addEventListener('click', () => {
    const totalCards = document.querySelectorAll('.card').length;
    if (currentIndex < totalCards - 1) {
      currentIndex++;
      slider.style.transform = `translateX(-${currentIndex * 65}%)`;
    }
  });

  prevBtn.addEventListener('click', () => {
    if (currentIndex > 0) {
      currentIndex--;
      slider.style.transform = `translateX(-${currentIndex * 65}%)`;
    }
  });