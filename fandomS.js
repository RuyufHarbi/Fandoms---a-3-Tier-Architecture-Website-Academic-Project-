function includeHTML() {
  document.querySelectorAll('[data-include]').forEach(el => {
    const file = el.getAttribute('data-include');
    fetch(file)
      .then(response => response.text())
      .then(data => {
        el.innerHTML = data;
      });
  });
}

const images = [
  'images/Resident Evil4.jpg',
  'images/fortnite1.jpg',
  'images/Mario.avif',
  'images/marvel rivals1.webp',
  'images/Minecraft1.jpg'
];

let currentSlide = 0;

window.onload = () => {
  // أولاً ندمج الهيدر والفوتر
  includeHTML();

  // بعدها نجهز السلايدر لو العنصر موجود
  const track = document.getElementById('sliderTrack');
  if (track) {
    images.forEach(src => {
      const img = document.createElement('img');
      img.src = src;
      track.appendChild(img);
    });

    setInterval(() => {
      currentSlide = (currentSlide + 1) % images.length;
      track.style.transform = `translateX(-${currentSlide * 800}px)`;
    }, 3000);
  }
};
