
document.querySelector('#search-icon').onclick = () => {
  document.querySelector('#search-form').classList.toggle('active');
};

document.querySelector('#close').onclick = () => {
  document.querySelector('#search-form').classList.remove('active');
};


// // search query
// $(document).ready(function () {
//   $('#search-form').on('submit', function (e) {
//     e.preventDefault();

//     var searchTerm = $('#search-box').val();

//     if (searchTerm) {
//       window.location.href = 'menu.html?search=' + encodeURIComponent(searchTerm);
//     }
//   });
// });


// Slider
document.addEventListener('DOMContentLoaded', () => {
  const slides = document.querySelectorAll('.slider-item');
  const nextBtn = document.querySelector('[data-next-btn]');
  const prevBtn = document.querySelector('[data-prev-btn]');
  let currentIndex = 0;

  const showSlide = (index) => {
    slides.forEach((slide, i) => {
      slide.classList.toggle('active', i === index);
    });
  };

  const nextSlide = () => {
    currentIndex = (currentIndex + 1) % slides.length;
    showSlide(currentIndex);
  };

  const prevSlide = () => {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    showSlide(currentIndex);
  };

  nextBtn.addEventListener('click', nextSlide);
  prevBtn.addEventListener('click', prevSlide);

  setInterval(nextSlide, 5000); // Auto slides every 5 seconds
});

// Reviews slider
var swiper = new Swiper(".review-slider", {
  spaceBetween: 20,
  centeredSlides: true,
  autoplay: {
    delay: 7500,
    disableOnInteraction: false,
  },
  loop: true,
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    640: {
      slidesPerView: 2,
    },
    768: {
      slidesPerView: 2,
    },
    1024: {
      slidesPerView: 3,
    },
  },
});






