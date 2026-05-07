<?php get_header(); ?>

<main>
    <div class="over-mij-section component">
        <div class="container">
            <div class="over-mij-content" uk-grid>
                <div class="over-mij-text uk-width-1-2@m">
                    <?php if (function_exists('get_field')) { $about_hero_title = get_field('about_hero_title'); } else { $about_hero_title = get_post_meta(get_queried_object_id(), 'about_hero_title', true); } ?>
                    <h2><?php echo esc_html($about_hero_title ?: 'Even voorstellen'); ?></h2>
                    <?php if (function_exists('get_field')) { $about_hero_intro = get_field('about_hero_intro'); } else { $about_hero_intro = get_post_meta(get_queried_object_id(), 'about_hero_intro', true); } ?>
                    <?php echo wpautop(esc_html($about_hero_intro ?: 'Mijn naam is Rob Leuverink en ik werk als ambulant hulpverlener.
                        Ik heb ruime ervaring in het begeleiden van jongeren en volwassenen met ADHD, autisme, psychische kwetsbaarheid en een licht verstandelijke beperking (LVB) of zwakbegaafdheid.
                        In mijn begeleiding kijk ik verder dan een diagnose. Ik richt me op wie iemand is, wat iemand nodig heeft en hoe we samen kunnen bouwen aan meer rust, structuur en zelfvertrouwen in het dagelijks leven.
                        In mijn werk vind ik het belangrijk dat jij je gehoord en begrepen voelt. Iedereen is anders, daarom lever ik maatwerk.
                        Ik ben er voor jou, op jouw manier. Samen gaan we aan de slag om jouw doelen te bereiken en het leven te creëren dat jij wilt.')); ?>
                </div>
                <div class="over-mij-image uk-width-1-2@m">
                    <?php if (function_exists('get_field')) { $about_image = get_field('about_image'); } else { $about_image = get_post_meta(get_queried_object_id(), 'about_image', true); if (!empty($about_image) && is_numeric($about_image)) { $img_tmp = wp_get_attachment_image_src($about_image, 'full'); $about_image = $img_tmp ? array('url' => $img_tmp[0], 'alt' => '') : null; } else { $about_image = null; } } ?>
                    <?php if (isset($about_image) && !empty($about_image['url'])) : ?>
                        <img src="<?php echo esc_url($about_image['url']); ?>" alt="<?php echo esc_attr($about_image['alt'] ?: 'Over Mij Image'); ?>">
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/placeholder-over-mij.jpg" alt="Over Mij Image">
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>

    <div class="over-mij-content-two" component>
        <div class="container">
            <div>
                <div class="over-mij-intro-two">
                    <?php if (function_exists('get_field')) { $about_hero_intro_2 = get_field('about_hero_intro_2'); } else { $about_hero_intro_2 = get_post_meta(get_queried_object_id(), 'about_hero_intro_2', true); } ?>
                        <?php echo wpautop(esc_html($about_hero_intro_2 ?: '.')); ?>
                        <?php if (function_exists('get_field')) { $about_hero_intro_3 = get_field('about_hero_intro_3'); } else { $about_hero_intro_3 = get_post_meta(get_queried_object_id(), 'about_hero_intro_3', true); } ?>
                        <?php echo wpautop(esc_html($about_hero_intro_3 ?: '')); ?> 
                </div>
                <div class="over-mij-intro-three">
                       
                </div>
            </div>            
        </div>
    </div>

    <div class="visie-section component">
        <div class="container">
            <div class="vision-wrapper">
                <?php 
                $vision_subtitle = function_exists('get_field') ? get_field('vision_subtitle') : get_post_meta(get_queried_object_id(), 'vision_subtitle', true); 
                $vision_quote = function_exists('get_field') ? get_field('vision_quote') : get_post_meta(get_queried_object_id(), 'vision_quote', true); 
                ?>
                <h2 class="vision-subtitle"><?php echo esc_html($vision_subtitle ?: 'Mijn visie'); ?></h2>
                <blockquote class="vision-quote">
                    <p>
                        <?php echo wp_kses_post($vision_quote ?: 'Ik geloof dat goede begeleiding begint bij vertrouwen. Vanuit rust, duidelijkheid en structuur werken we samen aan jouw doelen.'); ?>
                    </p>
                </blockquote>
            </div>
        </div>
    </div>

    <?php get_template_part('template-parts/slogan-strip', null, array('set' => 'persoonlijk')); ?>

    <div class="ervaring-section component">
        <div class="container">
            <?php 
            $exp_section_title = function_exists('get_field') ? get_field('exp_section_title') : get_post_meta(get_queried_object_id(), 'exp_section_title', true); 
            ?>
            <h2><?php echo esc_html($exp_section_title ?: 'Opleiding & Ervaring'); ?></h2>
            
            <div class="ervaring-grid uk-child-width-1-2@s uk-child-width-1-4@m uk-grid-match" uk-grid>
                
                <?php 
                for ($i = 1; $i <= 4; $i++) {
                    $title_key = "exp_card_{$i}_title";
                    $text_key = "exp_card_{$i}_text";
                    
                    $card_title = function_exists('get_field') ? get_field($title_key) : get_post_meta(get_queried_object_id(), $title_key, true);
                    $card_text = function_exists('get_field') ? get_field($text_key) : get_post_meta(get_queried_object_id(), $text_key, true);

                    $default_titles = [1 => 'Diploma', 2 => 'Specialistisch', 3 => 'Straathoekwerker', 4 => 'Ambulant'];
                    $default_texts = [
                        1 => 'Pedagogisch medewerker jeugdzorg niveau 4',
                        2 => 'Werkervaring op een locatie voor specialistische jeugdzorg',
                        3 => 'Praktijkervaring en contact maken direct in de wijk',
                        4 => 'Brede werkervaring binnen de ambulante sector'
                    ];
                    ?>
                    <div>
                        <div class="ervaring-card">
                            <div class="ervaring-icon">
                                <?php if ($i == 1) : ?>
                                    <svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                                <?php elseif ($i == 2) : ?>
                                    <span uk-icon="icon: heart; ratio: 1.5"></span>
                                <?php elseif ($i == 3) : ?>
                                    <span uk-icon="icon: users; ratio: 1.5"></span>
                                <?php else : ?>
                                    <span uk-icon="icon: home; ratio: 1.5"></span>
                                <?php endif; ?>
                            </div>
                            <h3><?php echo esc_html($card_title ?: $default_titles[$i]); ?></h3>
                            <p><?php echo esc_html($card_text ?: $default_texts[$i]); ?></p>
                        </div>
                    </div>
                <?php } ?>

            </div>
        </div>
    </div>

    <div class="slogan-section component"> 
        <div class="container">
            <div class="slogan-title">
                <h2>Autisme & ADHD specifiek</h2>
            </div>
            <div class="slogan-content">
                <ul uk-grid>
                    <li class="slogan-card uk-width-1-4@m">Begrip voor hoe jij de wereld ervaart</li>
                    <li class="slogan-card uk-width-1-4@m">Duidelijkheid in een drukke wereld</li>
                    <li class="slogan-card uk-width-1-4@m">Minder prikkels, meer balans</li>
                    <li class="slogan-card uk-width-1-4@m">Houvast bij autisme en ADHD</li>
                </ul>
            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>  