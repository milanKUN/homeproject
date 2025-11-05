document.addEventListener("DOMContentLoaded", function () {
  const cardData = {
    1: [
      {
        img: "images/pexels-pixabay-269077.jpg",
        price: "₹80,000",
        title: "4 BHK Apartment",
        location: "DLF New Town Heights"
      },
      {
        img: "images/pexels-expect-best-323780.jpg",
        price: "₹82,000",
        title: "4 BHK Apartment",
        location: "DLF Phase 2, New Town"
      },
      {
        img: "images/pexels-binyamin-mellish-1396122.jpg",
        price: "₹83,000",
        title: "Luxury 4 BHK Apartment",
        location: "DLF Heights, Sector V"
      }
    ],
    2: [
      {
        img: "https://via.placeholder.com/100x100",
        price: "₹11,000",
        title: "2 BHK Apartment",
        location: "Keshtopur, Kolkata"
      },
      {
        img: "images/pexels-expect-best-323772.jpg",
        price: "₹12,500",
        title: "2 BHK Apartment",
        location: "Salt Lake, Kolkata"
      },
      {
        img: "images/pexels-binyamin-mellish-186077.jpg",
        price: "₹14,000",
        title: "Modern 2 BHK Flat",
        location: "Newtown, Action Area I"
      }
    ]
  };

  const cards = document.querySelectorAll(".rent-featured-card");

  cards.forEach(card => {
    const cardId = card.getAttribute("data-card");
    const leftBtn = card.querySelector(".left-btn");
    const rightBtn = card.querySelector(".right-btn");
    const img = card.querySelector(".rent-featured-img");
    const price = card.querySelector(".rent-featured-price");
    const title = card.querySelector("h4");
    const location = card.querySelector("p");

    let index = 0;

    function updateCard() {
      const data = cardData[cardId][index];
      img.src = data.img;
      price.textContent = data.price;
      title.textContent = data.title;
      location.textContent = data.location;
    }

    rightBtn.addEventListener("click", () => {
      index = (index + 1) % cardData[cardId].length;
      updateCard();
    });

    leftBtn.addEventListener("click", () => {
      index = (index - 1 + cardData[cardId].length) % cardData[cardId].length;
      updateCard();
    });
  });
});