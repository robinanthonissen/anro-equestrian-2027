<?php
/**
 * Custom post types
 *
 * cpt_paard — De paarden van Anro Equestrian.
 *   Overzicht:  /paarden/
 *   Detail:     /paarden/<slug>/
 *
 * Bewerkt in de classic editor (zie functions/gutenberg.php) met een vaste
 * structuur van ACF-velden (acf-json/group_anro_paard.json). Er is bewust
 * geen 'editor'-support: alle inhoud zit in de ACF-velden, zodat elke
 * paardenpagina dezelfde opbouw volgt.
 */

add_action('init', 'register_cpt', 0);
function register_cpt() {
    $labels = array(
        'name'               => _x( 'Paarden', 'post type general name', 'anro' ),
        'singular_name'      => _x( 'Paard', 'post type singular name', 'anro' ),
        'menu_name'          => __( 'Paarden', 'anro' ),
        'name_admin_bar'     => __( 'Paard', 'anro' ),
        'add_new'            => __( 'Nieuw paard', 'anro' ),
        'add_new_item'       => __( 'Nieuw paard toevoegen', 'anro' ),
        'new_item'           => __( 'Nieuw paard', 'anro' ),
        'edit_item'          => __( 'Paard bewerken', 'anro' ),
        'view_item'          => __( 'Paard bekijken', 'anro' ),
        'view_items'         => __( 'Paarden bekijken', 'anro' ),
        'update_item'        => __( 'Paard bijwerken', 'anro' ),
        'all_items'          => __( 'Alle paarden', 'anro' ),
        'search_items'       => __( 'Paarden zoeken', 'anro' ),
        'not_found'          => __( 'Geen paarden gevonden', 'anro' ),
        'not_found_in_trash' => __( 'Geen paarden in de prullenbak', 'anro' ),
        'featured_image'        => __( 'Kaartfoto', 'anro' ),
        'set_featured_image'    => __( 'Kaartfoto instellen', 'anro' ),
        'remove_featured_image' => __( 'Kaartfoto verwijderen', 'anro' ),
        'use_featured_image'    => __( 'Gebruik als kaartfoto', 'anro' ),
        'archives'           => __( 'Paarden', 'anro' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-pets',
        'menu_position'      => 5,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'paarden', 'with_front' => false ),
        'capability_type'    => 'post',
        'has_archive'        => 'paarden',
        'hierarchical'       => false,
        // page-attributes = veld "Volgorde" om de volgorde op de site te bepalen
        'supports'           => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
        'show_in_rest'       => true, // REST API blijft beschikbaar; de editor is classic via gutenberg.php
    );
    register_post_type( 'cpt_paard', $args );
}

/**
 * Paarden altijd sorteren op "Volgorde" (menu_order), daarna op titel —
 * zowel op het overzicht als in de admin-lijst.
 */
add_action( 'pre_get_posts', 'anro_paard_order' );
function anro_paard_order( $query ) {
    if ( ! $query->is_main_query() ) {
        return;
    }
    if ( $query->get( 'post_type' ) === 'cpt_paard' || $query->is_post_type_archive( 'cpt_paard' ) ) {
        if ( ! $query->get( 'orderby' ) ) {
            $query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
        }
        if ( ! is_admin() ) {
            $query->set( 'posts_per_page', -1 );
        }
    }
}

/**
 * Extra kolommen in de admin-lijst van paarden.
 */
add_filter( 'manage_cpt_paard_posts_columns', 'anro_paard_admin_columns' );
function anro_paard_admin_columns( $columns ) {
    $new = array();
    foreach ( $columns as $key => $label ) {
        if ( $key === 'date' ) {
            continue;
        }
        $new[ $key ] = $label;
        if ( $key === 'title' ) {
            $new['anro_jaar']      = __( 'Jaar', 'anro' );
            $new['anro_stamboek']  = __( 'Stamboek', 'anro' );
            $new['anro_rol']       = __( 'Rol', 'anro' );
            $new['anro_uitgelicht'] = __( 'Uitgelicht', 'anro' );
        }
    }
    return $new;
}

add_action( 'manage_cpt_paard_posts_custom_column', 'anro_paard_admin_column_content', 10, 2 );
function anro_paard_admin_column_content( $column, $post_id ) {
    if ( ! function_exists( 'get_field' ) ) {
        return;
    }
    switch ( $column ) {
        case 'anro_jaar':
            echo esc_html( get_field( 'geboortejaar', $post_id ) );
            break;
        case 'anro_stamboek':
            echo esc_html( get_field( 'stamboek', $post_id ) );
            break;
        case 'anro_rol':
            $rol = get_field( 'rol', $post_id ); // return_format = array (value + label)
            echo esc_html( is_array( $rol ) ? ( $rol['label'] ?? '' ) : (string) $rol );
            break;
        case 'anro_uitgelicht':
            echo get_field( 'uitgelicht', $post_id ) ? '★' : '';
            break;
    }
}
