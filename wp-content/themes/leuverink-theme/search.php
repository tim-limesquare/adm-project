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
                        <?php 
                        $excerpt = get_the_excerpt(); 
                        
                        // Check in ACF velden voor een samenvatting als de standaard excerpt leeg is
                        if ( empty( $excerpt ) && function_exists('get_fields') ) {
                            $fields = get_fields();
                            if ( $fields ) {
                                foreach ( $fields as $field_value ) {
                                    if ( is_string( $field_value ) && ! empty( $field_value ) ) {
                                        $excerpt = wp_trim_words( strip_tags( $field_value ), 30, '...' );
                                        break;
                                    }
                                }
                            }
                        }

                        // Toon de samenvatting of een standaard tekst
                        if ( ! empty( $excerpt ) ) {
                            echo '<p>' . wp_kses_post( $excerpt ) . '</p>';
                        } else {
                            echo '<p>Bekijk deze pagina voor meer informatie.</p>';
                        }
                        ?>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else : ?>
        <p>Geen resultaten gevonden. Probeer een andere zoekterm.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>