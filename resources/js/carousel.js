const carousel = document.querySelector('.promo-carousel')
const slides = carousel.querySelectorAll('.promo-slide')
const dots = carousel.querySelectorAll('[data-slide]')
const autoplay = carousel.querySelector('[data-autoplay]')
let current = 0
let timer

function show(index) {
    current = (index + slides.length) % slides.length
    slides.forEach((slide, i) => {
        slide.inert = current !== i
        dots[i].setAttribute('aria-current', current === i)
    })
}

function setAutoplay(enabled) {
    clearInterval(timer)
    autoplay.setAttribute('aria-label', enabled ? 'Jeda pergantian slide' : 'Putar otomatis')
    autoplay.classList.toggle('paused', !enabled)
    if (enabled) {
        timer = setInterval(() => {
            if (!document.hidden && !slides[current].matches(':focus-within, :hover')) show(current + 1)
        }, 6000)
    }
}

dots.forEach((button, i) => (button.onclick = () => show(i)))
carousel.querySelector('[data-prev]').onclick = () => show(current - 1)
carousel.querySelector('[data-next]').onclick = () => show(current + 1)
autoplay.onclick = () => setAutoplay(autoplay.classList.contains('paused'))
carousel.querySelector('.promo-controls').hidden = false
setAutoplay(!matchMedia('(prefers-reduced-motion: reduce)').matches)

let start
carousel.addEventListener('touchstart', (event) => {
    start = event.touches[0]
}, { passive: true })
carousel.addEventListener('touchend', (event) => {
    const end = event.changedTouches[0]
    const dx = end.clientX - start.clientX
    if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(end.clientY - start.clientY)) {
        show(current + (dx < 0 ? 1 : -1))
    }
})
