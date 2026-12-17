<?php
/**
 * Timber 2 initialiseren (geïnstalleerd via composer, zie composer.json).
 *
 * Let op: Timber 2 heeft protected constructors voor Post/Menu/... —
 * gebruik altijd Timber::get_post(), Timber::get_posts(), Timber::get_menu().
 */
$composer_autoload = get_template_directory() . '/vendor/autoload.php';
if ( file_exists( $composer_autoload ) ) {
	require_once $composer_autoload;
}

if ( ! class_exists( 'Timber\Timber' ) ) {
	add_action( 'admin_notices', function() {
		echo '<div class="error"><p>Timber ontbreekt. Voer <code>composer install</code> uit in de themamap.</p></div>';
	});
	add_filter( 'template_include', function( $template ) {
		return get_stylesheet_directory() . '/static/no-timber.html';
	});
	return;
}

Timber\Timber::init();
Timber\Timber::$dirname = array( 'views' );

/**
 * Eigen Post-class voor paarden (zie functions/class-anro-paard.php):
 * in Twig is elk paard een AnroPaard met o.a. post.jaar, post.tags, post.pedigree.
 */
add_filter( 'timber/post/classmap', function( $classmap ) {
	$classmap['cpt_paard'] = AnroPaard::class;
	return $classmap;
});

/**
 * Globale context, beschikbaar in elke Twig-template.
 */
class themeSite extends Timber\Site {

	public function __construct() {
		add_filter( 'timber/context', array( $this, 'add_to_context' ) );
		parent::__construct();
	}

	public function add_to_context( $context ) {
		$context['nav']    = anro_nav_items();      // header + footer navigatie
		$context['legal']  = Timber::get_menu( 'legal' );

		$options = function_exists( 'get_fields' ) ? get_fields( 'option' ) : array();
		$context['options'] = $options ?: array(); // bv. {{ options.email }}

		$context['company'] = anro_company();       // adres, e-mail, btw (met fallbacks)
		$context['people']  = anro_people();        // contactpersonen
		$context['links']   = array(
			'paarden' => get_post_type_archive_link( 'cpt_paard' ),
			'contact' => anro_page_link( 'contact' ),
			'over'    => anro_page_link( 'over-ons' ),
		);
		return $context;
	}
}

new themeSite();
