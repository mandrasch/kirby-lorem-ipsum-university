import './index.css'

const navToggle = document.querySelector('[data-nav-toggle]')
const navPanel = document.querySelector('[data-nav-panel]')

if (navToggle && navPanel) {
  const setOpen = (open) => {
    navToggle.setAttribute('aria-expanded', String(open))
    navPanel.classList.toggle('hidden', !open)
    document.documentElement.classList.toggle('overflow-hidden', open)
  }

  navToggle.addEventListener('click', () => {
    setOpen(navToggle.getAttribute('aria-expanded') !== 'true')
  })

  navPanel.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false))
  })

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setOpen(false)
  })
}

document.querySelectorAll('[data-year]').forEach((node) => {
  node.textContent = new Date().getFullYear()
})
