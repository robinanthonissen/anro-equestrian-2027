<?php
/**
 * Gutenberg
 *
 * - Pagina's worden opgebouwd met de ACF-blokken hieronder (views/blocks/block-<naam>.twig,
 *   velden in acf-json/). Enkel deze blokken (+ herbruikbare blokken) zijn toegelaten.
 * - Paarden (cpt_paard) gebruiken de classic editor met vaste ACF-velden.
 */

function wp_dequeue_gutenberg_styles() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'wp_dequeue_gutenberg_styles', 100 );

// Eigen blokcategorie bovenaan de blokkenlijst
function rawd_block_category( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'rawd-blocks',
				'title' => __( 'Anro Equestrian', 'rawd' ),
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'rawd_block_category', 10, 1 );

// Paarden: altijd de classic editor (vaste structuur met ACF-velden, zie functions/cpt.php)
add_filter( 'use_block_editor_for_post_type', 'anro_classic_editor_for_paarden', 10, 2 );
function anro_classic_editor_for_paarden( $use_block_editor, $post_type ) {
	if ( $post_type === 'cpt_paard' ) {
		return false;
	}
	return $use_block_editor;
}

/**
 * De blokken. 'name' = views/blocks/block-<name>.twig + ACF-veldgroep met
 * locatie "Blok is gelijk aan acf/<name>".
 */
function anro_blocks() {
	return array(
		array( 'name' => 'hero',       'title' => 'Hero',                 'icon' => 'cover-image',    'keywords' => array( 'hero', 'header', 'foto' ),          'description' => 'Grote foto met glazen paneel, titel en knoppen. Bovenaan de homepage.' ),
		array( 'name' => 'intro',      'title' => 'Intro met cijfers',    'icon' => 'editor-alignleft', 'keywords' => array( 'intro', 'cijfers', 'stats' ),     'description' => 'Tekst met kerncijfers en een optionele kaart ernaast.' ),
		array( 'name' => 'paarden',    'title' => 'Uitgelichte paarden',  'icon' => 'pets',           'keywords' => array( 'paarden', 'uitgelicht', 'horses' ), 'description' => 'Paardkaarten: uitgelichte paarden eerst.' ),
		array( 'name' => 'image-text', 'title' => 'Afbeelding + tekst',   'icon' => 'align-pull-left', 'keywords' => array( 'afbeelding', 'tekst', 'image' ),  'description' => 'Foto naast tekst, links of rechts.' ),
		array( 'name' => 'cards',      'title' => 'Kaarten',              'icon' => 'grid-view',      'keywords' => array( 'kaarten', 'waarden', 'cards' ),     'description' => 'Rij genummerde kaarten, bv. "Waar we voor staan".' ),
		array( 'name' => 'team',       'title' => 'Team',                 'icon' => 'groups',         'keywords' => array( 'team', 'personen', 'contact' ),     'description' => 'Kaart per contactpersoon (uit de website-opties).' ),
		array( 'name' => 'cta',        'title' => 'Call to action',       'icon' => 'megaphone',      'keywords' => array( 'cta', 'actie', 'banner' ),          'description' => 'Gecentreerde banner met titel en knoppen.' ),
		array( 'name' => 'contact',    'title' => 'Contact',              'icon' => 'email',          'keywords' => array( 'contact', 'formulier', 'form' ),    'description' => 'Contactformulier met de bedrijfsgegevens ernaast.' ),
		array( 'name' => 'editor',     'title' => 'Tekst',                'icon' => 'text',           'keywords' => array( 'tekst', 'content', 'editor' ),      'description' => 'Vrije tekst, bv. voor privacyverklaring of voorwaarden.' ),
	);
}

add_action( 'acf/init', 'anro_register_blocks' );
function anro_register_blocks() {
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}
	foreach ( anro_blocks() as $block ) {
		acf_register_block_type( array(
			'name'            => $block['name'],
			'title'           => $block['title'],
			'description'     => $block['description'],
			'render_callback' => 'block_render_callback',
			'category'        => 'rawd-blocks',
			'icon'            => $block['icon'],
			'mode'            => 'preview',
			'keywords'        => $block['keywords'],
			'supports'        => array(
				'align'  => false,
				'anchor' => true,
				'mode'   => true,
			),
		) );
	}
}

function block_render_callback( $block, $content = '', $is_preview = false, $post_id = 0 ) {
	$context               = Timber::context();
	$context['post']       = Timber::get_post( $post_id ?: false );
	$context['block']      = $block;
	$context['fields']     = get_fields() ?: array();
	$context['is_preview'] = $is_preview;
	$slug                  = str_replace( 'acf/', '', $block['name'] );
	$context['block_id']   = ! empty( $block['anchor'] ) ? $block['anchor'] : 'block-' . $slug . '-' . ( $block['id'] ?? '' );

	Timber::render( "blocks/block-{$slug}.twig", $context );
}

add_filter( 'allowed_block_types_all', 'allowed_blocks_function', 10, 2 );
function allowed_blocks_function( $allowed_block_types, $editor_context ) {
	$allowed = array( 'core/block' ); // herbruikbare (gesynchroniseerde) blokken
	foreach ( acf_get_block_types() as $block ) {
		$allowed[] = $block['name'];
	}
	return $allowed;
}

/**
 * Nieuwe pagina's starten met een tekstblok met H1, zodat er nooit een
 * pagina zonder titel online komt.
 */
add_filter( 'register_post_type_args', function( $args, $post_type ) {
	if ( $post_type === 'page' ) {
		$args['template'] = array(
			array( 'acf/editor', array( 'data' => array( 'h1' => 1 ) ) ),
		);
	}
	return $args;
}, 10, 2 );
