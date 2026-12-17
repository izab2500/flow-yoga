
<?php
/**
 * Template for the About page.
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- About hero section -->
    <section class="about-hero">
        <div class="about-hero__inner">

            <div class="about-hero__content">
                <p class="about-hero__eyebrow">
                    Vår filosofi
                </p>

                <h1 class="about-hero__title">
                    Yoga med plats för hela dig
                </h1>

                <p class="about-hero__text">
                    Flow Yoga är en plats för rörelse, återhämtning och gemenskap.
                    Här får du utforska yoga i din egen takt, oavsett tidigare erfarenhet.
                </p>
            </div>

            <div class="about-hero__image">
    <?php
    echo wp_get_attachment_image(
        47,
        'large',
        false,
        array(
            'class' => 'about-hero__photo',
        )
    );
    ?>
</div>

        </div>
    </section>


    <!-- Values section -->
    <section class="about-values">
        <div class="about-values__inner">

            <p class="about-values__eyebrow">
                Det vi tror på
            </p>

            <h2 class="about-values__title">
                Yoga handlar om mer än rörelse
            </h2>

            <p class="about-values__text">
                Vi tror på yoga utan prestation eller krav. Hos oss får
                du möta dig själv där du är, lyssna på kroppen och hitta
                en balans som fungerar i din vardag.
            </p>

            <div class="about-values__list">
                <span>Närvaro</span>
                <span>Gemenskap</span>
                <span>Balans</span>
            </div>

        </div>
    </section>

    <!-- Team section -->
    <section class="about-team">
        <div class="about-team__inner">

            <div class="about-team__heading">
                <h2 class="about-team__title">
                    Människorna bakom Flow Yoga
                </h2>

                <p class="about-team__intro">
                    Vi brinner för att skapa en trygg och välkomnande plats
                    där alla kan utvecklas genom yoga.
                </p>
            </div>

            <div class="about-team__grid">

                <article class="team-card">
                    <div class="team-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            48,
                            'large',
                            false,
                            array(
                                'class' => 'team-card__photo',
                            )
                        );
                        ?>
                    </div>

                    <div class="team-card__content">
                        <h3 class="team-card__name">Emma Andersson</h3>
                        <p class="team-card__role">
                            Hatha- och stärkande yoga
                        </p>
                    </div>
                </article>

                <article class="team-card">
                    <div class="team-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            49,
                            'large',
                            false,
                            array(
                                'class' => 'team-card__photo',
                            )
                        );
                        ?>
                    </div>

                    <div class="team-card__content">
                        <h3 class="team-card__name">Sara Svensson</h3>
                        <p class="team-card__role">
                            Vinyasa- och yin yoga
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>


    <!-- Studio section -->
    <section class="about-studio">
        <div class="about-studio__inner">

            <div class="about-studio__content">
                <h2 class="about-studio__title">
                    Vår studio
                </h2>

                <p class="about-studio__text">
                    Vår studio är skapad för att vara en lugn
                    och välkomnande plats där du kan släppa
                    vardagens stress. Här finns utrymme för
                    rörelse, återhämtning och gemenskap.
                </p>
            </div>

            <div class="about-studio__image">
            <?php
            echo wp_get_attachment_image(
                50,
                'large',
                false,
                array(
                    'class' => 'about-studio__photo',
                )
            );
            ?>
        </div>

        </div>
    </section>


</main>

<?php get_footer(); ?>
