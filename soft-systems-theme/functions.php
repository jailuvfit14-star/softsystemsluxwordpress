<?php
/**
 * Soft Systems Theme Functions
 *
 * @package Soft_Systems
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Theme Setup
 */
function soft_systems_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 1200, 675, true );

    // Add additional image sizes
    add_image_size( 'soft-systems-featured', 1200, 675, true );
    add_image_size( 'soft-systems-archive', 800, 450, true );
    add_image_size( 'soft-systems-card', 600, 400, true );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'soft-systems' ),
        'footer'  => __( 'Footer Menu', 'soft-systems' ),
    ) );

    // Switch default core markup to output valid HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Add theme support for selective refresh for widgets
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for editor styles
    add_theme_support( 'editor-styles' );

    // Add support for responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Add support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
}
add_action( 'after_setup_theme', 'soft_systems_setup' );

/**
 * Set the content width in pixels
 */
function soft_systems_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'soft_systems_content_width', 800 );
}
add_action( 'after_setup_theme', 'soft_systems_content_width', 0 );

/**
 * Enqueue scripts and styles
 */
function soft_systems_scripts() {
    // Main stylesheet
    wp_enqueue_style( 'soft-systems-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Google Fonts are loaded via @import in style.css

    // Main JavaScript
    wp_enqueue_script( 'soft-systems-main', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'soft_systems_scripts' );

/**
 * Register Custom Post Type: Quizzes
 */
function soft_systems_register_quiz_post_type() {
    $labels = array(
        'name'                  => _x( 'Quizzes', 'Post Type General Name', 'soft-systems' ),
        'singular_name'         => _x( 'Quiz', 'Post Type Singular Name', 'soft-systems' ),
        'menu_name'             => __( 'Quizzes', 'soft-systems' ),
        'name_admin_bar'        => __( 'Quiz', 'soft-systems' ),
        'archives'              => __( 'Quiz Archives', 'soft-systems' ),
        'attributes'            => __( 'Quiz Attributes', 'soft-systems' ),
        'parent_item_colon'     => __( 'Parent Quiz:', 'soft-systems' ),
        'all_items'             => __( 'All Quizzes', 'soft-systems' ),
        'add_new_item'          => __( 'Add New Quiz', 'soft-systems' ),
        'add_new'               => __( 'Add New', 'soft-systems' ),
        'new_item'              => __( 'New Quiz', 'soft-systems' ),
        'edit_item'             => __( 'Edit Quiz', 'soft-systems' ),
        'update_item'           => __( 'Update Quiz', 'soft-systems' ),
        'view_item'             => __( 'View Quiz', 'soft-systems' ),
        'view_items'            => __( 'View Quizzes', 'soft-systems' ),
        'search_items'          => __( 'Search Quiz', 'soft-systems' ),
        'not_found'             => __( 'Not found', 'soft-systems' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'soft-systems' ),
        'featured_image'        => __( 'Featured Image', 'soft-systems' ),
        'set_featured_image'    => __( 'Set featured image', 'soft-systems' ),
        'remove_featured_image' => __( 'Remove featured image', 'soft-systems' ),
        'use_featured_image'    => __( 'Use as featured image', 'soft-systems' ),
        'insert_into_item'      => __( 'Insert into quiz', 'soft-systems' ),
        'uploaded_to_this_item' => __( 'Uploaded to this quiz', 'soft-systems' ),
        'items_list'            => __( 'Quizzes list', 'soft-systems' ),
        'items_list_navigation' => __( 'Quizzes list navigation', 'soft-systems' ),
        'filter_items_list'     => __( 'Filter quizzes list', 'soft-systems' ),
    );

    $args = array(
        'label'                 => __( 'Quiz', 'soft-systems' ),
        'description'           => __( 'Quizzes for discovering your archetype and cycle phase', 'soft-systems' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'taxonomies'            => array( 'phase' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-forms',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );

    register_post_type( 'quiz', $args );
}
add_action( 'init', 'soft_systems_register_quiz_post_type', 0 );

/**
 * Register Custom Taxonomy: Phase
 */
function soft_systems_register_phase_taxonomy() {
    $labels = array(
        'name'                       => _x( 'Phases', 'Taxonomy General Name', 'soft-systems' ),
        'singular_name'              => _x( 'Phase', 'Taxonomy Singular Name', 'soft-systems' ),
        'menu_name'                  => __( 'Phases', 'soft-systems' ),
        'all_items'                  => __( 'All Phases', 'soft-systems' ),
        'parent_item'                => __( 'Parent Phase', 'soft-systems' ),
        'parent_item_colon'          => __( 'Parent Phase:', 'soft-systems' ),
        'new_item_name'              => __( 'New Phase Name', 'soft-systems' ),
        'add_new_item'               => __( 'Add New Phase', 'soft-systems' ),
        'edit_item'                  => __( 'Edit Phase', 'soft-systems' ),
        'update_item'                => __( 'Update Phase', 'soft-systems' ),
        'view_item'                  => __( 'View Phase', 'soft-systems' ),
        'separate_items_with_commas' => __( 'Separate phases with commas', 'soft-systems' ),
        'add_or_remove_items'        => __( 'Add or remove phases', 'soft-systems' ),
        'choose_from_most_used'      => __( 'Choose from the most used', 'soft-systems' ),
        'popular_items'              => __( 'Popular Phases', 'soft-systems' ),
        'search_items'               => __( 'Search Phases', 'soft-systems' ),
        'not_found'                  => __( 'Not Found', 'soft-systems' ),
        'no_terms'                   => __( 'No phases', 'soft-systems' ),
        'items_list'                 => __( 'Phases list', 'soft-systems' ),
        'items_list_navigation'      => __( 'Phases list navigation', 'soft-systems' ),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
    );

    register_taxonomy( 'phase', array( 'post', 'quiz' ), $args );
}
add_action( 'init', 'soft_systems_register_phase_taxonomy', 0 );

/**
 * Add default Phase taxonomy terms
 */
function soft_systems_add_default_phases() {
    // Check if phases already exist
    if ( ! term_exists( 'Menstrual', 'phase' ) ) {
        wp_insert_term(
            'Menstrual',
            'phase',
            array(
                'description' => 'Root Weaver phase - Time of rest, reflection, and renewal.',
                'slug'        => 'menstrual',
            )
        );
    }

    if ( ! term_exists( 'Follicular', 'phase' ) ) {
        wp_insert_term(
            'Follicular',
            'phase',
            array(
                'description' => 'Sprout Initiator phase - Time of new beginnings and fresh energy.',
                'slug'        => 'follicular',
            )
        );
    }

    if ( ! term_exists( 'Ovulation', 'phase' ) ) {
        wp_insert_term(
            'Ovulation',
            'phase',
            array(
                'description' => 'Flower Creator phase - Time of peak energy and creativity.',
                'slug'        => 'ovulation',
            )
        );
    }

    if ( ! term_exists( 'Luteal', 'phase' ) ) {
        wp_insert_term(
            'Luteal',
            'phase',
            array(
                'description' => 'Harvest Keeper phase - Time of completion and refinement.',
                'slug'        => 'luteal',
            )
        );
    }
}
add_action( 'init', 'soft_systems_add_default_phases' );

/**
 * Customize excerpt length
 */
function soft_systems_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'soft_systems_excerpt_length', 999 );

/**
 * Customize excerpt more string
 */
function soft_systems_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'soft_systems_excerpt_more' );

/**
 * Add custom body classes
 */
function soft_systems_body_classes( $classes ) {
    // Add class if sidebar is active
    if ( ! is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }

    // Add class for page template
    if ( is_page_template() ) {
        $classes[] = 'page-template';
    }

    return $classes;
}
add_filter( 'body_class', 'soft_systems_body_classes' );

/**
 * Register widget areas
 */
function soft_systems_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'soft-systems' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here to appear in your sidebar.', 'soft-systems' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer 1', 'soft-systems' ),
        'id'            => 'footer-1',
        'description'   => __( 'Add widgets here to appear in your footer.', 'soft-systems' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer 2', 'soft-systems' ),
        'id'            => 'footer-2',
        'description'   => __( 'Add widgets here to appear in your footer.', 'soft-systems' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer 3', 'soft-systems' ),
        'id'            => 'footer-3',
        'description'   => __( 'Add widgets here to appear in your footer.', 'soft-systems' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'soft_systems_widgets_init' );

/**
 * Get phase color based on phase name
 */
function soft_systems_get_phase_color( $phase_slug ) {
    $colors = array(
        'menstrual'  => '#4A2040',
        'follicular' => '#9CB89B',
        'ovulation'  => '#D4A857',
        'luteal'     => '#D4A5A5',
    );

    return isset( $colors[ $phase_slug ] ) ? $colors[ $phase_slug ] : '#4A2040';
}

/**
 * Get phase icon based on phase name
 */
function soft_systems_get_phase_icon( $phase_slug ) {
    $icons = array(
        'menstrual'  => '🌑',
        'follicular' => '🌱',
        'ovulation'  => '🌸',
        'luteal'     => '🍂',
    );

    return isset( $icons[ $phase_slug ] ) ? $icons[ $phase_slug ] : '○';
}

/**
 * Enable preview support for posts and pages
 */
function soft_systems_enable_preview( $query ) {
    if ( ! is_admin() && $query->is_main_query() && isset( $_GET['preview'] ) && $_GET['preview'] === 'true' ) {
        $query->set( 'post_status', array( 'publish', 'draft', 'pending', 'future' ) );
    }
    return $query;
}
add_action( 'pre_get_posts', 'soft_systems_enable_preview' );

/**
 * Show the latest revision for preview
 */
function soft_systems_preview_filter( $null, $post_id ) {
    if ( isset( $_GET['preview'] ) && $_GET['preview'] === 'true' && current_user_can( 'edit_post', $post_id ) ) {
        $preview = wp_get_post_autosave( $post_id );
        if ( is_object( $preview ) ) {
            return $preview;
        }
    }
    return $null;
}
add_filter( 'the_preview', 'soft_systems_preview_filter', 10, 2 );

/**
 * Custom template tags for this theme
 */

/**
 * Prints HTML with meta information for the current post-date/time and author.
 */
function soft_systems_posted_on() {
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

    $time_string = sprintf( $time_string,
        esc_attr( get_the_date( DATE_W3C ) ),
        esc_html( get_the_date() )
    );

    $posted_on = sprintf(
        /* translators: %s: post date. */
        esc_html_x( '%s', 'post date', 'soft-systems' ),
        '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
    );

    $byline = sprintf(
        /* translators: %s: post author. */
        esc_html_x( 'by %s', 'post author', 'soft-systems' ),
        '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
    );

    echo '<span class="posted-on">' . $posted_on . '</span><span class="byline"> ' . $byline . '</span>';
}

/**
 * Display navigation to next/previous post
 */
function soft_systems_post_navigation() {
    the_post_navigation( array(
        'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'soft-systems' ) . '</span> <span class="nav-title">%title</span>',
        'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'soft-systems' ) . '</span> <span class="nav-title">%title</span>',
    ) );
}
