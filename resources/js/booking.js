const form = document.querySelector('#booking-form')
const limit = Number(form.dataset.limit)
const coaches = [...form.querySelectorAll('[data-coach]')]
let coach =
    coaches.find((button) => button.dataset.coach === form.elements.coach_id.value) || coaches[0]
const selected = new Set()
const passengers = form.querySelector('#passengers')
const saved = new Map()
const previous = JSON.parse(passengers.dataset.previous)
let step = 2

function seatLabel(number) {
    return coach.dataset.code + '-' + number
}

function showStep(next) {
    step = next
    form.querySelectorAll('[data-step]').forEach(
        (panel) => (panel.hidden = Number(panel.dataset.step) !== step),
    )
    form.querySelectorAll('.step').forEach((indicator, i) =>
        indicator.classList.toggle('active', i < step),
    )
    form.querySelector('.booking-grid').hidden = step === 1
    if (step === 3) renderPassengers()
}

function update() {
    const count = selected.size
    form.querySelector('.seat-count').textContent = count + ' kursi dipilih'
    form.querySelector('[data-selected]').textContent =
        [...selected].map(seatLabel).join(', ') || 'Belum ada kursi'
    form.querySelector('[data-count]').textContent = count
    form.querySelector('[data-total]').textContent =
        'Rp' + (form.dataset.price * count).toLocaleString('id-ID')
    form.querySelector('[data-next-step][data-step]').disabled = !count
    for (const button of form.querySelectorAll('[data-map]:not([hidden]) [data-seat]')) {
        const chosen = selected.has(button.dataset.seat)
        button.classList.toggle('chosen', chosen)
        button.setAttribute('aria-pressed', chosen)
        button.title = count >= limit && !chosen ? 'Maksimal ' + limit + ' kursi' : ''
    }
}

function selectCoach(button) {
    coach = button
    selected.clear()
    form.elements.coach_id.value = coach.dataset.coach
    coaches.forEach((item) => item.classList.toggle('active', item === coach))
    form.querySelectorAll('[data-map]').forEach(
        (map) => (map.hidden = map.dataset.map !== coach.dataset.coach),
    )
    update()
}

function renderPassengers() {
    passengers.replaceChildren()
    Array.from(selected).forEach((seat, i) => {
        const row = document.querySelector('#passenger-template').content.cloneNode(true)
        row.querySelector('.passenger-title span').textContent = i + 1
        row.querySelector('b').textContent = 'Penumpang ' + (i + 1)
        row.querySelector('small').textContent = 'Kursi ' + seatLabel(seat)
        const values = saved.get(seatLabel(seat)) || { seat_number: seat }
        for (const input of row.querySelectorAll('[data-field]')) {
            const field = input.dataset.field
            input.name = 'passengers[' + i + '][' + field + ']'
            input.value = values[field] ?? input.value
            input.oninput = () => {
                values[field] = input.value
            }
        }
        saved.set(seatLabel(seat), values)
        passengers.append(row)
    })
}

selectCoach(coach)
if (Array.isArray(previous)) {
    for (const button of form.querySelectorAll('[data-map]:not([hidden]) [data-seat]:enabled')) {
        const p = previous.find((data) => data?.seat_number === button.dataset.seat)
        if (p && selected.size < limit) {
            saved.set(seatLabel(p.seat_number), p)
            selected.add(p.seat_number)
        }
    }
    update()
}
if (selected.size && selected.size === previous.length) showStep(3)
else if (new URLSearchParams(location.search).has('page')) showStep(1)
else showStep(2)
coaches.forEach(
    (btn) =>
        (btn.onclick = () => {
            if (btn !== coach) selectCoach(btn)
        }),
)
form.addEventListener('click', (e) => {
    const seat = e.target.closest('[data-seat]')?.dataset.seat
    if (!seat) return
    if (selected.has(seat)) selected.delete(seat)
    else if (selected.size < limit) selected.add(seat)
    else {
        form.querySelector('.seat-count').textContent = 'Maksimal ' + limit + ' kursi'
        return
    }
    update()
})
form.querySelectorAll('[data-next-step]').forEach((btn) => (btn.onclick = () => showStep(step + 1)))
form.querySelector('[data-back]').onclick = (e) => {
    if (step === 1) location.href = e.currentTarget.dataset.url
    else showStep(step - 1)
}
form.onsubmit = (e) => {
    if (step !== 3) e.preventDefault()
    else form.querySelector('[data-step="3"] button.primary-btn').disabled = true
}
