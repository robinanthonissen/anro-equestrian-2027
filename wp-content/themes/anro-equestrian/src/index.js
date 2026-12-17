import './css/app.scss'

/* -----------------------------------------
  IMPORT JS
----------------------------------------- */

// Utility
import browserClasses from './js/utils/bowser'

// Anro Equestrian
import navInit from './js/anro/nav'
import subnavInit from './js/anro/subnav'
import lightboxInit from './js/anro/lightbox'
import filterInit from './js/anro/filter'

/* -----------------------------------------
  INIT — elk onderdeel controleert zelf of zijn elementen op de pagina staan
----------------------------------------- */

const initScripts = {
	init: function () {
		browserClasses()

		navInit()
		subnavInit()
		lightboxInit()
		filterInit()
	}
}
initScripts.init()
