<?php
/**
 * Archieven — het paardenoverzicht (/paarden/) gebruikt views/archive-cpt_paard.twig.
 */
$templates        = array( 'archive.twig', 'index.twig' );
$context          = Timber::context();
$context['title'] = get_the_archive_title();

if ( is_post_type_archive() ) {
	$context['title'] = post_type_archive_title( '', false );
	array_unshift( $templates, 'archive-' . get_post_type() . '.twig' );
}
if ( is_post_type_archive( 'cpt_paard' ) ) {
	array_unshift( $templates, 'archive-cpt_paard.twig' );
}

$context['posts'] = Timber::get_posts();

// Filterchips: alle geslachten + rollen die effectief voorkomen.
if ( is_post_type_archive( 'cpt_paard' ) ) {
	$filters = array();
	foreach ( $context['posts'] as $horse ) {
		foreach ( $horse->badges() as $badge ) {
			$filters[ $badge['value'] ] = $badge['label'];
		}
	}
	$context['filters'] = $filters;
}

Timber::render( $templates, $context );
