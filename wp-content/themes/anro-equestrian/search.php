<?php
/**
 * Zoekresultaten.
 */
$templates        = array( 'search.twig', 'archive.twig', 'index.twig' );
$context          = Timber::context();
$context['title'] = 'Zoekresultaten voor ' . get_search_query();
$context['posts'] = Timber::get_posts();
Timber::render( $templates, $context );
