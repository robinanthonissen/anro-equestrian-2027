// Paardenoverzicht: filterchips op geslacht/rol (data-tags op elke kaart).
const filterInit = () => {
  const bar = document.querySelector('.filter-bar')
  const cards = Array.from(document.querySelectorAll('.horses-grid .horse-card'))
  if (!bar || !cards.length) return

  const chips = Array.from(bar.querySelectorAll('.chip'))
  const empty = document.querySelector('.empty-state')

  const apply = (tag) => {
    let visible = 0
    cards.forEach((card) => {
      const tags = (card.dataset.tags || '').split(',')
      const show = tag === 'all' || tags.includes(tag)
      card.hidden = !show
      if (show) visible++
    })
    if (empty) empty.hidden = visible > 0
  }

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      chips.forEach((c) => {
        c.classList.toggle('is-active', c === chip)
        c.setAttribute('aria-pressed', c === chip ? 'true' : 'false')
      })
      apply(chip.dataset.filter || 'all')
    })
  })
}

export default filterInit
