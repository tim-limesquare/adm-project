<?php get_header(); ?>

<main>
    <div class="hero-section component">
            <div class="hero-image">
                <?php if (function_exists('get_field')) { $hero_image = get_field('hero_image'); } else { $hero_image = get_post_meta(get_queried_object_id(), 'hero_image', true); if (!empty($hero_image) && is_numeric($hero_image)) { $img_tmp = wp_get_attachment_image_src($hero_image, 'full'); $hero_image = $img_tmp ? array('url' => $img_tmp[0], 'alt' => '') : null; } else { $hero_image = null; } } ?>
                <?php if (isset($hero_image) && !empty($hero_image['url'])) : ?>
                    <img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt'] ?: 'Hero Image'); ?>">
                <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/ambulante-hulpverlening.webp" alt="Hero Image">
                <?php endif; ?>
            </div>
            <div class="container">
                <div class="hero-content uk-child-width-1-3@m" uk-grid>
                    <div class="hero-text">
                        <?php if (function_exists('get_field')) { $hero_title = get_field('hero_title'); } else { $hero_title = get_post_meta(get_queried_object_id(), 'hero_title', true); } ?>
                        <h2><?php echo esc_html($hero_title ?: 'Welkom bij Leuverink Ambulante hulpverlening'); ?></h2>
                    </div>
                    <div class="hero-intro uk-width-2-3@m">
                        <?php if (function_exists('get_field')) { $hero_intro = get_field('hero_intro'); } else { $hero_intro = get_post_meta(get_queried_object_id(), 'hero_intro', true); } ?>
                        <p><?php echo esc_html($hero_intro ?: 'Wij bieden professionele ambulante zorg op maat voor iedereen die ondersteuning nodig heeft.'); ?></p>
                    </div>
                </div>
            </div>
    </div>

    <div class="usp-section component">
    <div class="container">
        <div class="usp-content uk-child-width-1-3@m uk-child-width-1-2@s uk-grid-collapse" uk-grid>
            <?php 
            for ($i = 1; $i <= 6; $i++) {
                $field_name = 'usp_' . $i;
                $usp_text = get_field($field_name);
                
                if ($usp_text) : ?>
                    <div class="usp-item">
                        <div class="usp-icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/usp_icon_<?php echo $i; ?>.svg" alt="USP Icon <?php echo $i; ?>">
                        </div>
                        <div class="usp-inner">
                            <h3><?php echo esc_html($usp_text); ?></h3>
                        </div>
                    </div>
                <?php endif; 
            } ?>
        </div>
    </div>
</div>

<div class=slogan-section component>
    <div class="container">
        <div class="slogan-title">
            <h2>Rust & structuur gericht</h2>
        </div>
        <div class="slogan-content">
            <ul uk-grid>
                <li class="slogan-card uk-width-1-4@m">Rust in je hoofd, grip op je dag</li>
                <li class="slogan-card uk-width-1-4@m">Van onrust naar overzicht</li>
                <li class="slogan-card uk-width-1-4@m">Structuur die werkt voor jou</li>
                <li class="slogan-card uk-width-1-4@m">Meer rust. Meer overzicht. Meer jezelf</li>
            </ul>
        </div>
    </div>
</div>
<div class="cta-section component">
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <?php if (function_exists('get_field')) { $cta_title = get_field('cta_title'); } else { $cta_title = get_post_meta(get_queried_object_id(), 'cta_title', true); } ?>
                <h2><?php echo esc_html($cta_title ?: 'Neem contact met ons op voor meer informatie'); ?></h2>
            </div>
            <div class="cta-button">
                <?php $cta_link = get_field('cta_link') ?: get_post_meta(get_queried_object_id(), 'cta_link', true); ?>
                
                <a href="<?php echo esc_url($cta_link ?: '/contact'); ?>" class="btn-cta">
                    Contact opnemen
                    <div class="chevron-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/chevron-direction-right-white-icon.svg" alt="Chevron" class="chevron-icon white">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/chevron-direction-right-icon.svg" alt="Chevron" class="chevron-icon black">
                    </div>
                </a>
            </div>
            <div class="logo-container">
            </div>
        </div>
    </div>
</div>
</main>

<?php get_footer(); ?>