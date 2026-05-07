<?php get_header(); ?>

<main>
    <?php 
        $pid = get_queried_object_id();
        $hero_title = function_exists('get_field') ? get_field('werkwijze_hero_title') : get_post_meta($pid, 'werkwijze_hero_title', true); 
        $hero_text = function_exists('get_field') ? get_field('werkwijze_hero_text') : get_post_meta($pid, 'werkwijze_hero_text', true);
        $hero_img = function_exists('get_field') ? get_field('werkwijze_hero_image') : get_post_meta($pid, 'werkwijze_hero_image', true);
        $hero_img_url = $hero_img ? (is_array($hero_img) ? $hero_img['url'] : $hero_img) : get_template_directory_uri() . '/assets/img/download.webp';
    ?>

    <div class="werkwijze-hero component">
        <div class="container">
            <div class="uk-grid-large uk-grid-match uk-flex-middle" uk-grid>
                <div class="uk-width-1-2@m">
                    <div class="text-holder">
                        <h1><?php echo esc_html($hero_title ?: 'Stap voor stap'); ?></h1>
                        <p class="subtitle"><?php echo esc_html($hero_text ?: 'Duidelijkheid vanaf het begin'); ?></p>
                    </div>
                </div>
                <div class="uk-width-1-2@m">
                    <div class="hero-image-wrapper">
                        <img src="<?php echo esc_url($hero_img_url); ?>" alt="Werkwijze">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="timeline-section component">
        <div class="container">
            <h2 class="uk-text-center">Hoe ziet het traject eruit?</h2>
            
            <div class="timeline-container">
                <?php 
                $stappen = [
                    ['nr' => '1', 'titel' => 'Kennismaking', 'tekst' => 'Laagdrempelig gesprek om te kijken of er een klik is'],
                    ['nr' => '2', 'titel' => 'Intake', 'tekst' => 'We brengen jouw situatie en doelen in kaart'],
                    ['nr' => '3', 'titel' => 'Plan van aanpak', 'tekst' => 'Concreet, overzichtelijk en haalbaar'],
                    ['nr' => '4', 'titel' => 'Begeleiding', 'tekst' => 'Praktisch, rustig en afgestemd op jou'],
                    ['nr' => '5', 'titel' => 'Evaluatie', 'tekst' => 'Regelmatig bespreken we de voortgang'],
                ];

                foreach ($stappen as $index => $stap) : 
                    $f_titel = function_exists('get_field') ? get_field('stap_'.($index+1).'_titel') : get_post_meta($pid, 'stap_'.($index+1).'_titel', true);
                    $f_tekst = function_exists('get_field') ? get_field('stap_'.($index+1).'_tekst') : get_post_meta($pid, 'stap_'.($index+1).'_tekst', true);
                ?>
                <div class="timeline-item">
                    <div class="step-number"><?php echo $stap['nr']; ?></div>
                    <div class="step-content">
                        <h3><?php echo esc_html($f_titel ?: $stap['titel']); ?></h3>
                        <p><?php echo esc_html($f_tekst ?: $stap['tekst']); ?></p>
                    </div>
                    <?php if ($index < count($stappen) - 1): ?>
                        <div class="step-line"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="slogan-section component"> 
        <div class="container">
            <div class="slogan-title">
                <h2>Praktisch & resultaatgericht</h2>
            </div>
            <div class="slogan-content">
                <ul uk-grid>
                    <li class="slogan-card uk-width-1-4@m">Kleine stappen, groot verschil</li>
                    <li class="slogan-card uk-width-1-4@m">Van vastlopen naar vooruitgant</li>
                    <li class="slogan-card uk-width-1-4@m">Grip op je dag, stap voor stap</li>
                    <li class="slogan-card uk-width-1-4@m">Samenbouwen aan zelfstandigheid</li>
                </ul>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>