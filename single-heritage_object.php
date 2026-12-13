<?php get_header(); while (have_posts()): the_post();
    $num = (int) get_post_meta(get_the_ID(), '_lotto_number', true);
    $coords = get_post_meta(get_the_ID(), '_map_coords', true) ?: '59.9386, 30.3141';
    $sources = get_post_meta(get_the_ID(), '_object_sources', true);
    $tb = wp_get_post_terms(get_the_ID(), 'heritage_block', ['fields' => 'names']);
    $td = wp_get_post_terms(get_the_ID(), 'heritage_district', ['fields' => 'names']);
    $prev = get_posts(['post_type' => 'heritage_object', 'meta_key' => '_lotto_number', 'meta_value' => $num - 1, 'numberposts' => 1]);
    $next = get_posts(['post_type' => 'heritage_object', 'meta_key' => '_lotto_number', 'meta_value' => $num + 1, 'numberposts' => 1]);
?>
<article class="object-single">
    <p style="margin-bottom:12px"><a href="<?php echo esc_url(home_url('/')); ?>">← В каталог</a></p>
    <div>
        <span class="badge">№ <?php echo esc_html($num); ?></span>
        <span class="badge"><?php echo esc_html($tb[0] ?? ''); ?></span>
        <span class="badge"><?php echo esc_html($td[0] ?? ''); ?></span>
    </div>
    <h1 style="margin:12px 0"><?php echo esc_html(get_the_title()); ?></h1>
    <div class="section-block"><div class="gallery-placeholder">Иллюстрация объекта №<?php echo esc_html($num); ?></div></div>
    <div class="section-block"><h3>Историческая справка</h3><?php echo wp_kses_post(wpautop(get_the_content())); ?></div>
    <div class="section-block"><h3>Мини-карта (<?php echo esc_html($coords); ?>)</h3><div id="mini-map"></div></div>
    <div class="section-block"><h3>Источники</h3><pre style="font-family:inherit;white-space:pre-wrap"><?php echo esc_html($sources); ?></pre></div>
    <div class="object-nav">
        <div><?php if ($prev): ?><a href="<?php echo esc_url(get_permalink($prev[0]->ID)); ?>" class="btn btn-reset">← Пред.</a><?php endif; ?></div>
        <div><button type="button" class="btn" onclick="navigator.clipboard.writeText(location.href);this.textContent='Скопировано!'">Поделиться</button></div>
        <div><?php if ($next): ?><a href="<?php echo esc_url(get_permalink($next[0]->ID)); ?>" class="btn btn-reset">След. →</a><?php endif; ?></div>
    </div>
</article>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const c = <?php echo wp_json_encode($coords); ?>.split(',').map(Number);
    const m = L.map('mini-map').setView([c[0]||59.93, c[1]||30.31], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(m);
    L.marker([c[0]||59.93, c[1]||30.31]).addTo(m);
</script>
<?php endwhile; get_footer(); ?>
