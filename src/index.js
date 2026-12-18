import './index.css'

const navToggle = document.querySelector('[data-nav-toggle]')
const navPanel = document.querySelector('[data-nav-panel]')

if (navToggle && navPanel) {
  const toggleLabel = navToggle.querySelector('[data-nav-toggle-label]')
  const openLabel = navToggle.dataset.labelOpen || 'Open menu'
  const closeLabel = navToggle.dataset.labelClose || 'Close menu'
  const desktopQuery = window.matchMedia('(min-width: 1024px)')
  const submenuToggles = Array.from(navPanel.querySelectorAll('[data-mobile-nav-toggle]'))

  const setOpen = (open) => {
    navToggle.setAttribute('aria-expanded', String(open))
    navPanel.toggleAttribute('data-nav-open', open)
    document.documentElement.classList.toggle('overflow-hidden', open)

    if (toggleLabel) {
      toggleLabel.textContent = open ? closeLabel : openLabel
    }
  }

  const setSubmenuOpen = (toggle, open) => {
    const submenu = document.getElementById(toggle.getAttribute('aria-controls'))

    if (!submenu) return

    toggle.setAttribute('aria-expanded', String(open))
    submenu.toggleAttribute('data-mobile-nav-open', open)
  }

  navToggle.addEventListener('click', () => {
    setOpen(navToggle.getAttribute('aria-expanded') !== 'true')
  })

  submenuToggles.forEach((toggle) => {
    toggle.addEventListener('click', () => {
      const expanded = toggle.getAttribute('aria-expanded') === 'true'
      setSubmenuOpen(toggle, !expanded)
    })
  })

  desktopQuery.addEventListener('change', (event) => {
    if (event.matches && navToggle.getAttribute('aria-expanded') === 'true') {
      setOpen(false)
    }
  })

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return

    const target = event.target instanceof Element ? event.target : null

    if (target) {
      const activeDisclosure = target.closest('[data-mobile-nav-toggle]')

      if (activeDisclosure && activeDisclosure.getAttribute('aria-expanded') === 'true') {
        setSubmenuOpen(activeDisclosure, false)
        activeDisclosure.focus()
        event.preventDefault()
        return
      }

      const openSubmenu = target.closest('[data-mobile-nav-submenu]')

      if (openSubmenu) {
        const parentToggle = submenuToggles.find(
          (toggle) => toggle.getAttribute('aria-controls') === openSubmenu.id
        )

        if (parentToggle && parentToggle.getAttribute('aria-expanded') === 'true') {
          setSubmenuOpen(parentToggle, false)
          parentToggle.focus()
          event.preventDefault()
          return
        }
      }
    }

    if (navToggle.getAttribute('aria-expanded') === 'true') {
      setOpen(false)
      navToggle.focus()
      event.preventDefault()
    }
  })
}

document.querySelectorAll('[data-year]').forEach((node) => {
  node.textContent = new Date().getFullYear()
})
