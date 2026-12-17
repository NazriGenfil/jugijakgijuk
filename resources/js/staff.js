const form = document.querySelector('#master-form')
const dialog = form.closest('dialog')
const storeUrl = form.action
const selector = form.querySelector('#stop-selector')
const list = form.querySelector('#stops')
let stops = []
let times = {}

function refreshStops() {
    if (!selector) return
    const ends = [form.elements.origin_station_id.value, form.elements.destination_station_id.value]
    stops = stops.filter((id) => !ends.includes(id))
    selector.value = ''
    for (const option of selector.options) {
        option.hidden = ends.includes(option.value) || stops.includes(option.value)
    }
    list.replaceChildren()
    stops.forEach((id) => {
        const option = [...selector.options].find((item) => item.value === id)
        if (!option) return
        const input = document.createElement('input')
        input.type = 'hidden'
        input.name = 'stops[]'
        input.value = id
        const row = document.getElementById('stop-fields').content.cloneNode(true)
        const remove = row.querySelector('button')
        times[id] ??= {}
        for (const clock of row.querySelectorAll('[data-clock]')) {
            const key = clock.dataset.clock
            clock.name = 'stop_times[' + id + '][' + key + ']'
            clock.value = times[id][key] || ''
            clock.onchange = () => {
                times[id][key] = clock.value
            }
        }
        remove.textContent = option.text + ' ×'
        remove.onclick = () => {
            stops = stops.filter((value) => value !== id)
            refreshStops()
        }
        list.append(input, row)
    })
}

if (selector) {
    form.elements.origin_station_id.onchange = refreshStops
    form.elements.destination_station_id.onchange = refreshStops
    selector.onchange = () => {
        if (selector.value) stops.push(selector.value)
        refreshStops()
    }
}

function edit(button, previous = null) {
    form.reset()
    const values = previous || JSON.parse(button?.dataset.edit || '{}')
    form.action = button?.dataset.url || storeUrl
    form.elements._method.value = button ? 'PATCH' : 'POST'
    form.elements.record.value = button?.dataset.id || 'new'
    form.querySelector('#code').value = button?.dataset.code || form.dataset.next
    dialog.querySelector('h3').textContent = (button ? 'Edit ' : 'Tambah ') + form.dataset.title
    for (const field of form.elements) {
        if (field.type === 'checkbox')
            field.checked = (values.facilities || []).includes(field.value)
        else if (
            field.name &&
            !field.name.startsWith('_') &&
            field.name !== 'record' &&
            values[field.name] != null
        ) {
            field.value = values[field.name]
        }
    }
    times = values.stop_times || {}
    stops = Array.isArray(values.stops) ? values.stops.map(String) : []
    refreshStops()
    if (!previous) form.querySelector('.form-error')?.remove()
    dialog.showModal()
}

document.querySelector('[data-add]').onclick = () => edit()
const buttons = [...document.querySelectorAll('[data-edit]')]
buttons.forEach((btn) => (btn.onclick = () => edit(btn)))
document.querySelectorAll('[data-delete]').forEach(
    (btn) =>
        (btn.onclick = () => {
            const modal = document.getElementById('delete')
            modal.querySelector('form').action = btn.dataset.delete
            modal.querySelector('#delete-code').textContent = btn.dataset.code
            modal.showModal()
        }),
)

const old = JSON.parse(form.dataset.old)
if (old.record)
    edit(
        buttons.find((btn) => btn.dataset.id === old.record),
        old,
    )
