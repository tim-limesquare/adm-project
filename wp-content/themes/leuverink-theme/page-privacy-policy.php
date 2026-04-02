<?php get_header(); ?>

<main>
    <div class="hero-section component no-image" style="padding: 100px 0 60px 0; background-color: var(--gray-color);">
        <div class="container">
            <div class="hero-content uk-child-width-1-1">
                <div class="hero-text">
                    <h1><?php the_title(); ?></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content-section component" style="padding: 60px 0;">
        <div class="container">
            <div class="uk-grid" uk-grid>
                <div class="uk-width-2-3@m uk-width-1-1">
                    <div class="entry-content">
                        <p>Leuverink Ambulante Hulpverlening hecht grote waarde aan uw privacy. In deze verklaring leggen wij uit hoe wij omgaan met de persoonsgegevens die wij via ons contactformulier ontvangen.</p>

                        <h3>1. Welke gegevens verzamelen wij?</h3>
                        <p>Wanneer u ons contactformulier invult, vragen wij om de volgende gegevens:</p>
                        <ul>
                            <li>Naam</li>
                            <li>E-mailadres</li>
                            <li>Telefoonnummer (optioneel)</li>
                            <li>Inhoud van uw bericht</li>
                        </ul>

                        <h3>2. Doel van de gegevensverwerking</h3>
                        <p>Wij gebruiken deze gegevens uitsluitend om contact met u op te nemen naar aanleiding van uw vraag of verzoek om informatie. Deze gegevens worden niet gebruikt voor marketingdoeleinden of verstrekt aan derden zonder uw uitdrukkelijke toestemming.</p>

                        <h3>3. Bewaartermijn</h3>
                        <p>Wij bewaren uw gegevens niet langer dan strikt noodzakelijk is om de doelen te realiseren waarvoor uw gegevens worden verzameld.</p>

                        <h3>4. Uw rechten</h3>
                        <p>U heeft het recht om uw persoonsgegevens in te zien, te corrigeren of te verwijderen. U kunt een verzoek hiertoe sturen naar info@rlambulantehulpverlening.nl.</p>
                        
                        <?php 
                        if (have_posts()) : while (have_posts()) : the_post();
                            the_content();
                        endwhile; endif; 
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>