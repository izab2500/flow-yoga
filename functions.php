
<?php
/**
 * Theme functions and definitions.
 *
 * @package FlowYoga
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Set up theme features.
 */
function flow_yoga_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'flow-yoga' ),
        )
    );
}
add_action( 'after_setup_theme', 'flow_yoga_setup' );


/**
 * Enqueue theme styles and scripts.
 */
function flow_yoga_enqueue_assets() {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'flow-yoga-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=DM+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'flow-yoga-main',
        get_theme_file_uri( '/assets/css/main.css' ),
        array( 'flow-yoga-fonts' ),
        $theme_version
    );

    wp_enqueue_script(
        'flow-yoga-main',
        get_theme_file_uri( '/assets/js/main.js' ),
        array(),
        $theme_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'flow_yoga_enqueue_assets' );


/**
 * Add event date field to posts.
 */
function flow_yoga_add_event_date_meta_box() {
    add_meta_box(
        'flow_yoga_event_date',
        __( 'Evenemangsdatum', 'flow-yoga' ),
        'flow_yoga_render_event_date_meta_box',
        'post',
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'flow_yoga_add_event_date_meta_box' );


/**
 * Render event date field.
 */
function flow_yoga_render_event_date_meta_box( $post ) {
    $event_date = get_post_meta( $post->ID, '_flow_yoga_event_date', true );

    wp_nonce_field(
        'flow_yoga_save_event_date',
        'flow_yoga_event_date_nonce'
    );
    ?>

    <label for="flow_yoga_event_date">
        Välj datum för evenemanget:
    </label>

    <input
        type="date"
        id="flow_yoga_event_date"
        name="flow_yoga_event_date"
        value="<?php echo esc_attr( $event_date ); ?>"
        style="width: 100%; margin-top: 8px;"
    >

    <?php
}


/**
 * Save event date field.
 */
function flow_yoga_save_event_date( $post_id ) {
    if (
        ! isset( $_POST['flow_yoga_event_date_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST['flow_yoga_event_date_nonce'] ) ),
            'flow_yoga_save_event_date'
        )
    ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['flow_yoga_event_date'] ) ) {
        $event_date = sanitize_text_field(
            wp_unslash( $_POST['flow_yoga_event_date'] )
        );

        if ( empty( $event_date ) ) {
            delete_post_meta( $post_id, '_flow_yoga_event_date' );
            return;
        }

        $date_parts = explode( '-', $event_date );

        if (
            count( $date_parts ) === 3 &&
            checkdate(
                (int) $date_parts[1],
                (int) $date_parts[2],
                (int) $date_parts[0]
            ) &&
            preg_match( '/^\d{4}-\d{2}-\d{2}$/', $event_date )
        ) {
            update_post_meta(
                $post_id,
                '_flow_yoga_event_date',
                $event_date
            );
        }
    }
}
add_action( 'save_post_post', 'flow_yoga_save_event_date' );


/**
 * Redirect WooCommerce return-to-shop link to Flow Yoga webshop.
 */
function flow_yoga_return_to_shop_url() {
    return home_url( '/webbshop/' );
}
add_filter( 'woocommerce_return_to_shop_redirect', 'flow_yoga_return_to_shop_url' );

/**
 * Add Flow Yoga favicon.
 */
function flow_yoga_add_favicon() {
    $favicon_url = get_theme_file_uri( '/assets/images/flow-yoga-favicon.png' );
    ?>

    <link rel="icon" type="image/png" href="<?php echo esc_url( $favicon_url ); ?>" sizes="512x512">

    <?php
}
add_action( 'wp_head', 'flow_yoga_add_favicon' );