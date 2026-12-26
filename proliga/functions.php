<?php
add_action('after_setup_theme',function(){add_theme_support('woocommerce');add_theme_support('title-tag');add_theme_support('custom-logo');add_theme_support('post-thumbnails');register_nav_menu('top','Menu');});
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('proliga',get_stylesheet_uri());},99);
