<?php get_header(); ?>

<main>
    <?php 
        // ID van de huidige pagina ophalen
        $pid = get_queried_object_id();

        // Hero Data
        $hero_bg = function_exists('get_field') ? get_field('begeleiding_hero_bg') : get_post_meta($pid, 'begeleiding_hero_bg', true);
        $hero_title = function_exists('get_field') ? get_field('begeleiding_hero_title') : get_post_meta($pid, 'begeleiding_hero_title', true); 
        $hero_text = function_exists('get_field') ? get_field('begeleiding_hero_text') : get_post_meta($pid, 'begeleiding_hero_text', true);
        
        // Fallback voor achtergrondafbeelding
        $hero_bg_url = $hero_bg ? (is_array($hero_bg) ? $hero_bg['url'] : $hero_bg) : get_template_directory_uri() . '/assets/img/bessi-tree-838667_1920.webp';
    ?>

    <div class="begeleiding-hero component" style="background-image: url('<?php echo esc_url($hero_bg_url); ?>');">
        <div class="container">
            <h1><?php echo esc_html($hero_title ?: 'Wat kan ik voor je betekenen?'); ?></h1>
            <p><?php echo esc_html($hero_text ?: 'Ik bied ambulante begeleiding aan huis of in de directe leefomgeving.'); ?></p>
        </div>
    </div>

    <div class="ondersteuning-lijst-section component">
        <div class="container">
            <div class="uk-grid-large" uk-grid>
                <div class="uk-width-1-3@m">
                    <h2><?php echo esc_html(get_field('ondersteuning_titel') ?: 'Ondersteuning bij:'); ?></h2>
                    <p><?php echo esc_html(get_field('ondersteuning_tekst') ?: 'Ik help je graag bij diverse uitdagingen in het dagelijks leven. Samen kijken we naar wat jij nodig hebt.'); ?></p>
                </div>
                <div class="uk-width-2-3@m">
                    <?php 
                    $lijst_items = function_exists('get_field') ? get_field('ondersteuning_lijst') : get_post_meta($pid, 'ondersteuning_lijst', true);
                    if($lijst_items) : 
                        echo $lijst_items; // ACF Wysiwyg geeft al de <ul> mee
                    else : ?>
                        <ul class="checkmark-list">
                            <li>Structuur aanbrengen in de dag</li>
                            <li>Emotieregulatie</li>
                            <li>Sociale vaardigheden & situaties begrijpen</li>
                            <li>Zelfstandigheid vergroten</li>
                            <li>Omgaan met diagnoses zoals autisme of ADHD</li>
                            <li>Overprikkeling en stress verminderen</li>
                            <li>(Zelfstandig) functioneren</li>
                            <li>Ouders ontlasten</li>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="voor-wie-section component">
        <div class="container">
            <h2 class="uk-text-center"><?php echo esc_html(get_field('voor_wie_titel') ?: 'Voor wie?'); ?></h2>
            <div class="uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
                <?php 
                $cards = [
                    ['icon' => 'user', 'field' => 'label_jongeren', 'default' => 'Jongeren'],
                    ['icon' => 'users', 'field' => 'label_volwassenen', 'default' => 'Volwassenen'],
                    ['icon' => 'home', 'field' => 'label_gezinnen', 'default' => 'Gezinnen'],
                ];
                foreach ($cards as $card) :
                    $label = function_exists('get_field') ? get_field($card['field']) : get_post_meta($pid, $card['field'], true);
                ?>
                <div>
                    <div class="target-card">
                        <span uk-icon="icon: <?php echo $card['icon']; ?>; ratio: 2"></span>
                        <h3><?php echo esc_html($label ?: $card['default']); ?></h3>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="begeleiding-cta-section component">
        <div class="container">
            <div class="uk-flex-middle" uk-grid>
                <div class="uk-width-2-3@m text-holder">
                    <?php 
                    $pid = get_queried_object_id();
                    $footer_cta_title = function_exists('get_field') ? get_field('footer_cta_titel') : get_post_meta($pid, 'footer_cta_titel', true);
                    $footer_cta_text = function_exists('get_field') ? get_field('footer_cta_tekst') : get_post_meta($pid, 'footer_cta_tekst', true);
                    ?>
                    <h2><?php echo esc_html($footer_cta_title ?: 'Hoe werk ik?'); ?></h2>
                    <p><?php echo esc_html($footer_cta_text ?: 'De begeleiding wordt afgestemd op jouw situatie en doelen. We werken praktisch, duidelijk en stap voor stap.'); ?></p>
                </div>
                <div class="uk-width-1-3@m button-holder">
                    <div class="cta-button">
                        <?php $footer_cta_link = get_field('footer_cta_link') ?: get_post_meta($pid, 'footer_cta_link', true); ?>
                        <a href="<?php echo esc_url($footer_cta_link ?: '/werkwijze'); ?>">
                            <?php echo esc_html(get_field('footer_cta_link_tekst') ?: 'Lees meer'); ?>
                            <div class="chevron-wrapper">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/chevron-direction-right-white-icon.svg" alt="Chevron" class="chevron-icon white">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/chevron-direction-right-icon.svg" alt="Chevron" class="chevron-icon black">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>