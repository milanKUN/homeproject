// footer.js

document.addEventListener('DOMContentLoaded', function () {
  const toggles = document.querySelectorAll('.submenu-toggle');

  toggles.forEach(item => {
    item.addEventListener('click', function (e) {
      e.preventDefault();
      const parentLi = item.closest('.has-submenu');
      parentLi.classList.toggle('submenu-open');
    });
  });
});



//// Mobile footerbar
 // Active tab switching (excluding Home link)
    const items = document.querySelectorAll('.footerbar-item:not(a)');
    items.forEach(item => {
      item.addEventListener('click', () => {
        document.querySelectorAll('.footerbar-item').forEach(i => i.classList.remove('active'));
        item.classList.add('active');
      });
    });




  // When user clicks + button → redirect to property-post.html
  const addBtn = document.getElementById('addBtn');

  addBtn.addEventListener('click', () => {
    window.location.href = 'sell.html';
  });