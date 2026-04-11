<?php get_header(); ?>

<main>
    <div class="over-mij-section component">
        <div class="container">
            <div class="over-mij-content" uk-grid>
                <div class="over-mij-text uk-width-1-2@m">
                    <?php if (function_exists('get_field')) { $about_hero_title = get_field('about_hero_title'); } else { $about_hero_title = get_post_meta(get_queried_object_id(), 'about_hero_title', true); } ?>
                    <h2><?php echo esc_html($about_hero_title ?: 'Even voorstellen'); ?></h2>
                    <?php if (function_exists('get_field')) { $about_hero_intro = get_field('about_hero_intro'); } else { $about_hero_intro = get_post_meta(get_queried_object_id(), 'about_hero_intro', true); } ?>
                    <p><?php echo esc_html($about_hero_intro ?: 'Mijn naam is Rob Leuverink en ik werk als ambulant hulpverlener.
                        Ik heb ruime ervaring in het begeleiden van jongeren en volwassenen met ADHD, autisme, psychische kwetsbaarheid en een licht verstandelijke beperking (LVB) of zwakbegaafdheid.
                        In mijn begeleiding kijk ik verder dan een diagnose. Ik richt me op wie iemand is, wat iemand nodig heeft en hoe we samen kunnen bouwen aan meer rust, structuur en zelfvertrouwen in het dagelijks leven.
                        In mijn werk vind ik het belangrijk dat jij je gehoord en begrepen voelt. Iedereen is anders, daarom lever ik maatwerk.
                        Ik ben er voor jou, op jouw manier. Samen gaan we aan de slag om jouw doelen te bereiken en het leven te creëren dat jij wilt.'); ?>
                    </p>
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

    <div class="visie-section component">
        <div class="container">
            <div class="vision-wrapper">
                <h2 class="vision-subtitle">Mijn visie</h2>
                <blockquote class="vision-quote">
                    <p>
                        Ik geloof dat goede begeleiding begint bij vertrouwen. Vanuit rust, 
                        duidelijkheid en structuur werken we samen aan jouw doelen.
                    </p>
                </blockquote>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>  