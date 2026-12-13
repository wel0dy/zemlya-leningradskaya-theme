<?php
add_action('init', function () {
    register_post_type('heritage_object', [
        'labels' => ['name' => 'Объекты наследия', 'singular_name' => 'Объект наследия'],
        'public' => true, 'has_archive' => true, 'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'object'],
    ]);
    register_taxonomy('heritage_block', 'heritage_object', ['label' => 'Блоки лото', 'hierarchical' => true]);
    register_taxonomy('heritage_district', 'heritage_object', ['label' => 'Районы ЛО', 'hierarchical' => true]);
});

add_action('add_meta_boxes', function () {
    add_meta_box('heritage_details', 'Параметры объекта лото', function ($post) {
        wp_nonce_field('save_h_meta', 'h_nonce');
        $num = get_post_meta($post->ID, '_lotto_number', true);
        $coords = get_post_meta($post->ID, '_map_coords', true);
        $src = get_post_meta($post->ID, '_object_sources', true);
        echo '<p>Номер (1-72): <input type="number" name="lotto_number" value="' . esc_attr($num) . '"></p>';
        echo '<p>Координаты: <input type="text" name="map_coords" value="' . esc_attr($coords) . '"></p>';
        echo '<p>Источники:<br><textarea name="object_sources" rows="3" style="width:100%">' . esc_textarea($src) . '</textarea></p>';
    }, 'heritage_object');
});

add_action('save_post_heritage_object', function ($id) {
    if (!isset($_POST['h_nonce']) || !wp_verify_nonce($_POST['h_nonce'], 'save_h_meta')) return;
    if (isset($_POST['lotto_number'])) update_post_meta($id, '_lotto_number', absint($_POST['lotto_number']));
    if (isset($_POST['map_coords'])) update_post_meta($id, '_map_coords', sanitize_text_field($_POST['map_coords']));
    if (isset($_POST['object_sources'])) update_post_meta($id, '_object_sources', sanitize_textarea_field($_POST['object_sources']));
});

add_action('after_switch_theme', function () {
    if (get_posts(['post_type' => 'heritage_object', 'numberposts' => 1])) return;
    $blocks = ['Архитектура и крепости', 'Природные памятники', 'Усадьбы и парки', 'Военная история', 'Духовное наследие', 'Музеи и ремёсла'];
    $districts = ['Выборгский район', 'Гатчинский район', 'Всеволожский район', 'Приозерский район', 'Тихвинский район', 'Волховский район'];
    $names = ['Выборгский замок', 'Парк Монрепо', 'Большой Гатчинский дворец', 'Крепость Орешек', 'Крепость Корела', 'Староладожская крепость'];
    for ($i = 1; $i <= 72; $i++) {
        $title = $names[($i - 1) % 6] . ' (Объект №' . $i . ')';
        $b = $blocks[($i - 1) % 6];
        $d = $districts[($i - 1) % 6];
        $pid = wp_insert_post([
            'post_title' => $title, 'post_status' => 'publish', 'post_type' => 'heritage_object',
            'post_content' => "Историческая справка об объекте «{$title}» ({$d}). Включён в игру-лото к 100-летию Ленинградской области."
        ]);
        wp_set_object_terms($pid, $b, 'heritage_block');
        wp_set_object_terms($pid, $d, 'heritage_district');
        update_post_meta($pid, '_lotto_number', $i);
        update_post_meta($pid, '_map_coords', number_format(59.5 + $i * 0.01, 4, '.', '') . ', ' . number_format(29.8 + $i * 0.02, 4, '.', ''));
        update_post_meta($pid, '_object_sources', "Реестр ОКН Ленинградской области\nАрхив музея ({$d})");
    }
    flush_rewrite_rules();
});
