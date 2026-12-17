const clocks = [...document.querySelectorAll('[data-expires]')]
const offset = Number(document.querySelector('.transaction-list').dataset.now) - performance.now()
function tick() {
    for (const clock of clocks) {
        const remaining = Math.ceil(
            (Number(clock.dataset.expires) - offset - performance.now()) / 1000,
        )
        if (remaining <= 0) {
            location.reload()
            return
        }
        clock.textContent = [Math.floor(remaining / 60), remaining % 60]
            .map((n) => String(n).padStart(2, '0'))
            .join(':')
    }
}
if (clocks.length) {
    tick()
    setInterval(tick, 1000)
}
