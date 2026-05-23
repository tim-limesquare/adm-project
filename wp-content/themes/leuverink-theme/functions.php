<?php
// Voeg chevron toe aan menu-items met sub-items
add_filter('nav_menu_item_title', function($title, $item, $args, $depth) {
    if (in_array('menu-item-has-children', $item->classes) && $depth === 0 && isset($args->theme_location) && $args->theme_location === 'primary') {
        $chevron = '<img class="chevron-icon" src="' . get_template_directory_uri() . '/assets/img/chevron_black.svg" alt="submenu">';
        $title .= ' ' . $chevron;
    }
    return $title;
}, 10, 4);

// Custom walker voor chevron submenu
require_once get_template_directory() . '/inc/walker-chevron.php';

// 1. Zorg dat je CSS en JS wordt ingeladen
function leuverink_resources() {
    wp_enqueue_style('leuverink-main', get_template_directory_uri() . '/assets/css/main.css');
    wp_enqueue_style('uikit-css', 'https://cdn.jsdelivr.net/npm/uikit@3.19.4/dist/css/uikit.min.css');
    wp_enqueue_script('leuverink-search-toggle', get_template_directory_uri() . '/assets/js/search-toggle.js', array(), null, true);
    wp_enqueue_script('leuverink-menu-toggle', get_template_directory_uri() . '/assets/js/menu-toggle.js', array(), null, true);
    wp_enqueue_script('uikit-js', 'https://cdn.jsdelivr.net/npm/uikit@3.19.4/dist/js/uikit.min.js', array(), null, true);
    wp_enqueue_script('uikit-icons', 'https://cdn.jsdelivr.net/npm/uikit@3.19.4/dist/js/uikit-icons.min.js', array('uikit-js'), null, true);
}
add_action('wp_enqueue_scripts', 'leuverink_resources');

// 2. Registreer het navigatiemenu
function leuverink_setup() {
    register_nav_menus(array(
        'primary' => __('Primary Menu'),
    ));
}
add_action('after_setup_theme', 'leuverink_setup');

// 3. Zorg dat pagina's worden meegenomen in de zoekresultaten
function leuverink_include_pages_in_search( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $query->set( 'post_type', array( 'post', 'page' ) );
    }
}
add_action( 'pre_get_posts', 'leuverink_include_pages_in_search' );

// 4. ACF Velden doorzoekbaar maken
function leuverink_search_join( $join ) {
    global $wpdb;
    if ( is_search() && !is_admin() ) {
        $join .= " LEFT JOIN {$wpdb->postmeta} ON {$wpdb->posts}.ID = {$wpdb->postmeta}.post_id ";
    }
    return $join;
}
add_filter('posts_join', 'leuverink_search_join');

function leuverink_search_where( $where ) {
    global $wpdb;
    if ( is_search() && !is_admin() ) {
        $where = preg_replace(
            "/\(\s*{$wpdb->posts}.post_title\s+LIKE\s*(\'[^\']+\')\s*\)/",
            "({$wpdb->posts}.post_title LIKE $1) OR ({$wpdb->postmeta}.meta_value LIKE $1)",
            $where
        );
    }
    return $where;
}
add_filter('posts_where', 'leuverink_search_where');

function leuverink_search_distinct( $where ) {
    if ( is_search() && !is_admin() ) {
        return "DISTINCT";
    }
    return $where;
}
add_filter('posts_distinct', 'leuverink_search_distinct');

// 5. HARDCODED content oplossing: Koppel zoekwoorden aan specifieke pagina ID's
function leuverink_hardcoded_search_mapping( $posts, $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $search_term = strtolower( $query->query_vars['s'] );

        // --- UITGEBREID WOORDENBOEK ---
        // Map keywords (of fragments) naar pagina-slugs of -IDs.
        // Use slugs where possible so we don't need to hardcode numeric IDs.
        $hardcoded_map = array(
            // Begeleiding page (use slug 'begeleiding')
            'activiteiten' => 'begeleiding',
            'activiteit'   => 'begeleiding',
            'planbord'     => 'begeleiding',
            'boodschappen' => 'begeleiding',
            'wandelen'     => 'begeleiding',
            'zwemmen'      => 'begeleiding',
            'voetballen'   => 'begeleiding',
            'basketballen' => 'begeleiding',
            'treinen'      => 'begeleiding',
            'treinen spotten' => 'begeleiding',
            'vrachtauto'   => 'begeleiding',
            'bowling'      => 'begeleiding',
            'film'         => 'begeleiding',

            // Klacht / klachten
            'klacht'       => 'zorgportaal',
            'klachten'     => 'zorgportaal',
            'klachtenportaal' => 'zorgportaal',

            // Over mij / persoonlijke info
            'over mij'     => 'over-mij',
            'persoonlijk'  => 'over-mij',

            // Algemeen
            'begeleiding'  => 'begeleiding',
            'hoe werk ik'  => 'begeleiding',
            'lees meer'    => 'begeleiding',
        );

        foreach ( $hardcoded_map as $keyword => $page_ref ) {
            if ( strpos( $search_term, $keyword ) !== false ) {
                $page_id = 0;
                if ( is_numeric( $page_ref ) ) {
                    $page_id = intval( $page_ref );
                } else {
                    // try by slug first
                    $page = get_page_by_path( $page_ref );
                    if ( $page ) {
                        $page_id = $page->ID;
                    } else {
                        // try by title as fallback
                        $page = get_page_by_title( ucwords( str_replace( '-', ' ', $page_ref ) ) );
                        if ( $page ) {
                            $page_id = $page->ID;
                        }
                    }
                }

                if ( $page_id ) {
                    $page_obj = get_post( $page_id );
                    $already = false;
                    foreach ( $posts as $p ) {
                        if ( isset( $p->ID ) && $p->ID == $page_id ) {
                            $already = true;
                            break;
                        }
                    }
                    if ( $page_obj && ! $already ) {
                        $posts[] = $page_obj;
                    }
                }
            }
        }
    }
    return $posts;
}
add_filter( 'the_posts', 'leuverink_hardcoded_search_mapping', 10, 2 );