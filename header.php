
<?php
/**
 * Theme header.
 *
 * @package FlowYoga
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="site-header__inner">

        <div class="site-header__brand">
            <a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                Flow Yoga
            </a>

            <a class="button button--primary" href="<?php echo esc_url( home_url( '/schema-bokning/' ) ); ?>">
                <?php esc_html_e( 'Boka en klass', 'flow-yoga' ); ?>
            </a>
        </div>

        <button
            class="menu-toggle"
            type="button"
            aria-controls="primary-navigation"
            aria-expanded="false"
        >
            <span class="screen-reader-text">
                <?php esc_html_e( 'Open menu', 'flow-yoga' ); ?>
            </span>
            <span class="menu-toggle__icon" aria-hidden="true"></span>
        </button>

        <nav
            class="primary-navigation"
            id="primary-navigation"
            aria-label="<?php esc_attr_e( 'Main navigation', 'flow-yoga' ); ?>"
        >
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'primary-navigation__list',
                    'fallback_cb'    => false,
                )
            );
            ?>
        </nav>

    </div>
</header>
