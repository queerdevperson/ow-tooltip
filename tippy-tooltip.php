<?php
/**
 * Plugin Name: Tippy Tooltip
 * Description: Creates a shortcode for a tooltip using Tippy.js.
 * Version: 1.0
 * Author: Your Name
 */

// Add shortcode handler
add_shortcode('tippy_tooltip', 'tippy_tooltip_shortcode');

// Enqueue Tippy.js script and styles
function tippy_enqueue_scripts() {
    wp_enqueue_script('tippy-js', 'https://unpkg.com/@popperjs/core@2.11.6/dist/umd/popper.min.js', array('jquery'), '2.11.6', true);
    wp_enqueue_script('tippy-js', 'https://unpkg.com/tippy.js@6.3.1/dist/tippy-bundle.umd.min.js', array('jquery'), '6.3.1', true);
    wp_enqueue_style('tippy-css', 'https://unpkg.com/tippy.js@6.3.1/dist/tippy.css', array(), '6.3.1');
}
add_action('wp_enqueue_scripts', 'tippy_enqueue_scripts');

// Shortcode handler
function tippy_tooltip_shortcode($atts, $content = null) {
    // Extract shortcode attributes
    $atts = shortcode_atts(
        array(
            'content' => $content,
        ),
        $atts,
        'tippy_tooltip'
    );

    // Output the tooltip with Tippy.js
    ob_start();
    ?>
    <span class="tippy-tooltip" title="<?php echo esc_attr($atts['content']); ?>">
        <?php echo $content; ?>
    </span>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            tippy('.tippy-tooltip');
        });
    </script>
    <?php
    return ob_get_clean();
}
