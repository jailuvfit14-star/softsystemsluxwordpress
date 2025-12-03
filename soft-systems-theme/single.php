<?php
/**
 * The template for displaying single posts
 *
 * @package Soft_Systems
 */

get_header();

// Handle preview mode
if ( is_preview() ) {
    $post_id = get_the_ID();
    if ( isset( $_GET['preview_id'] ) && $_GET['preview_id'] != $post_id ) {
        $post_id = absint( $_GET['preview_id'] );
    }

    // Check for autosave
    $preview = wp_get_post_autosave( $post_id );
    if ( is_object( $preview ) ) {
        $GLOBALS['post'] = $preview;
        setup_postdata( $preview );
    }
}
?>

<?php
while ( have_posts() ) :
    the_post();
    ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <header class="single-post-header">
            <div class="container">
                <?php
                $categories = get_the_category();
                if ( ! empty( $categories ) ) {
                    echo '<span class="article-category" style="font-size: 0.9rem; color: var(--color-gold); text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-bottom: 1rem;">' . esc_html( $categories[0]->name ) . '</span>';
                }
                ?>

                <h1 class="single-post-title"><?php the_title(); ?></h1>

                <div class="single-post-meta">
                    <?php soft_systems_posted_on(); ?>
                </div>
            </div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="single-post-featured-image">
                <?php the_post_thumbnail( 'soft-systems-featured' ); ?>
            </div>
        <?php endif; ?>

        <div class="single-post-content">
            <div class="entry-content">
                <?php
                the_content();

                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'soft-systems' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>

            <?php
            // Tags
            $tags = get_the_tags();
            if ( $tags ) :
                ?>
                <div class="post-tags" style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-cream);">
                    <strong><?php esc_html_e( 'Tags:', 'soft-systems' ); ?></strong>
                    <?php
                    foreach ( $tags as $tag ) {
                        echo '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '" style="display: inline-block; margin: 0.5rem 0.5rem 0.5rem 0; padding: 0.5rem 1rem; background: var(--color-cream); color: var(--color-plum); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">' . esc_html( $tag->name ) . '</a> ';
                    }
                    ?>
                </div>
                <?php
            endif;
            ?>

            <?php
            // Phase taxonomy
            $phases = get_the_terms( get_the_ID(), 'phase' );
            if ( $phases && ! is_wp_error( $phases ) ) :
                ?>
                <div class="post-phases" style="margin-top: 1rem;">
                    <strong><?php esc_html_e( 'Related Phase:', 'soft-systems' ); ?></strong>
                    <?php
                    foreach ( $phases as $phase ) {
                        $phase_color = soft_systems_get_phase_color( $phase->slug );
                        $phase_icon = soft_systems_get_phase_icon( $phase->slug );
                        echo '<a href="' . esc_url( get_term_link( $phase ) ) . '" style="display: inline-block; margin: 0.5rem 0.5rem 0.5rem 0; padding: 0.5rem 1rem; background: ' . esc_attr( $phase_color ) . '; color: white; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">' . esc_html( $phase_icon . ' ' . $phase->name ) . '</a> ';
                    }
                    ?>
                </div>
                <?php
            endif;
            ?>

            <div class="post-navigation" style="margin-top: 3rem;">
                <?php soft_systems_post_navigation(); ?>
            </div>
        </div>
    </article>

    <?php
    // If comments are open or we have at least one comment, load up the comment template.
    if ( comments_open() || get_comments_number() ) :
        ?>
        <div class="container" style="max-width: 800px; margin-top: 3rem;">
            <?php comments_template(); ?>
        </div>
        <?php
    endif;

endwhile;
?>

<?php
get_footer();
