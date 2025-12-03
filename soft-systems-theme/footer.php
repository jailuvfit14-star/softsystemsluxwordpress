<?php
/**
 * The footer for Soft Systems theme
 *
 * @package Soft_Systems
 */
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-content">
                <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                    <div class="footer-section">
                        <?php dynamic_sidebar( 'footer-1' ); ?>
                    </div>
                <?php else : ?>
                    <div class="footer-section">
                        <h3><?php esc_html_e( 'About Soft Systems', 'soft-systems' ); ?></h3>
                        <p><?php esc_html_e( 'Teaching women to work with their menstrual cycles, heal shadow wounds, and go from burnout to rest through the wisdom of the 4 Earth Archetypes.', 'soft-systems' ); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                    <div class="footer-section">
                        <?php dynamic_sidebar( 'footer-2' ); ?>
                    </div>
                <?php else : ?>
                    <div class="footer-section">
                        <h3><?php esc_html_e( 'Quick Links', 'soft-systems' ); ?></h3>
                        <ul>
                            <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About', 'soft-systems' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Blog', 'soft-systems' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/quizzes' ) ); ?>"><?php esc_html_e( 'Quizzes', 'soft-systems' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'soft-systems' ); ?></a></li>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                    <div class="footer-section">
                        <?php dynamic_sidebar( 'footer-3' ); ?>
                    </div>
                <?php else : ?>
                    <div class="footer-section">
                        <h3><?php esc_html_e( 'The 7 Pillars', 'soft-systems' ); ?></h3>
                        <ul>
                            <li><?php esc_html_e( 'Herbal', 'soft-systems' ); ?></li>
                            <li><?php esc_html_e( 'Nutrition', 'soft-systems' ); ?></li>
                            <li><?php esc_html_e( 'Movement', 'soft-systems' ); ?></li>
                            <li><?php esc_html_e( 'Self Care', 'soft-systems' ); ?></li>
                            <li><?php esc_html_e( 'Breathwork', 'soft-systems' ); ?></li>
                            <li><?php esc_html_e( 'Meditation', 'soft-systems' ); ?></li>
                            <li><?php esc_html_e( 'Business', 'soft-systems' ); ?></li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div><!-- .footer-content -->

            <div class="footer-bottom">
                <div class="social-links">
                    <a href="#" aria-label="<?php esc_attr_e( 'Instagram', 'soft-systems' ); ?>">📷</a>
                    <a href="#" aria-label="<?php esc_attr_e( 'Facebook', 'soft-systems' ); ?>">f</a>
                    <a href="#" aria-label="<?php esc_attr_e( 'Pinterest', 'soft-systems' ); ?>">P</a>
                    <a href="#" aria-label="<?php esc_attr_e( 'Email', 'soft-systems' ); ?>">✉</a>
                </div>
                <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'soft-systems' ); ?></p>
            </div><!-- .footer-bottom -->
        </div><!-- .container -->
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
