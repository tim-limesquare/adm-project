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

    <div class="begeleiding-lijst-section component">
    <div class="container">
        <h2 class="begeleiding-hoofdtitel">Begeleiding</h2>
        
        <div class="uk-grid-divider uk-child-width-1-2@m uk-grid-large" uk-grid>
    <!-- Kolom Blij van wordt -->
    <div class="begeleiding-blij-van-wordt">
        <h3 class="begeleiding-subtitel">Activiteiten waar jij blij van wordt:</h3>
        <ul class="arrow-list">
            <li>(Duo)fiets</li>
            <li>Treinen spotten</li>
            <li>Samen naar de sportschool</li>
            <li>Klimmen</li>
            <li>Wandelen</li>
            <li>Voetballen</li>
            <li>Basketballen</li>
            <li>Zwemmen</li>
            <li>Vrachtauto’s spotten</li>
            <li>Bowling</li>
            <li>Naar de film</li>
            <li>Bezoek Dierentuin</li>
            <li>Bezoek attractiepark</li>
        </ul>
    </div>

    <!-- Kolom Ondersteuning -->
    <div class="begeleiding-ondersteuning">
        <h3 class="begeleiding-subtitel">Activiteiten waarbij jij ondersteuning kunt krijgen:</h3>
        <ul class="arrow-list">
            <li>Verwerken van post</li>
            <li>Contact onderhouden met medische specialisten</li>
            <li>Gezamenlijk beheren van je agenda</li>
            <li>Opstellen en uitvoeren van een planbord</li>
            <li>Laagdrempelig advies richting betrokken instanties</li>
            <li>Samen boodschappen doen</li>
            <li>Begeleiding naar afspraken (zoals ziekenhuis, huisarts, enz.)</li>
            <li>Ontlasten van dagelijkse taken</li>
        </ul>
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

    <div class="slogan-section component"> 
        <div class="container">
            <div class="slogan-title">
                <h2>Persoonlijke begeleiding</h2>
            </div>
            <div class="slogan-content">
                <ul uk-grid>
                    <li class="slogan-card uk-width-1-4@m">Begeleiding die écht bij je past</li>
                    <li class="slogan-card uk-width-1-4@m">Samen werken aan wat wél lukt</li>
                    <li class="slogan-card uk-width-1-4@m">Op jouw tempo, met jouw kracht </li>
                    <li class="slogan-card uk-width-1-4@m">Positieve benadering op de voorgrond</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="begeleiding-cta-section component">
        <div class="container">
            <div class="uk-flex-middle" uk-grid>
                <div class="uk-width-2-3@m text-holder">
                    <?php 
                    $pid = get_queried_object_id();
                    $begeleiding_cta_title = function_exists('get_field') ? get_field('begeleiding_cta_titel') : get_post_meta($pid, 'begeleiding_cta_titel', true);
                    $begeleiding_cta_text = function_exists('get_field') ? get_field('begeleiding_cta_tekst') : get_post_meta($pid, 'begeleiding_cta_tekst', true);
                    ?>
                    <h2><?php echo esc_html($begeleiding_cta_title ?: 'Hoe werk ik?'); ?></h2>
                    <p><?php echo esc_html($begeleiding_cta_text ?: 'De begeleiding wordt afgestemd op jouw situatie en doelen. We werken praktisch, duidelijk en stap voor stap.'); ?></p>
                </div>
                <div class="uk-width-1-3@m button-holder">
                    <div class="cta-button">
                        <?php $begeleiding_cta_link = get_field('begeleiding_cta_link') ?: get_post_meta($pid, 'begeleiding_cta_link', true); ?>
                        <a href="<?php echo esc_url($begeleiding_cta_link ?: '/werkwijze'); ?>">
                            <?php echo esc_html(get_field('begeleiding_cta_link_tekst') ?: 'Lees meer'); ?>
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