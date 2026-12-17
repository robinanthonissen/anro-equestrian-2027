<?php
/**
 * Fallback-template (Timber 2).
 */
$context          = Timber::context();
$context['posts'] = Timber::get_posts();
$templates        = array( 'index.twig' );
if ( is_home() ) {
	array_unshift( $templates, 'home.twig' );
}
Timber::render( $templates, $context );
