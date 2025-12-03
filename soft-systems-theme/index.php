<?php
/**
 * The main template file - Blog Archive
 *
 * @package Soft_Systems
 */

get_header();
?>

<div class="blog-header">
    <div class="container">
        <h1 class="blog-title">
            <?php
            if ( is_home() && ! is_front_page() ) {
                single_post_title();
            } elseif ( is_archive() ) {
                the_archive_title();
            } elseif ( is_search() ) {
                printf( esc_html__( 'Search Results for: %s', 'soft-systems' ), '<span>' . get_search_query() . '</span>' );
            } else {
                esc_html_e( 'Blog', 'soft-systems' );
            }
            ?>
        </h1>
        <?php
        if ( is_archive() ) {
            the_archive_description( '<div class="archive-description">', '</div>' );
        }
        ?>
    </div>
</div>

<main id="primary" class="site-main">
    <div class="container posts-container">
        <?php
        if ( have_posts() ) :

            while ( have_posts() ) :
                the_post();
                ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-entry' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>" class="post-entry-image-link">
                            <?php the_post_thumbnail( 'soft-systems-archive', array( 'class' => 'post-entry-image' ) ); ?>
                        </a>
                    <?php endif; ?>

                    <div class="post-entry-content">
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) {
                            echo '<span class="article-category">' . esc_html( $categories[0]->name ) . '</span>';
                        }
                        ?>

                        <h2 class="post-entry-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>

                        <div class="post-entry-meta">
                            <?php soft_systems_posted_on(); ?>
                        </div>

                        <div class="post-entry-excerpt">
                            <?php the_excerpt(); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="read-more">
                            <?php esc_html_e( 'Read More', 'soft-systems' ); ?>
                        </a>
                    </div>
                </article>

                <?php
            endwhile;

            // Pagination
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '← Previous', 'soft-systems' ),
                'next_text' => __( 'Next →', 'soft-systems' ),
            ) );

        else :
            ?>

            <div class="no-posts" style="text-align: center; padding: 4rem 2rem; background: white; margin: 2rem 0;">
                <h2><?php esc_html_e( 'Nothing Found', 'soft-systems' ); ?></h2>
                <p><?php esc_html_e( 'It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'soft-systems' ); ?></p>
                <?php get_search_form(); ?>
            </div>

            <?php
        endif;
        ?>
    </div>
</main><!-- #primary -->

<?php
get_footer();
