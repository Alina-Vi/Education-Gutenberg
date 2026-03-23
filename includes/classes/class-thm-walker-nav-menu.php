<?php

if ( ! class_exists('THM_Walker_Nav_Menu') ) {
    class THM_Walker_Nav_Menu extends Walker_Nav_Menu {
        private $curItem;

        public function start_lvl( &$output, $depth = 0, $args = array() ) {
            $output .= '<ul class="sub-menu">';
        }

        public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
            $this->curItem = $item;

            $hide_on_plans = false;

            if ( function_exists('get_field') ) {
                $hide_on_plans = (bool) get_field('thm_hide_on_plans', 'menu_item_' . $item->ID);
            }

            $is_plans_context = is_page('plane-tablet');

            if ( $is_plans_context && $hide_on_plans ) {
                return;
            }

            $indent = ( $depth > 0 ? str_repeat("\t", $depth) : '' );

            $depth_classes = array(
                ( $depth == 0 ? 'main-menu-item' : 'sub-menu-item' ),
                ( $depth >= 2 ? 'sub-sub-menu-item' : '' ),
                ( $depth % 2 ? 'menu-item-odd' : 'menu-item-even' ),
                'menu-item-depth-' . $depth
            );
            $depth_class_names = esc_attr( implode( ' ', $depth_classes ) );

            $classes = empty( $item->classes ) ? array() : (array) $item->classes;
            $class_names = esc_attr( implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item ) ) );

            $output .= $indent . '<li id="menu-item-' . $item->ID . '" class="' . $depth_class_names . ' ' . $class_names . '">';

            $attributes  = ! empty( $item->attr_title ) ? ' title="' . esc_attr( $item->attr_title ) . '"' : '';
            $attributes .= ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
            $attributes .= ! empty( $item->xfn ) ? ' rel="' . esc_attr( $item->xfn ) . '"' : '';
            $attributes .= ! empty( $item->url ) ? ' href="' . esc_attr( $item->url ) . '"' : '';
            $attributes .= ' class="menu-link ' . ( $depth > 0 ? 'sub-menu-link' : 'main-menu-link' ) . '"';

            $title = apply_filters( 'the_title', $item->title, $item->ID );

            if ( in_array( 'menu-item-has-children', $item->classes, true ) ) {
                $title .= '<span class="menu-chevron"><svg class="icon" width="18" height="18"><use xlink:href="#icon-chevron"></use></svg></span>';
            }

            $item_output = sprintf(
                '%1$s<a%2$s>%3$s%4$s%5$s</a>%6$s',
                $args->before,
                $attributes,
                $args->link_before,
                $title,
                $args->link_after,
                $args->after
            );

            $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
        }
    }
}