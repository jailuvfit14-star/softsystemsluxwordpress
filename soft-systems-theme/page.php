<?php
/**
 * The template for displaying pages
 *
 * @package Soft_Systems
 */

get_header();
?>

<?php
while ( have_posts() ) :
    the_post();
    ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <header class="page-header">
            <div class="container">
                <h1 class="page-title"><?php the_title(); ?></h1>
            </div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="single-post-featured-image">
                <?php the_post_thumbnail( 'soft-systems-featured' ); ?>
            </div>
        <?php endif; ?>

        <div class="page-content">
            <div class="container">
                <div class="entry-content" style="max-width: 800px; margin: 0 auto;">
                    <?php
                    the_content();

                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'soft-systems' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>
            </div>
        </div>
    </article>

    <?php
    // If comments are open or we have at least one comment, load up the comment template.
    if ( comments_open() || get_comments_number() ) :
        ?>
        <div class="container" style="max-width: 800px; margin: 2rem auto;">
            <?php comments_template(); ?>
        </div>
        <?php
    endif;

endwhile;
?>

<?php
get_footer();
