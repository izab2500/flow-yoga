
<?php
/**
 * Template Name: Webbshop
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <section class="shop-hero">
        <div class="shop-hero__inner">

            <div class="shop-hero__content">

                <p class="shop-hero__eyebrow">
                    Vår webbshop
                </p>

                <h1 class="shop-hero__title">
                    Produkter för din yogapraktik
                </h1>

            </div>

        </div>
    </section>

    <section class="shop-products">
        <div class="shop-products__inner">

            <h2 class="shop-products__title">
                Flow Yogas Produkter
            </h2>

                <?php
                echo do_shortcode('[products limit="4" columns="4" category="yogautrustning" orderby="date" order="ASC"]');
                ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
