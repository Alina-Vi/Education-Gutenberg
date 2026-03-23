<?php
// Enable support to full width block
add_theme_support( 'align-wide' );
add_theme_support( 'custom-spacing' );
add_theme_support( 'appearance-tools' );

/**
 * Replace default gutenberg color palette with theme colors
 */
if ( ! function_exists( 'thm_replace_default_gutenberg_colors' ) ) {
    add_action( 'after_setup_theme', 'thm_replace_default_gutenberg_colors', 10 );

    function thm_replace_default_gutenberg_colors() {
//	    add_theme_support( 'disable-custom-gradients' );
        add_theme_support( 'editor-gradient-presets', [] );

        // Custom theme colors
        add_theme_support( 'editor-color-palette', thm_set_editor_custom_palette_colors_array() );
    }
}

/**
 * Add custom Editor Category
 */

add_filter( 'block_categories_all', function( $categories, $editor_context ) {
	$thm = [
		'slug'  => 'thm-blocks',
		'title' => __( 'THM Blocks', THM_TEXT_DOMAIN ),
		'icon'  => null,
	];

	$categories = array_values( array_filter( $categories, static function( $cat ) {
		return ! isset( $cat['slug'] ) || $cat['slug'] !== 'thm-blocks';
	} ) );

	array_unshift( $categories, $thm );

	return $categories;
}, 10, 2 );

/**
 * Block settings
*/

if ( ! file_exists( 'thm_return_block_settings' ) ) {
	function thm_return_block_settings() {
		return [
			'main-hero'         => array(
				'css' => array(
					'path'   => '/dist/css/blocks/main-hero.css',
					'deps'   => array(),
					'inline' => true // !!! Should be false if section is not First Screen
				),
				'js' => array(
					'path'     => '/dist/js/blocks/main-hero.min.js',
					'deps'     => array(),
					'strategy' => array(
						'in_footer'  => true,
						'strategy'   => 'defer'
					)
				)
			),
			'fancy-box-gallery' => array(
				'css' => array(
					'path'   => '/dist/css/blocks/fancy-box-gallery.css',
					'deps'   => array(),
					'inline' => false
				),
				'js' => array(
					'path'     => '/dist/js/blocks/fancy-box-gallery.min.js',
					'deps'     => array('thm-fancybox', 'thm-aos'),
					'strategy' => array(
						'in_footer'  => true,
						'strategy'   => 'defer'
					)
				)
			),
            'main-specialize' => [
                'css' => [
                    'path'   => '/dist/css/blocks/main-specialize.css',
                    'deps'   => [],
                    'inline' => false
                ],
            ],
            'main-work' => [
                'css' => [
                    'path'   => '/dist/css/blocks/main-work.css',
                    'deps'   => [],
                    'inline' => false
                ],
            ],
            'main-cta' => [
                'css' => [
                    'path'   => '/dist/css/blocks/main-cta.css',
                    'deps'   => [],
                    'inline' => false
                ],
            ],
            'main-cards' => [
                'css' => [
                    'path'   => '/dist/css/blocks/main-cards.css',
                    'deps'   => [],
                    'inline' => false
                ],
            ],
            'main-plans' => [
                'css' => [
                    'path'   => '/dist/css/blocks/main-plans.css',
                    'deps'   => [],
                    'inline' => false
                ],
            ],
		];
	}
}

/**
 * ACF Gutenberg blocks
*/
if ( ! function_exists( 'thm_register_acf_blocks' ) ) {
    add_action( 'init', 'thm_register_acf_blocks' );

    function thm_register_acf_blocks() {
        $blocks = thm_return_block_settings();

        foreach ( $blocks as $block_name => $block_settings ) {
            register_block_type( get_stylesheet_directory() . '/parts/blocks/' . $block_name );
        }
    }
}