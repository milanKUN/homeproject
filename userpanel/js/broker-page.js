const brokers = [
  {
    name: "Bhushans Realty",
    profileImg: "images/medium.jpg",
    experience: "0 years",
    properties: "43",
    ownership: "Proprietorship",
    areas: ["New Town", "Dhapa"],
    gallery: [
      "https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=800&q=80",
    ],
  },
  {
    name: "Skyline Estates",
    profileImg: "images/medium.png",
    experience: "5 years",
    properties: "125",
    ownership: "Private Ltd",
    areas: ["Salt Lake", "Bidhannagar"],
    gallery: [
      "https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1523217582562-09d0def993a6?auto=format&fit=crop&w=800&q=80",
    ],
  },
  {
    name: "Dream Homes Agency",
    profileImg: "images/logo.png",
    experience: "3 years",
    properties: "88",
    ownership: "Partnership",
    areas: ["Park Street", "Howrah"],
    gallery: [
      "https://images.unsplash.com/photo-1505691723518-36a5ac3be353?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1523217582562-09d0def993a6?auto=format&fit=crop&w=800&q=80",
    ],
  },
];

const container = document.getElementById("brokerContainer");

brokers.forEach((broker, index) => {
  const card = document.createElement("div");
  card.classList.add("broker-list-card");

  const thumbs = broker.gallery
    .map(
      (img, i) =>
        `<img src="${img}" alt="thumb" class="${
          i === 0 ? "active" : ""
        }" data-index="${i}" />`
    )
    .join("");

  const areaTags = broker.areas.map((area) => `<span>${area}</span>`).join("");

  card.innerHTML = `
  <div class="broker-list-gallery">
    <img src="${broker.gallery[0]}" class="broker-list-main-img" id="main-${index}" alt="${broker.name}">
    <div class="broker-list-thumbs" id="thumbs-${index}">
      ${thumbs}
    </div>
  </div>
  <div class="broker-list-content">
    <div class="broker-list-profile">
      <img src="${broker.profileImg}" alt="${broker.name}">
      <div class="broker-list-name">${broker.name}</div>
    </div>
    <div class="broker-list-details">
      <p><strong>Experience:</strong> ${broker.experience}</p>
      <p><strong>Properties Listed:</strong> ${broker.properties}</p>
      <p><strong>Ownership:</strong> ${broker.ownership}</p>
    </div>
    <div class="broker-list-areas">
      <h4>Areas of Operation</h4>
      <div class="broker-list-area-tags">${areaTags}</div>
    </div>
    <button class="broker-list-btn" onclick="location.href='broker-agents.html'">
      View All Details
    </button>
  </div>


    `;

  container.appendChild(card);

  // Gallery switching logic
  const mainImg = card.querySelector(`#main-${index}`);
  const thumbsDiv = card.querySelector(`#thumbs-${index}`);
  thumbsDiv.querySelectorAll("img").forEach((thumb) => {
    thumb.addEventListener("click", () => {
      mainImg.src = thumb.src;
      thumbsDiv
        .querySelectorAll("img")
        .forEach((t) => t.classList.remove("active"));
      thumb.classList.add("active");
    });
  });
});
