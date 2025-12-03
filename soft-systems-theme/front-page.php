<?php
/**
 * The front page template file
 *
 * @package Soft_Systems
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title"><?php echo esc_html( get_theme_mod( 'hero_title', 'Work With Your Cycle, Not Against It' ) ); ?></h1>
            <p class="hero-subtitle"><?php echo esc_html( get_theme_mod( 'hero_subtitle', 'Discover your Earth Archetype and heal from burnout to rest' ) ); ?></p>
            <a href="<?php echo esc_url( home_url( '/quizzes' ) ); ?>" class="btn btn-primary">
                <?php esc_html_e( 'Discover Your Archetype', 'soft-systems' ); ?>
            </a>
        </div>
    </section>

    <!-- 4 Earth Archetypes Section -->
    <section class="archetypes-section section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php esc_html_e( 'The 4 Earth Archetypes', 'soft-systems' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Each phase of your cycle holds unique gifts and wisdom', 'soft-systems' ); ?></p>
            </div>

            <div class="archetypes-grid">
                <!-- Root Weaver / Menstrual -->
                <div class="archetype-card menstrual">
                    <div class="archetype-icon">🌑</div>
                    <h3 class="archetype-title"><?php esc_html_e( 'Root Weaver', 'soft-systems' ); ?></h3>
                    <p class="archetype-phase"><?php esc_html_e( 'Menstrual Phase', 'soft-systems' ); ?></p>
                    <p class="archetype-description">
                        <?php esc_html_e( 'A time of deep rest, introspection, and connection to your inner wisdom. The Root Weaver teaches us to honor our need for stillness and renewal.', 'soft-systems' ); ?>
                    </p>
                </div>

                <!-- Sprout Initiator / Follicular -->
                <div class="archetype-card follicular">
                    <div class="archetype-icon">🌱</div>
                    <h3 class="archetype-title"><?php esc_html_e( 'Sprout Initiator', 'soft-systems' ); ?></h3>
                    <p class="archetype-phase"><?php esc_html_e( 'Follicular Phase', 'soft-systems' ); ?></p>
                    <p class="archetype-description">
                        <?php esc_html_e( 'Fresh energy emerges as you plan and initiate new projects. The Sprout Initiator brings curiosity, optimism, and the courage to begin again.', 'soft-systems' ); ?>
                    </p>
                </div>

                <!-- Flower Creator / Ovulation -->
                <div class="archetype-card ovulation">
                    <div class="archetype-icon">🌸</div>
                    <h3 class="archetype-title"><?php esc_html_e( 'Flower Creator', 'soft-systems' ); ?></h3>
                    <p class="archetype-phase"><?php esc_html_e( 'Ovulation Phase', 'soft-systems' ); ?></p>
                    <p class="archetype-description">
                        <?php esc_html_e( 'Peak energy and creativity flow through you. The Flower Creator radiates confidence, magnetism, and the power to manifest your visions.', 'soft-systems' ); ?>
                    </p>
                </div>

                <!-- Harvest Keeper / Luteal -->
                <div class="archetype-card luteal">
                    <div class="archetype-icon">🍂</div>
                    <h3 class="archetype-title"><?php esc_html_e( 'Harvest Keeper', 'soft-systems' ); ?></h3>
                    <p class="archetype-phase"><?php esc_html_e( 'Luteal Phase', 'soft-systems' ); ?></p>
                    <p class="archetype-description">
                        <?php esc_html_e( 'Time to complete projects and refine details. The Harvest Keeper brings discernment, organization, and the wisdom to let go of what no longer serves.', 'soft-systems' ); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Soil States Section -->
    <section class="soil-states-section section-small">
        <div class="container">
            <div class="section-header">
                <p class="section-eyebrow"><?php esc_html_e( 'Somatic Framework', 'soft-systems' ); ?></p>
                <h2 class="section-title"><?php esc_html_e( 'The 5 Soil States', 'soft-systems' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'A diagnostic map for how your nervous system is tending the garden of your body.', 'soft-systems' ); ?></p>
            </div>

            <?php
            $soil_states = array(
                array(
                    'title'       => __( 'Bare Earth', 'soft-systems' ),
                    'phase'       => __( 'Menstrual Reset', 'soft-systems' ),
                    'keywords'    => __( 'Depletion • Numbness • Silence', 'soft-systems' ),
                    'description' => __( 'When burnout has stripped the soil, Root Weaver medicine invites ritual rest, mineral-rich herbs, and deep listening.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Sprouting Soil', 'soft-systems' ),
                    'phase'       => __( 'Follicular Momentum', 'soft-systems' ),
                    'keywords'    => __( 'Hope • Planning • Buoyancy', 'soft-systems' ),
                    'description' => __( 'A gentle return of energy. Sprout Initiator protocols weave nutrition, breathwork, and micro wins.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Wild Bloom', 'soft-systems' ),
                    'phase'       => __( 'Ovulation Radiance', 'soft-systems' ),
                    'keywords'    => __( 'Visibility • Magnetism • Expression', 'soft-systems' ),
                    'description' => __( 'Flower Creator season amplifies voice and community. Channel the creative surge into lush, soul-led work.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Gathered Grove', 'soft-systems' ),
                    'phase'       => __( 'Luteal Stewardship', 'soft-systems' ),
                    'keywords'    => __( 'Discernment • Boundaries • Refinement', 'soft-systems' ),
                    'description' => __( 'Harvest Keeper energy clarifies priorities, tidies loose threads, and grounds projects through devotional routines.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Mycelial Richness', 'soft-systems' ),
                    'phase'       => __( 'Inter-phase Integration', 'soft-systems' ),
                    'keywords'    => __( 'Repair • Interconnection • Ancestors', 'soft-systems' ),
                    'description' => __( 'The unseen web that nourishes every cycle. Compost limiting beliefs through shadow work and somatic tending.', 'soft-systems' ),
                ),
            );
            ?>

            <div class="soil-grid">
                <?php foreach ( $soil_states as $state ) : ?>
                    <article class="soil-card">
                        <div class="soil-card-inner">
                            <p class="soil-phase"><?php echo esc_html( $state['phase'] ); ?></p>
                            <h3 class="soil-title"><?php echo esc_html( $state['title'] ); ?></h3>
                            <p class="soil-mood"><?php echo esc_html( $state['keywords'] ); ?></p>
                            <p class="soil-description"><?php echo esc_html( $state['description'] ); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Articles Section -->
    <section class="featured-articles section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php esc_html_e( 'Featured Articles', 'soft-systems' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Insights on cycle syncing, womb ecology, and holistic wellness', 'soft-systems' ); ?></p>
            </div>

            <div class="articles-grid">
                <?php
                // Query for featured posts
                $featured_args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                );

                $featured_query = new WP_Query( $featured_args );

                if ( $featured_query->have_posts() ) :
                    while ( $featured_query->have_posts() ) :
                        $featured_query->the_post();
                        ?>
                        <article class="article-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'soft-systems-card', array( 'class' => 'article-image' ) ); ?>
                                </a>
                            <?php else : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <img src="https://via.placeholder.com/600x400/9CB89B/FFFFFF?text=Soft+Systems" alt="<?php the_title_attribute(); ?>" class="article-image">
                                </a>
                            <?php endif; ?>

                            <div class="article-content">
                                <?php
                                $categories = get_the_category();
                                if ( ! empty( $categories ) ) {
                                    echo '<span class="article-category">' . esc_html( $categories[0]->name ) . '</span>';
                                }
                                ?>

                                <h3 class="article-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>

                                <div class="article-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>

                                <div class="article-meta">
                                    <?php echo esc_html( get_the_date() ); ?>
                                </div>

                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php esc_html_e( 'Read More', 'soft-systems' ); ?>
                                </a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    // Display placeholder articles if no posts exist
                    for ( $i = 1; $i <= 3; $i++ ) :
                        ?>
                        <article class="article-card">
                            <img src="https://via.placeholder.com/600x400/9CB89B/FFFFFF?text=Article+<?php echo $i; ?>" alt="Placeholder" class="article-image">
                            <div class="article-content">
                                <span class="article-category"><?php esc_html_e( 'Cycle Syncing', 'soft-systems' ); ?></span>
                                <h3 class="article-title">
                                    <a href="#"><?php echo esc_html( sprintf( __( 'Sample Article Title %d', 'soft-systems' ), $i ) ); ?></a>
                                </h3>
                                <div class="article-excerpt">
                                    <p><?php esc_html_e( 'This is a sample article excerpt. Add your first blog posts to see them displayed here on your homepage.', 'soft-systems' ); ?></p>
                                </div>
                                <div class="article-meta">
                                    <?php echo esc_html( date( 'F j, Y' ) ); ?>
                                </div>
                                <a href="#" class="read-more">
                                    <?php esc_html_e( 'Read More', 'soft-systems' ); ?>
                                </a>
                            </div>
                        </article>
                        <?php
                    endfor;
                endif;
                ?>
            </div>

            <div class="text-center mt-lg">
                <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="btn btn-secondary" style="background-color: var(--color-plum); color: var(--color-white);">
                    <?php esc_html_e( 'View All Articles', 'soft-systems' ); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Root Wounds Section -->
    <section class="root-wounds-section section-small">
        <div class="container-wide">
            <div class="section-header">
                <p class="section-eyebrow"><?php esc_html_e( 'Shadow Work', 'soft-systems' ); ?></p>
                <h2 class="section-title"><?php esc_html_e( '15 Root Wounds', 'soft-systems' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Name the pattern to re-pattern. These wounds trace the stress signatures we metabolize inside the Soft Systems method.', 'soft-systems' ); ?></p>
            </div>

            <?php
            $root_wounds = array(
                array( 'name' => __( 'Overgiving Spirals', 'soft-systems' ), 'pillar' => __( 'Self Care', 'soft-systems' ) ),
                array( 'name' => __( 'Productivity Armor', 'soft-systems' ), 'pillar' => __( 'Business', 'soft-systems' ) ),
                array( 'name' => __( 'Silenced Voice', 'soft-systems' ), 'pillar' => __( 'Breathwork', 'soft-systems' ) ),
                array( 'name' => __( 'Sacred Rage Freeze', 'soft-systems' ), 'pillar' => __( 'Movement', 'soft-systems' ) ),
                array( 'name' => __( 'Pleasure Guilt', 'soft-systems' ), 'pillar' => __( 'Meditation', 'soft-systems' ) ),
                array( 'name' => __( 'Ancestral Scarcity', 'soft-systems' ), 'pillar' => __( 'Business', 'soft-systems' ) ),
                array( 'name' => __( 'Detached Womb', 'soft-systems' ), 'pillar' => __( 'Herbal', 'soft-systems' ) ),
                array( 'name' => __( 'Inflamed Boundaries', 'soft-systems' ), 'pillar' => __( 'Nutrition', 'soft-systems' ) ),
                array( 'name' => __( 'Hyper Independence', 'soft-systems' ), 'pillar' => __( 'Self Care', 'soft-systems' ) ),
                array( 'name' => __( 'Creative Exhaustion', 'soft-systems' ), 'pillar' => __( 'Movement', 'soft-systems' ) ),
                array( 'name' => __( 'Visibility Tremors', 'soft-systems' ), 'pillar' => __( 'Breathwork', 'soft-systems' ) ),
                array( 'name' => __( 'Intuition Numbing', 'soft-systems' ), 'pillar' => __( 'Meditation', 'soft-systems' ) ),
                array( 'name' => __( 'Cycle Shame', 'soft-systems' ), 'pillar' => __( 'Herbal', 'soft-systems' ) ),
                array( 'name' => __( 'Rest Resistance', 'soft-systems' ), 'pillar' => __( 'Self Care', 'soft-systems' ) ),
                array( 'name' => __( 'Trust Erosion', 'soft-systems' ), 'pillar' => __( 'Business', 'soft-systems' ) ),
            );

            $root_wound_columns = array_chunk( $root_wounds, 5 );
            ?>

            <div class="root-wounds-wrapper">
                <?php foreach ( $root_wound_columns as $column ) : ?>
                    <ul class="root-wounds-list">
                        <?php foreach ( $column as $wound ) : ?>
                            <li class="root-wound-item">
                                <span class="root-wound-name"><?php echo esc_html( $wound['name'] ); ?></span>
                                <span class="root-wound-pillar"><?php echo esc_html( $wound['pillar'] ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Quiz CTA Section -->
    <section class="quiz-cta-section">
        <div class="container">
            <div class="quiz-cta-content">
                <h2 class="quiz-cta-title"><?php esc_html_e( 'Ready to Discover Your Archetype?', 'soft-systems' ); ?></h2>
                <p class="quiz-cta-description">
                    <?php esc_html_e( 'Take our signature quiz to uncover which Earth Archetype resonates most with you right now. Learn how to work with your unique cycle patterns and heal from burnout to deep, restorative rest.', 'soft-systems' ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/quizzes' ) ); ?>" class="btn btn-primary">
                    <?php esc_html_e( 'Take The Quiz', 'soft-systems' ); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Pillars Section -->
    <section class="pillars-section section">
        <div class="container">
            <div class="section-header">
                <p class="section-eyebrow"><?php esc_html_e( 'The Method', 'soft-systems' ); ?></p>
                <h2 class="section-title"><?php esc_html_e( '7 Pillars of Soft Systems', 'soft-systems' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'An editorial blend of ancient womb care and modern nervous system science.', 'soft-systems' ); ?></p>
            </div>

            <?php
            $pillars = array(
                array(
                    'title'       => __( 'Herbal', 'soft-systems' ),
                    'description' => __( 'Botanical allies, womb steaming, and tonics that remineralize depleted systems.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Nutrition', 'soft-systems' ),
                    'description' => __( 'Cycle-synced nourishment, blood-building meals, and rhythm-supporting rituals.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Movement', 'soft-systems' ),
                    'description' => __( 'Phase-specific somatics, fascia release, and sensual choreography.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Self Care', 'soft-systems' ),
                    'description' => __( 'Lavish rest practices, boundary work, and nervous system repair.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Breathwork', 'soft-systems' ),
                    'description' => __( 'Patterned breath journeys to metabolize emotion and awaken voice.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Meditation', 'soft-systems' ),
                    'description' => __( 'Devotional altar time and visualization for rewiring inner narratives.', 'soft-systems' ),
                ),
                array(
                    'title'       => __( 'Business', 'soft-systems' ),
                    'description' => __( 'Cycle-informed launches, regenerative scheduling, and sustainable leadership.', 'soft-systems' ),
                ),
            );
            ?>

            <div class="pillars-grid">
                <?php foreach ( $pillars as $index => $pillar ) : ?>
                    <article class="pillar-card">
                        <span class="pillar-number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
                        <h3 class="pillar-title"><?php echo esc_html( $pillar['title'] ); ?></h3>
                        <p class="pillar-description"><?php echo esc_html( $pillar['description'] ); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <div class="newsletter-container">
                <h2 class="newsletter-title"><?php esc_html_e( 'Join Our Circle', 'soft-systems' ); ?></h2>
                <p class="newsletter-description">
                    <?php esc_html_e( 'Receive cycle wisdom, wellness tips, and exclusive content delivered to your inbox', 'soft-systems' ); ?>
                </p>

                <form class="newsletter-form" method="post" action="#">
                    <input
                        type="email"
                        name="email"
                        class="newsletter-input"
                        placeholder="<?php esc_attr_e( 'Enter your email', 'soft-systems' ); ?>"
                        required
                    >
                    <button type="submit" class="newsletter-submit">
                        <?php esc_html_e( 'Subscribe', 'soft-systems' ); ?>
                    </button>
                </form>
            </div>
        </div>
    </section>

</main><!-- #primary -->

<?php
get_footer();
