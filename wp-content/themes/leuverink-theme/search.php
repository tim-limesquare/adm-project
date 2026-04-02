<?php get_header(); ?>

<div class="container" style="min-height:60vh;">
    <h1>Zoekresultaten voor: <em><?php echo get_search_query(); ?></em></h1>
    <?php if ( have_posts() ) : ?>
        <ul class="search-results">
            <?php while ( have_posts() ) : the_post(); ?>
                <li>
                    <a href="<?php the_permalink(); ?>">
                        <strong><?php the_title(); ?></strong>
                    </a>
                    <div class="excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else : ?>
        <p>Geen resultaten gevonden. Probeer een andere zoekterm.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
