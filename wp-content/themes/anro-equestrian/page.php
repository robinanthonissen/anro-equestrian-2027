<?php
/**
 * Pagina's. Een pagina met slug "over-ons" of "contact" gebruikt automatisch
 * views/page-over-ons.twig of views/page-contact.twig.
 */
$context         = Timber::context();
$timber_post     = Timber::get_post();
$context['post'] = $timber_post;
Timber::render( array( 'page-' . $timber_post->post_name . '.twig', 'page.twig' ), $context );
