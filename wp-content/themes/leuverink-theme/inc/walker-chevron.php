<?php
// Custom walker voor chevron bij menu-items met child-items
class Leuverink_Chevron_Walker extends Walker_Nav_Menu {
    function start_lvl( &$output, $depth = 0, $args = array() ) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu\">\n";
    }
    function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $output .= '<li class="' . implode(' ', $classes) . '">';
        $output .= '<a href="' . esc_attr($item->url) . '">' . $item->title;
        if ($has_children && $depth === 0) {
            $output .= ' <img class="chevron-icon" src="' . get_template_directory_uri() . '/assets/img/chevron_black.svg" alt="submenu">';
        }
        $output .= '</a>';
    }
    function end_el( &$output, $item, $depth = 0, $args = array() ) {
        $output .= "</li>\n";
    }
}
