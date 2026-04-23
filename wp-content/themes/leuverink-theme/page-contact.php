<?php get_header(); ?>

<main>
    <?php 
        $pid = get_queried_object_id();
        
        // ACF Velden voor de Hero
        $hero_title = function_exists('get_field') ? get_field('contact_hero_title') : get_post_meta($pid, 'contact_hero_title', true); 
        $hero_intro = function_exists('get_field') ? get_field('contact_hero_intro') : get_post_meta($pid, 'contact_hero_intro', true);
        
        // ACF Velden voor het Formulier
        $form_title = function_exists('get_field') ? get_field('contact_form_title') : get_post_meta($pid, 'contact_form_title', true);
        $form_shortcode = function_exists('get_field') ? get_field('contact_form_shortcode') : get_post_meta($pid, 'contact_form_shortcode', true);
    ?>

    <div class="contact-hero component">
        <div class="container">
            <div class="uk-width-2-3@m uk-margin-auto uk-text-center">
                <h1><?php echo esc_html($hero_title ?: 'Contact'); ?></h1>
            </div>
        </div>
    </div>

    <div class="contact-form-section component">
        <div class="container">
            <div class="uk-grid-large" uk-grid>
                
                <div class="uk-width-1-3@m">
                    <div class="contact-info">
                        <h3>Gegevens</h3>
                        <p>
                            <strong>Mail:</strong> <a href="mailto:info@rlambulantehulpverlening.nl">info@rlambulantehulpverlening.nl</a><br>
                            <strong>Tel:</strong> <a href="tel:0651828830">06 - 51 82 88 30</a>
                        </p>
                        <p>
                            KvK: 77751353<br>
                            Klachtenportaal ID: 12544<br>
                            KIWA Registratienummer: 18699
                        </p>
                    </div>
                </div>

                <div class="uk-width-2-3@m">
                    <div class="form-holder">
                        <h2><?php echo esc_html($form_title ?: 'Vul het contactformulier in, en ik neem zo snel mogelijk contact met je op.'); ?></h2>
                        <?php 
                            if (function_exists('gravity_form')) {
                                gravity_form(1, false, false, false, null, true);
                            } 
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>