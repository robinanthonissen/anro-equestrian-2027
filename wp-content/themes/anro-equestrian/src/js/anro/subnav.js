// Paard-detailpagina: sub-navigatie verschijnt zodra de hero uit beeld is,
// en markeert de sectie die op dat moment in beeld is.
const subnavInit = () => {
  const subnav = document.getElementById('subnav')
  const hero = document.getElementById('hero')
  if (!subnav || !hero || typeof IntersectionObserver === 'undefined') return

  new IntersectionObserver((entries) => {
    entries.forEach((entry) => subnav.classList.toggle('is-visible', !entry.isIntersecting))
  }, { threshold: 0 }).observe(hero)

  const links = Array.from(subnav.querySelectorAll('.subnav-links a[href^="#"]'))
  const sections = links
    .map((a) => document.querySelector(a.getAttribute('href')))
    .filter(Boolean)

  const spy = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return
      links.forEach((a) => a.classList.toggle('is-active', a.getAttribute('href') === '#' + entry.target.id))
    })
  }, { rootMargin: '-45% 0px -50% 0px' })
  sections.forEach((s) => spy.observe(s))
}

export default subnavInit
