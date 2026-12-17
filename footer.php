
<?php
/**
 * Theme footer.
 *
 * @package FlowYoga
 */
?>

<footer class="site-footer">
    <div class="site-footer__inner">

        <div class="site-footer__brand">
            <a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                Flow Yoga
            </a>
            <p>Hitta balans, rörelse och återhämtning i din vardag.</p>
        </div>

        <div class="site-footer__explore">
            <h2>Utforska</h2>
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'footer-navigation__list',
                    'fallback_cb'    => false,
                )
            );
            ?>
        </div>

        <div class="site-footer__contact">
            <h2>Kontakt</h2>
            <p><a href="mailto:hej@flowyoga.se">hej@flowyoga.se</a></p>
            <p><a href="tel:081234567">08-123 45 67</a></p>
            <p>Vår yogastudio</p>
        </div>

        <div class="site-footer__social">
            <h2>Följ oss</h2>
            <p>Följ vår resa och få inspiration.</p>
            <ul class="social-links">
                <li>Instagram</li>
                <li>Facebook</li>
            </ul>
        </div>

    </div>

    <div class="site-footer__bottom">
        <p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Flow Yoga</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
