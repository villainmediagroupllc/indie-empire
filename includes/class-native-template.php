<?php
if (!defined('ABSPATH')) exit;
/** Development-only bridge: retain classic rendering, use the theme page canvas for block themes. */
final class Indie_Empire_Native_Template {
    public static function begin() { ob_start(); }
    private static function count_content($blocks) {
        $count=0;
        foreach ($blocks as $block) {
            if (($block['blockName'] ?? '') === 'core/post-content') $count++;
            $count+=self::count_content($block['innerBlocks'] ?? []);
        }
        return $count;
    }
    /** Use Elementor's own frontend enqueue lifecycle on native public routes.
     * Do not manufacture localized configuration or enqueue editor assets by hand. */
    public static function builder_assets() {
        if (!is_user_logged_in() || is_admin() || is_admin_bar_showing() || !Indie_Empire_Player::enabled() || !Indie_Empire_Modules::is_enabled('Player') || !did_action('elementor/loaded') || !class_exists('\Elementor\Plugin')) return;
        $frontend=\Elementor\Plugin::$instance->frontend ?? null;
        if (!$frontend || !is_callable([$frontend,'enqueue_scripts']) || !is_callable([$frontend,'enqueue_styles'])) return;
        if (!wp_script_is('elementor-frontend','enqueued')) $frontend->enqueue_scripts();
        if (!wp_style_is('elementor-frontend','enqueued')) $frontend->enqueue_styles();
        // The common application is separate from the frontend renderer. Use
        // only its public enqueue methods when exposed by the installed version.
        // Never construct localized settings or bypass Elementor permissions.
        if (!current_user_can('edit_posts')) return;
        $common=\Elementor\Plugin::$instance->common ?? null;
        if (!$common) return;
        if (!wp_script_is('elementor-common','enqueued') && is_callable([$common,'enqueue_scripts'])) $common->enqueue_scripts();
        if (!wp_style_is('elementor-common','enqueued') && is_callable([$common,'enqueue_styles'])) $common->enqueue_styles();

    }
    public static function finish() {
        add_action('wp_enqueue_scripts',[self::class,'builder_assets'],90);
        $html=ob_get_clean();
        if (function_exists('wp_is_block_theme') && wp_is_block_theme() && function_exists('locate_block_template')) {
            global $_wp_current_template_content, $_wp_current_template_id;
            $previous_content=$_wp_current_template_content;
            $previous_id=$_wp_current_template_id;
            $canvas=locate_block_template('', 'page', ['page.php','index.php']);
            if ($canvas && basename($canvas)==='template-canvas.php' && is_readable($canvas) && is_string($_wp_current_template_content) && self::count_content(parse_blocks($_wp_current_template_content))===1) {
                // Existing renderers already supply a main; use a div inside the theme main.
                $html=preg_replace('/^<main(?=[\s>])/', '<div', $html, 1);
                $html=preg_replace('/<\/main>\s*$/', '</div>', $html, 1);
                $used=false;
                $replace=static function($pre,$block) use ($html,&$used) {
                    if (!$used && ($block['blockName'] ?? '')==='core/post-content') { $used=true; return $html; }
                    return $pre;
                };
                add_filter('pre_render_block',$replace,PHP_INT_MAX,2);
                include $canvas;
                remove_filter('pre_render_block',$replace,PHP_INT_MAX);
                exit;
            }
            // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Restore WordPress core template global after unsuccessful canvas selection.
            $_wp_current_template_content=$previous_content;
            // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Restore WordPress core template global after unsuccessful canvas selection.
            $_wp_current_template_id=$previous_id;
        }
        get_header();
        echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- Existing contextually escaped internal route output.
        get_footer();
        exit;
    }
}
