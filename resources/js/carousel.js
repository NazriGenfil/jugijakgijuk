const carousel = document.querySelector('.promo-carousel')
const slides = [...carousel.querySelectorAll('[data-tone]')]
const dots = carousel.querySelectorAll('[data-slide]')
let current = 0
function show(index) {
    current = (index + slides.length) % slides.length
    slides.forEach((slide, i) => {
        slide.hidden = current !== i
        dots[i].classList.toggle('active', current === i)
        dots[i].setAttribute('aria-current', current === i)
    })
    carousel.className = 'promo-carousel promo-' + slides[current].dataset.tone
}
dots.forEach((btn, i) => btn.addEventListener('click', () => show(i)))
carousel.querySelector('[data-prev]').onclick = () => show(current - 1)
carousel.querySelector('[data-next]').onclick = () => show(current + 1)
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    setInterval(() => {
        if (!document.hidden && !carousel.matches(':focus-within')) show(current + 1)
    }, 6000)
}

const search = document.getElementById('journey-search')
search.querySelector('.swap').onclick = () => {
    const { asal, tujuan } = search.elements
    const old = asal.value
    asal.value = tujuan.value
    tujuan.value = old
    search.requestSubmit()
}
search.addEventListener('change', (event) => {
    if (event.target.tagName === 'SELECT') search.requestSubmit()
})
