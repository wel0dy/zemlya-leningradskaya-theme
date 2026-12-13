<?php get_header();
$q = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
$b = isset($_GET['block']) ? sanitize_title(wp_unslash($_GET['block'])) : '';
$d = isset($_GET['district']) ? sanitize_title(wp_unslash($_GET['district'])) : '';
$args = ['post_type' => 'heritage_object', 'posts_per_page' => 72, 'meta_key' => '_lotto_number', 'orderby' => 'meta_value_num', 'order' => 'ASC'];
if ($q !== '') $args['s'] = $q;
$tax = ['relation' => 'AND'];
if ($b !== '') $tax[] = ['taxonomy' => 'heritage_block', 'field' => 'slug', 'terms' => $b];
if ($d !== '') $tax[] = ['taxonomy' => 'heritage_district', 'field' => 'slug', 'terms' => $d];
if (count($tax) > 1) $args['tax_query'] = $tax;
$query = new WP_Query($args);
?>
<section class="filter-panel">
    <form method="get" action="<?php echo esc_url(home_url('/')); ?>" class="filter-form">
        <div><label>Поиск</label><input type="text" name="q" class="form-control" value="<?php echo esc_attr($q); ?>" placeholder="Название или текст..."></div>
        <div><label>Блок</label><select name="block" class="form-control"><option value="">Все блоки</option>
            <?php foreach (get_terms(['taxonomy' => 'heritage_block', 'hide_empty' => false]) as $t): ?>
                <option value="<?php echo esc_attr($t->slug); ?>" <?php selected($b, $t->slug); ?>><?php echo esc_html($t->name); ?></option>
            <?php endforeach; ?>
        </select></div>
        <div><label>Район</label><select name="district" class="form-control"><option value="">Все районы</option>
            <?php foreach (get_terms(['taxonomy' => 'heritage_district', 'hide_empty' => false]) as $t): ?>
                <option value="<?php echo esc_attr($t->slug); ?>" <?php selected($d, $t->slug); ?>><?php echo esc_html($t->name); ?></option>
            <?php endforeach; ?>
        </select></div>
        <div><button type="submit" class="btn">Найти</button> <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-reset">Сброс</a></div>
    </form>
</section>
<p style="margin-bottom:12px">Найдено объектов: <strong><?php echo esc_html($query->found_posts); ?></strong></p>
<section class="catalog-grid">
    <?php while ($query->have_posts()): $query->the_post();
        $num = get_post_meta(get_the_ID(), '_lotto_number', true);
        $tb = wp_get_post_terms(get_the_ID(), 'heritage_block', ['fields' => 'names']);
        $td = wp_get_post_terms(get_the_ID(), 'heritage_district', ['fields' => 'names']);
    ?>
        <article class="card">
            <div class="card-img">№ <?php echo esc_html($num); ?></div>
            <div class="card-body">
                <div class="card-meta"><?php echo esc_html(($tb[0] ?? '') . ' • ' . ($td[0] ?? '')); ?></div>
                <h3><a href="<?php echo esc_url(get_permalink()); ?>" style="color:inherit;text-decoration:none"><?php echo esc_html(get_the_title()); ?></a></h3>
                <a href="<?php echo esc_url(get_permalink()); ?>" class="btn" style="margin-top:auto">Открыть</a>
            </div>
        </article>
    <?php endwhile; wp_reset_postdata(); ?>
</section>
<?php get_footer(); ?>
