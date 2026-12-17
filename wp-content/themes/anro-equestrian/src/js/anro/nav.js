// Mobiel uitschuifmenu (header). Sluit bij klik op een link, Escape of bij
// het verbreden van het scherm naar desktop.
const navInit = () => {
  const toggle = document.querySelector('.js-nav-toggle')
  const links = document.getElementById('navLinks')
  if (!toggle || !links) return

  const setOpen = (open) => {
    links.classList.toggle('is-open', open)
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false')
    toggle.setAttribute('aria-label', open ? 'Menu sluiten' : 'Menu openen')
    document.documentElement.classList.toggle('nav-is-open', open)
  }

  toggle.addEventListener('click', () => setOpen(!links.classList.contains('is-open')))
  links.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)))
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && links.classList.contains('is-open')) {
      setOpen(false)
      toggle.focus()
    }
  })

  const desktop = window.matchMedia('(min-width: 1024px)')
  const onChange = () => { if (desktop.matches) setOpen(false) }
  desktop.addEventListener ? desktop.addEventListener('change', onChange) : desktop.addListener(onChange)
}

export default navInit
