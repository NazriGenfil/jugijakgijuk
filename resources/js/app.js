const menuButton = document.querySelector('[data-menu]')
if (menuButton) {
    const menu = document.getElementById(menuButton.dataset.menu)
    const setOpen = (open) => {
        menu.classList.toggle('open', open)
        menuButton.setAttribute('aria-expanded', open)
    }
    document.addEventListener('click', (event) => {
        if (menuButton.contains(event.target)) setOpen(!menu.classList.contains('open'))
        else if (!menu.contains(event.target)) setOpen(false)
    })
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.classList.contains('open')) {
            setOpen(false)
            menuButton.focus()
        }
    })
}

document.addEventListener('click', (event) => {
    const target = event.target.closest('[data-open], [data-close], [data-password]')
    if (target?.dataset.open) document.getElementById(target.dataset.open).showModal()
    if (target?.hasAttribute('data-close')) target.closest('dialog').close()
    if (target?.hasAttribute('data-password')) {
        const input = target.previousElementSibling
        input.type = input.type === 'password' ? 'text' : 'password'
        target.textContent = input.type === 'password' ? 'Lihat' : 'Sembunyikan'
    }
    if (event.target instanceof HTMLDialogElement) {
        const box = event.target.getBoundingClientRect()
        if (
            event.clientX < box.left ||
            event.clientX > box.right ||
            event.clientY < box.top ||
            event.clientY > box.bottom
        )
            event.target.close()
    }
})

const login = document.getElementById('login-form')
if (login) {
    const buttons = document.querySelectorAll('[data-role]')
    function selectRole(role) {
        for (const button of buttons)
            button.classList.toggle('active', button.dataset.role === role)
        login.hidden = role === 'guest'
        document.getElementById('guest-access').hidden = !login.hidden
        login.elements.role.value = role
    }
    buttons.forEach((btn) => btn.addEventListener('click', () => selectRole(btn.dataset.role)))
    selectRole(login.elements.role.value)
}
const toast = document.querySelector('.toast')
if (toast) {
    toast.addEventListener('click', () => toast.remove())
    setTimeout(() => toast.remove(), toast.classList.contains('error') ? 6500 : 2800)
}
const search = document.getElementById('journey-search')
if (search) {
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
}
if (document.querySelector('.promo-carousel')) import('./carousel')
if (document.querySelector('#booking-form')) import('./booking')
if (document.querySelector('.transaction-list')) import('./countdown')
if (document.querySelector('#master-form')) import('./staff')
if (document.querySelector('#scan')) import('./scanner')
