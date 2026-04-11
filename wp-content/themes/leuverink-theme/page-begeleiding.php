<?php get_header(); ?>

<main>
    <div class="begeleiding-hero component" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/img/begeleiding-hero-3.jpg'); ?>');">
        <div class="container">
            <?php 
            $hero_title = function_exists('get_field') ? get_field('begeleiding_hero_title') : get_post_meta(get_queried_object_id(), 'begeleiding_hero_title', true); 
            $hero_text = function_exists('get_field') ? get_field('begeleiding_hero_text') : get_post_meta(get_queried_object_id(), 'begeleiding_hero_text', true);
            ?>
            <h1><?php echo esc_html($hero_title ?: 'Wat kan ik voor je betekenen?'); ?></h1>
            <p><?php echo esc_html($hero_text ?: 'Ik bied ambulante begeleiding aan huis of in de directe leefomgeving.'); ?></p>
        </div>
    </div>
</main>

<?php get_footer(); ?>