<?php
/**
 * Anro Equestrian — sitebrede helpers.
 *
 * Bedrijfsgegevens en contactpersonen komen uit de ACF-optiespagina
 * "Website" (tab Company Info). Zolang die leeg is, vallen we terug op de
 * gegevens hieronder, zodat een verse installatie meteen correct toont.
 */

function anro_company() {
	$o = function_exists( 'get_fields' ) ? ( get_fields( 'option' ) ?: array() ) : array();

	$company = array(
		'name'     => get_bloginfo( 'name' ) ?: 'Anro Equestrian',
		'address'  => $o['address'] ?? '',
		'zip_code' => $o['zip_code'] ?? '',
		'city'     => $o['city'] ?? '',
		'email'    => $o['email'] ?? '',
		'vat'      => $o['vat'] ?? '',
		'footer_text' => $o['footer_tekst'] ?? '',
	);

	$fallback = array(
		'address'  => 'Leiweg 15',
		'zip_code' => '2990',
		'city'     => 'Loenhout',
		'email'    => 'info@anro-equestrian.be',
		'vat'      => 'BE0664.735.159',
		'footer_text' => 'Kleinschalige fokkerij en opfok van kwaliteitsvolle sportpaarden in Loenhout. Persoonlijke begeleiding van veulen tot jong paard.',
	);
	foreach ( $fallback as $key => $value ) {
		if ( empty( $company[ $key ] ) ) {
			$company[ $key ] = $value;
		}
	}

	$company['city_line'] = trim( $company['zip_code'] . ' ' . $company['city'] );
	$company['maps_url']  = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $company['address'] . ', ' . $company['city_line'] );
	return $company;
}

/**
 * Contactpersonen: [ ['first' => 'Annelien', 'name' => '...', 'phone' => '+32 ...', 'tel' => '+32...'], ... ]
 */
function anro_people() {
	$rows = function_exists( 'get_field' ) ? get_field( 'contactpersonen', 'option' ) : null;

	if ( empty( $rows ) ) {
		$rows = array(
			array( 'voornaam' => 'Annelien', 'naam' => 'Annelien Torfs', 'telefoon' => '+32 472 96 48 06' ),
			array( 'voornaam' => 'Robin', 'naam' => 'Robin Anthonissen', 'telefoon' => '+32 477 88 85 57' ),
		);
	}

	$people = array();
	foreach ( $rows as $row ) {
		$phone = trim( $row['telefoon'] ?? '' );
		$name  = trim( $row['naam'] ?? '' );
		$first = trim( $row['voornaam'] ?? '' ) ?: strtok( $name, ' ' );
		$people[] = array(
			'first' => $first,
			'name'  => $name ?: $first,
			'phone' => $phone,
			'tel'   => preg_replace( '/[^0-9+]/', '', $phone ),
		);
	}
	return $people;
}

/**
 * Link naar een pagina op basis van slug, met een redelijke fallback.
 */
function anro_page_link( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Uitgelichte paarden voor de homepage: eerst de paarden met "Uitgelicht",
 * aangevuld met de eerste paarden volgens de volgorde, tot $limit.
 */
function anro_featured_horses( $limit = 3 ) {
	$base = array(
		'post_type'      => 'cpt_paard',
		'posts_per_page' => $limit,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	);

	$featured = Timber::get_posts( array_merge( $base, array(
		'meta_query' => array( array( 'key' => 'uitgelicht', 'value' => '1' ) ),
	) ) )->to_array();

	if ( count( $featured ) < $limit ) {
		$exclude = array_map( function( $p ) { return $p->ID; }, $featured );
		$extra   = Timber::get_posts( array_merge( $base, array(
			'posts_per_page' => $limit - count( $featured ),
			'post__not_in'   => $exclude,
		) ) )->to_array();
		$featured = array_merge( $featured, $extra );
	}
	return $featured;
}

/**
 * Meta description voor paarden: Yoast gebruikt de eigen omschrijving als die
 * ingevuld is; anders vullen we die aan met het samenvattingsveld.
 */
add_filter( 'wpseo_metadesc', function( $desc ) {
	if ( $desc || ! is_singular( 'cpt_paard' ) || ! function_exists( 'get_field' ) ) {
		return $desc;
	}
	return (string) get_field( 'samenvatting' );
});

/**
 * Navigatie-items voor header en footer: uit het WP-menu "Main"
 * (Weergave > Menu's), of — zolang er geen menu toegewezen is — een
 * standaardlijst. Elk item: ['title', 'link', 'active'].
 *
 * Een menu-item dat naar de contactpagina linkt, verschijnt niet als losse
 * link in de header (daar staat al de knop "Contacteer ons"), wel in de footer.
 */
function anro_nav_items() {
	static $items = null;
	if ( $items !== null ) {
		return $items;
	}

	$archive     = trailingslashit( (string) get_post_type_archive_link( 'cpt_paard' ) );
	$contact     = trailingslashit( anro_page_link( 'contact' ) );

	$menu  = Timber::get_menu( 'main' );
	$items = array();

	if ( $menu && $menu->items ) {
		foreach ( $menu->items as $item ) {
			$link   = trailingslashit( $item->link() );
			$active = $item->current || $item->current_item_parent || $item->current_item_ancestor;
			$items[] = array( 'title' => $item->title(), 'link' => $item->link(), 'raw' => $link, 'active' => $active );
		}
	} else {
		$items = array(
			array( 'title' => 'Home', 'link' => home_url( '/' ), 'raw' => trailingslashit( home_url( '/' ) ), 'active' => is_front_page() ),
			array( 'title' => 'Paarden', 'link' => $archive, 'raw' => $archive, 'active' => false ),
			array( 'title' => 'Over ons', 'link' => anro_page_link( 'over-ons' ), 'raw' => trailingslashit( anro_page_link( 'over-ons' ) ), 'active' => is_page( 'over-ons' ) ),
			array( 'title' => 'Contact', 'link' => $contact, 'raw' => $contact, 'active' => is_page( 'contact' ) ),
		);
	}

	foreach ( $items as &$item ) {
		// Paarden-item actief op het overzicht én op elke paardenpagina
		if ( $item['raw'] === $archive && ( is_post_type_archive( 'cpt_paard' ) || is_singular( 'cpt_paard' ) ) ) {
			$item['active'] = true;
		}
		$item['is_contact'] = ( $item['raw'] === $contact );
	}
	unset( $item );

	return $items;
}

/**
 * Contactformulier: de shortcode uit de opties ("Website" > Company Info),
 * anders het eerste Contact Form 7-formulier dat bestaat.
 */
function anro_contact_form() {
	$shortcode = function_exists( 'get_field' ) ? trim( (string) get_field( 'contact_formulier', 'option' ) ) : '';

	if ( $shortcode === '' && post_type_exists( 'wpcf7_contact_form' ) ) {
		$forms = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'numberposts' => 1, 'orderby' => 'ID', 'order' => 'ASC' ) );
		if ( $forms ) {
			$shortcode = sprintf( '[contact-form-7 id="%d" title="%s"]', $forms[0]->ID, esc_attr( $forms[0]->post_title ) );
		}
	}
	return $shortcode ? do_shortcode( $shortcode ) : '';
}

// Contact Form 7: geen automatische <p>/<br>, zodat de opmaak van het formulier
// (form-row / form-group) gerespecteerd wordt. Zie README voor de formuliercode.
add_filter( 'wpcf7_autop_or_not', '__return_false' );
