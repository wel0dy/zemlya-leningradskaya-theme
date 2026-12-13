<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
<link rel="stylesheet" href="<?php echo esc_url(get_stylesheet_uri()); ?>">
</head>
<body <?php body_class(); ?>>
<header class="site-header">
    <div class="container">
        <a href="<?php echo esc_url(home_url('/')); ?>">Земля Ленинградская</a>
        <div style="font-size:13px;opacity:.9">Цифровой каталог игры-лото • 72 объекта наследия</div>
    </div>
</header>
<main class="container">
