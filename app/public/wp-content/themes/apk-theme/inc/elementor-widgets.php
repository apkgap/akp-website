<?php

/**
 * Register Custom Elementor Widgets
 *
 * @package apk_theme
 */

if (!defined('ABSPATH')) exit;

function apk_theme_register_elementor_widgets()
{
    if (!did_action('elementor/loaded')) return;

    // Register custom category
    \Elementor\Plugin::$instance->elements_manager->add_category(
        'apk-theme-elements',
        ['title' => __('APK Theme Elements', 'apk-theme'), 'icon' => 'ri-plug-line']
    );

    // CSS styles are now registered in the apk-theme-elements plugin.
}
add_action('elementor/widgets/register', 'apk_theme_register_elementor_widgets');

