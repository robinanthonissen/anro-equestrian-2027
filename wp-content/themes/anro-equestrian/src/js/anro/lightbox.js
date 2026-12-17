// Galerij-lightbox met toetsenbord, vorige/volgende en swipe.
const lightboxInit = () => {
  const items = Array.from(document.querySelectorAll('.gallery-item'))
  const lightbox = document.getElementById('lightbox')
  const content = document.getElementById('lightboxContent')
  const captionEl = document.getElementById('lightboxCaption')
  if (!items.length || !lightbox || !content) return

  const single = items.length < 2
  lightbox.classList.toggle('is-single', single)
  ;['lightboxPrev', 'lightboxNext'].forEach((id) => {
    const btn = document.getElementById(id)
    if (btn) btn.hidden = single
  })

  let current = 0
  let lastFocus = null

  const render = (index) => {
    current = (index + items.length) % items.length
    const item = items[current]
    const type = item.dataset.type
    const caption = item.dataset.caption || ''
    content.innerHTML = ''
    if (type === 'video' && item.dataset.src) {
      const video = document.createElement('video')
      video.src = item.dataset.src
      video.controls = true
      video.autoplay = true
      video.playsInline = true
      content.appendChild(video)
    } else {
      const img = document.createElement('img')
      img.src = item.dataset.full || item.querySelector('img').src
      img.alt = caption
      content.appendChild(img)
    }
    if (captionEl) captionEl.textContent = caption
  }

  const open = (index) => {
    lastFocus = document.activeElement
    render(index)
    lightbox.classList.add('is-open')
    lightbox.setAttribute('aria-hidden', 'false')
    document.documentElement.classList.add('nav-is-open')
    const close = document.getElementById('lightboxClose')
    if (close) close.focus()
  }
  const close = () => {
    lightbox.classList.remove('is-open')
    lightbox.setAttribute('aria-hidden', 'true')
    document.documentElement.classList.remove('nav-is-open')
    content.innerHTML = ''
    if (lastFocus) lastFocus.focus()
  }

  items.forEach((item, index) => item.addEventListener('click', () => open(index)))

  const byId = (id) => document.getElementById(id)
  byId('lightboxClose')?.addEventListener('click', close)
  byId('lightboxPrev')?.addEventListener('click', () => render(current - 1))
  byId('lightboxNext')?.addEventListener('click', () => render(current + 1))

  lightbox.addEventListener('click', (e) => { if (e.target === lightbox) close() })
  document.addEventListener('keydown', (e) => {
    if (!lightbox.classList.contains('is-open')) return
    if (e.key === 'Escape') close()
    if (e.key === 'ArrowLeft' && !single) render(current - 1)
    if (e.key === 'ArrowRight' && !single) render(current + 1)
  })

  // Swipe op touchscreens
  let startX = null
  lightbox.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX }, { passive: true })
  lightbox.addEventListener('touchend', (e) => {
    if (startX === null || single) return
    const dx = e.changedTouches[0].clientX - startX
    if (Math.abs(dx) > 50) render(current + (dx < 0 ? 1 : -1))
    startX = null
  })
}

export default lightboxInit
