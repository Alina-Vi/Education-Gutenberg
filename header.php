<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="format-detection" content="telephone=no,email=no,url=no">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header id="header" class="header">
    <div class="container">
        <div class="header__inner">
            <div class="header__logo">
                <?php thm_display_logo(); ?>
            </div>

            <div class="header__navigation">
                <?php if ( has_nav_menu( 'primary_menu' ) ) : ?>
                    <nav id="primary-menu">
                        <?php
                        $menu_args = array(
                                'theme_location' => 'primary_menu',
                                'container'      => false,
                                'menu_id'        => 'menu-header',
                                'menu_class'     => 'list-inline',
                        );

                        if ( class_exists( 'THM_Walker_Nav_Menu' ) ) {
                            $menu_args['walker'] = new THM_Walker_Nav_Menu();
                        }

                        wp_nav_menu( $menu_args );
                        ?>
                    </nav>
                <?php endif; ?>
            </div>

            <button class="navbar-toggle-button js-nav-toggle" type="button" aria-label="<?php _e( 'Toggle Header Menu', THM_TEXT_DOMAIN ); ?>">
                <span class="navbar-toggle-line"></span>
            </button>
        </div>
    </div>
</header>