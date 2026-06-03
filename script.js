let idx = 0;
const slides = document.querySelectorAll('.slide');

function changeSlide(n) {
    if (!slides.length) return;
    slides[idx].classList.remove('active');
    idx = (idx + n + slides.length) % slides.length;
    slides[idx].classList.add('active');
}

setInterval(() => changeSlide(1), 3000);