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

const sectionNavList = document.querySelector('[data-section-nav-list]')
const mainNav = document.querySelector('[data-main-nav]')
const mainNavActive = document.querySelector('[data-main-nav] [data-main-nav-active]')

const alignSectionNav = () => {
  if (!sectionNavList) return

  sectionNavList.style.transform = ''

  if (!mainNav || !mainNavActive || window.innerWidth < 1024) return

  const listRect = sectionNavList.getBoundingClientRect()
  const activeRect = mainNavActive.getBoundingClientRect()
  const container = sectionNavList.closest('nav')
  const containerRect = container.getBoundingClientRect()
  const containerStyle = getComputedStyle(container)
  const paddingLeft = parseFloat(containerStyle.paddingLeft)
  const paddingRight = parseFloat(containerStyle.paddingRight)
  const minLeft = containerRect.left + paddingLeft
  const maxLeft = containerRect.right - paddingRight - listRect.width

  // Let the list scroll naturally if it cannot fit within the container.
  if (listRect.width > maxLeft - minLeft) return

  const activeCenter = activeRect.left + activeRect.width / 2
  let delta = activeCenter - (listRect.left + listRect.width / 2)

  delta = Math.max(delta, minLeft - listRect.left)
  delta = Math.min(delta, maxLeft - listRect.left)

  sectionNavList.style.transform = `translateX(${delta}px)`
}

alignSectionNav()
window.addEventListener('resize', alignSectionNav)
document.fonts?.ready.then(alignSectionNav)

