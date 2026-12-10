<?php
/**
 * CMR Spotlight Shortcode
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Shared Spotlight logo definitions used by both the WP Admin page and the shortcode.
 */
function cmr_get_spotlight_logo_configs() {
    return array(
        'toi' => array(
            'label'       => 'Times of India',
            'class'       => 'r1-c4',
            'style'       => 'max-height:50px;',
            'default_src' => 'data:image/png;base64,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',
        ),
        'cnbc' => array(
            'label'       => 'CNBC',
            'class'       => 'r1-c5',
            'style'       => 'max-height:50px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/CNBC_logo.svg?width=320',
        ),
        'ndtv' => array(
            'label'       => 'NDTV',
            'class'       => 'r2-c1',
            'style'       => 'max-height:60px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/NDTV_logo.svg?width=320',
        ),
        'abp_news' => array(
            'label'       => 'ABP News',
            'class'       => 'r2-c2',
            'style'       => 'max-height:60px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/ABP_News_logo.svg?width=320',
        ),
        'bbc_news' => array(
            'label'       => 'BBC News',
            'class'       => 'r2-c3',
            'style'       => 'max-height:40px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/BBC_News_2019.svg?width=320',
        ),
        'aaj_tak' => array(
            'label'       => 'Aaj Tak',
            'class'       => 'r2-c4',
            'style'       => 'max-height:60px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/Aaj_tak_logo.png?width=320',
        ),
        'cnn' => array(
            'label'       => 'CNN',
            'class'       => 'r2-c5',
            'style'       => 'max-height:45px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/CNN.svg?width=320',
        ),
        'india_today' => array(
            'label'       => 'India Today',
            'class'       => 'r2-c6',
            'style'       => 'max-height:45px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/India_Today_logo.png?width=320',
        ),
        'zee_news' => array(
            'label'       => 'Zee News',
            'class'       => 'r3-c2',
            'style'       => 'max-height:45px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/Zee_News_Logo_2025.svg?width=320',
        ),
        'republic_bharat' => array(
            'label'       => 'Republic Bharat',
            'class'       => 'r3-c3',
            'style'       => 'max-height:60px;',
            'default_src' => 'https://en.wikipedia.org/wiki/Special:FilePath/Republic_Bharat_Logo.jpg?width=320',
        ),
    );
}

/**
 * Add "Spotlight" menu item in WP Dashboard so logos can be uploaded/changed via Media Library.
 */
add_action( 'admin_menu', 'cmr_spotlight_register_admin_menu' );
function cmr_spotlight_register_admin_menu() {
    add_menu_page(
        'Spotlight Logos',
        'Spotlight',
        'manage_options',
        'cmr-spotlight',
        'cmr_spotlight_admin_page_html',
        'dashicons-images-alt2',
        31
    );
}

add_action( 'admin_enqueue_scripts', 'cmr_spotlight_admin_enqueue_media' );
function cmr_spotlight_admin_enqueue_media( $hook ) {
    if ( $hook !== 'toplevel_page_cmr-spotlight' ) {
        return;
    }
    wp_enqueue_media();
}

function cmr_spotlight_admin_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $configs = cmr_get_spotlight_logo_configs();
    $saved   = get_option( 'cmr_spotlight_logos', array() );
    if ( ! is_array( $saved ) ) {
        $saved = array();
    }

    if ( isset( $_POST['cmr_spotlight_save'] ) && check_admin_referer( 'cmr_spotlight_save_action', 'cmr_spotlight_nonce' ) ) {
        $new_values = array();
        $posted     = isset( $_POST['cmr_spotlight_logos'] ) && is_array( $_POST['cmr_spotlight_logos'] ) ? $_POST['cmr_spotlight_logos'] : array();
        foreach ( $configs as $key => $cfg ) {
            $val = isset( $posted[ $key ] ) ? trim( wp_unslash( $posted[ $key ] ) ) : '';
            if ( $val !== '' ) {
                $new_values[ $key ] = esc_url_raw( $val );
            }
        }
        update_option( 'cmr_spotlight_logos', $new_values );
        $saved = $new_values;
        echo '<div class="notice notice-success is-dismissible"><p>Spotlight logos updated successfully.</p></div>';
    }
    ?>
    <div class="wrap">
        <h1>CMR in the Spotlight — Logos</h1>
        <p>Upload or choose images from the Media Library for each logo slot. Leave a field blank to use the default logo.</p>
        <form method="post">
            <?php wp_nonce_field( 'cmr_spotlight_save_action', 'cmr_spotlight_nonce' ); ?>
            <table class="form-table" role="presentation">
                <tbody>
                    <?php foreach ( $configs as $key => $cfg ) :
                        $current_url = ! empty( $saved[ $key ] ) ? $saved[ $key ] : '';
                        $preview_url = $current_url !== '' ? $current_url : $cfg['default_src'];
                    ?>
                    <tr>
                        <th scope="row">
                            <label for="cmr_spotlight_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $cfg['label'] ); ?></label>
                        </th>
                        <td>
                            <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                                <div style="width:120px;height:64px;border:1px solid #dcdcde;background:#fff;display:flex;align-items:center;justify-content:center;padding:6px;border-radius:4px;">
                                    <img class="cmr-spotlight-preview" data-default="<?php echo esc_attr( $cfg['default_src'] ); ?>" src="<?php echo esc_attr( $preview_url ); ?>" alt="<?php echo esc_attr( $cfg['label'] ); ?>" style="max-width:100%;max-height:100%;object-fit:contain;">
                                </div>
                                <input type="url" class="regular-text cmr-spotlight-url" id="cmr_spotlight_<?php echo esc_attr( $key ); ?>" name="cmr_spotlight_logos[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $current_url ); ?>" placeholder="Default logo active">
                                <button type="button" class="button cmr-spotlight-upload-btn">Upload / Select Image</button>
                                <button type="button" class="button cmr-spotlight-reset-btn">Reset</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php submit_button( 'Save Spotlight Logos', 'primary', 'cmr_spotlight_save' ); ?>
        </form>
    </div>
    <script>
    jQuery(function($) {
        $(document).on('click', '.cmr-spotlight-upload-btn', function(e) {
            e.preventDefault();
            var row = $(this).closest('td');
            var input = row.find('.cmr-spotlight-url');
            var preview = row.find('.cmr-spotlight-preview');
            var frame = wp.media({
                title: 'Select Spotlight Logo',
                button: { text: 'Use this image' },
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                if (attachment && attachment.url) {
                    input.val(attachment.url);
                    preview.attr('src', attachment.url);
                }
            });
            frame.open();
        });
        $(document).on('click', '.cmr-spotlight-reset-btn', function(e) {
            e.preventDefault();
            var row = $(this).closest('td');
            var input = row.find('.cmr-spotlight-url');
            var preview = row.find('.cmr-spotlight-preview');
            input.val('');
            preview.attr('src', preview.data('default'));
        });
    });
    </script>
    <?php
}

add_shortcode( 'cmr_spotlight', 'cmr_render_spotlight_shortcode' );

function cmr_render_spotlight_shortcode( $atts ) {
    // Enqueue styles
    wp_enqueue_style( 'cmr-spotlight-style', get_template_directory_uri() . '/assets/css/cmr-spotlight.css', array(), time() );

    $configs = cmr_get_spotlight_logo_configs();
    $saved   = get_option( 'cmr_spotlight_logos', array() );
    if ( ! is_array( $saved ) ) {
        $saved = array();
    }

    ob_start();
    ?>
    <div class="cmr-spotlight-wrapper">
        <div class="cmr-spotlight-grid">
            
            <!-- Title -->
            <div class="cmr-spotlight-title-cell">
                <h2>CMR in the Spotlight</h2>
            </div>

            <?php foreach ( $configs as $key => $cfg ) :
                $src = ! empty( $saved[ $key ] ) ? $saved[ $key ] : $cfg['default_src'];
            ?>
                <div class="cmr-spotlight-cell <?php echo esc_attr( $cfg['class'] ); ?>">
                    <img src="<?php echo esc_attr( $src ); ?>" alt="<?php echo esc_attr( $cfg['label'] ); ?>" style="<?php echo esc_attr( $cfg['style'] ); ?>" loading="lazy" decoding="async">
                </div>
            <?php endforeach; ?>

        </div>
    </div>
    <?php
    return ob_get_clean();
}
