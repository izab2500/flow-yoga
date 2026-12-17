
<?php
/**
 * Template for the Yoga & Classes page.
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Yoga classes hero section -->
    <section class="yoga-hero">
        <div class="yoga-hero__inner">

            <div class="yoga-hero__content">

                <p class="yoga-hero__eyebrow">
                    VÅRA YOGAKLASSER
                </p>

                <h1 class="yoga-hero__title">
                    Hitta din väg till balans
                </h1>

                <p class="yoga-hero__text">
                    Upptäck våra yogaklasser och hitta den yogaform som passar
                    din kropp, din vardag och dina behov.
                </p>

                <a class="button button--primary" href="<?php echo esc_url( home_url( '/schema-bokning/' ) ); ?>">
                    Se schema &amp; boka
                </a>

            </div>

        </div>
    </section>


    <!-- Yoga styles section -->
    <section class="yoga-classes">
        <div class="yoga-classes__inner">

            <div class="yoga-classes__heading">
                <p class="yoga-classes__eyebrow">
                    Utforska våra yogaklasser
                </p>

                <h2 class="yoga-classes__title">
                    Hitta din yogastil
                </h2>
            </div>

            <div class="yoga-classes__grid">

                <article class="yoga-class-card">
                   <div class="yoga-class-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            51,
                            'large',
                            false,
                            array( 'class' => 'yoga-class-card__photo' )
                        );
                        ?>
                    </div>

                    <div class="yoga-class-card__content">
                        <h3 class="yoga-class-card__title">
                            Hatha Yoga
                        </h3>

                        <p class="yoga-class-card__text">
                            En lugn yogaform med fokus
                            på grundpositioner,
                            balans och andning
                        </p>
                    </div>
                </article>

                <article class="yoga-class-card">
                    <div class="yoga-class-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            52,
                            'large',
                            false,
                            array( 'class' => 'yoga-class-card__photo' )
                        );
                        ?>
                    </div>

                    <div class="yoga-class-card__content">
                        <h3 class="yoga-class-card__title">
                            Vinyasa Yoga
                        </h3>

                        <p class="yoga-class-card__text">
                            Dynamisk rörelse där
                            andning och rörelse
                            följs åt
                        </p>
                    </div>
                </article>

                <article class="yoga-class-card">
                    <div class="yoga-class-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            53,
                            'large',
                            false,
                            array( 'class' => 'yoga-class-card__photo' )
                        );
                        ?>
                    </div>

                    <div class="yoga-class-card__content">
                        <h3 class="yoga-class-card__title">
                            Yin yoga
                        </h3>

                        <p class="yoga-class-card__text">
                            Återhämtande positioner
                            som hjälper kroppen att
                            slappna av.
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>


</main>

<?php get_footer(); ?>
