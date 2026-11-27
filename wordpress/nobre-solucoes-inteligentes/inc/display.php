<?php
if (!defined('ABSPATH')) { exit; }

function nobre_brand() { return get_theme_mod('nobre_brand', 'Nobre Soluções Inteligentes'); }
function nobre_phone_digits() {
    $phone = preg_replace('/\D+/', '', get_theme_mod('nobre_phone', '62982634080'));
    return strlen($phone) === 11 || strlen($phone) === 10 ? '55' . $phone : $phone;
}
function nobre_phone_display() {
    $number = nobre_phone_digits();
    $number = substr($number, 0, 2) === '55' ? substr($number, 2) : $number;
    return strlen($number) === 11 ? '(' . substr($number, 0, 2) . ') ' . substr($number, 2, 5) . '-' . substr($number, 7) : $number;
}
function nobre_whatsapp($text = '') {
    if (!$text) { $text = 'Olá! Gostaria de conversar sobre as soluções da ' . nobre_brand() . '.'; }
    return 'https://wa.me/' . nobre_phone_digits() . '?text=' . rawurlencode($text);
}
function nobre_asset($file) {
    $file = basename($file);
    static $ids = array();
    if (!array_key_exists($file, $ids)) {
        $found = get_posts(array('post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_nobre_asset', 'meta_value' => $file, 'fields' => 'ids', 'posts_per_page' => 1));
        $ids[$file] = $found ? (int) $found[0] : 0;
    }
    if ($ids[$file]) {
        $url = wp_get_attachment_url($ids[$file]);
        if ($url) { return $url; }
    }
    return get_template_directory_uri() . '/assets/' . rawurlencode($file);
}
function nobre_cover($post_id) {
    $url = get_the_post_thumbnail_url($post_id, 'full');
    return $url ?: nobre_asset(get_post_meta($post_id, '_nobre_cover', true) ?: 'hero.webp');
}
function nobre_find_slug($slug) {
    static $cache = array();
    $slug = sanitize_title($slug);
    if (!array_key_exists($slug, $cache)) {
        $cache[$slug] = get_page_by_path($slug, OBJECT, array('page', 'post', 'nobre_servico', 'nobre_case', 'nobre_segmento', 'nobre_regiao', 'nobre_secao'));
    }
    return $cache[$slug];
}
function nobre_route($slug) {
    if ($slug === 'inicio' || $slug === '') { return home_url('/'); }
    if (in_array($slug, array('cases', 'projetos', 'projeto-arquitetura', 'projeto-gestao'), true)) { return get_post_type_archive_link('nobre_case'); }
    if ($slug === 'servicos') { return get_post_type_archive_link('nobre_servico'); }
    $post = nobre_find_slug($slug);
    return $post ? get_permalink($post) : home_url('/?s=' . rawurlencode($slug));
}
function nobre_rewrite_markup($markup) {
    $markup = preg_replace_callback('~href="(?:/)?([a-z0-9-]+)\.html"~i', function($m) { return 'href="' . esc_url(nobre_route($m[1])) . '"'; }, $markup);
    $markup = str_replace('href="/"', 'href="' . esc_url(home_url('/')) . '"', $markup);
    $markup = preg_replace_callback('~(?:/)?assets/([a-zA-Z0-9_.-]+\.webp)~', function($m) { return esc_url(nobre_asset($m[1])); }, $markup);
    $markup = preg_replace('~https://wa\.me/5562982634080(?:\?text=[^"\s<>]+)?~', esc_url(nobre_whatsapp()), $markup);
    $markup = str_replace('(62) 98263-4080', esc_html(nobre_phone_display()), $markup);
    return $markup;
}
function nobre_content($post_id) {
    $content = get_post_field('post_content', $post_id);
    echo nobre_rewrite_markup(apply_filters('the_content', $content));
}
function nobre_posts($type, $extra = array()) {
    return get_posts(array_merge(array('post_type' => $type, 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC'), $extra));
}
function nobre_service_group($group) {
    return nobre_posts('nobre_servico', array('tax_query' => array(array('taxonomy' => 'nobre_grupo', 'field' => 'name', 'terms' => $group))));
}
function nobre_post_links($items) {
    foreach ($items as $item) {
        echo '<a href="' . esc_url(get_permalink($item)) . '">' . esc_html($item->post_title) . '</a>';
    }
}
function nobre_slug_links($slugs) {
    foreach ($slugs as $slug) {
        if ($slug === 'cases') { echo '<a href="' . esc_url(nobre_route('cases')) . '">Cases</a>'; continue; }
        $item = nobre_find_slug($slug);
        if ($item) { echo '<a href="' . esc_url(get_permalink($item)) . '">' . esc_html($item->post_title) . '</a>'; }
    }
}
function nobre_menu_items_by_parent($location = 'primary') {
    $locations = get_nav_menu_locations();
    if (empty($locations[$location])) { return array(); }
    $items = wp_get_nav_menu_items($locations[$location]);
    if (!$items) { return array(); }
    $tree = array();
    foreach ($items as $item) { $tree[(int) $item->menu_item_parent][] = $item; }
    return $tree;
}
function nobre_render_primary_nav() {
    $tree = nobre_menu_items_by_parent();
    if (empty($tree[0])) {
        echo '<a href="' . esc_url(home_url('/')) . '">Início</a><a href="' . esc_url(nobre_route('servicos')) . '">Serviços</a><a href="' . esc_url(nobre_route('cases')) . '">Cases</a>';
        nobre_slug_links(array('quem-somos', 'blog'));
        return;
    }
    foreach ($tree[0] as $item) {
        $children = $tree[$item->ID] ?? array();
        if (!$children) {
            echo '<a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
            continue;
        }
        echo '<div class="nav-wrap"><button type="button" class="nav-trigger" aria-expanded="false">' . esc_html($item->title) . ' ▾</button><div class="mega">';
        $has_groups = false;
        foreach ($children as $child) {
            if (!empty($tree[$child->ID])) {
                $has_groups = true;
                echo '<div class="menu-col"><h4>' . esc_html($child->title) . '</h4>';
                foreach ($tree[$child->ID] as $leaf) { echo '<a href="' . esc_url($leaf->url) . '">' . esc_html($leaf->title) . '</a>'; }
                echo '</div>';
            }
        }
        if (!$has_groups) { echo '<div class="menu-col"><h4>' . esc_html($item->title) . '</h4>'; }
        foreach ($children as $child) {
            if (empty($tree[$child->ID])) { echo '<a href="' . esc_url($child->url) . '">' . esc_html($child->title) . '</a>'; }
        }
        if (!$has_groups) { echo '</div>'; }
        echo '</div></div>';
    }
}
function nobre_case_card($item) {
    $id = $item->ID;
    $external = get_post_meta($id, '_nobre_external', true);
    $status = get_post_meta($id, '_nobre_status', true);
    $group = get_post_meta($id, '_nobre_group', true);
    $bg = array('case-atelie-pequeninos' => '#e6daca', 'case-marcelo-euripedes' => '#bac6d4', 'case-verus' => '#dbc9b3', 'case-terra-magna' => '#c5d4bd');
    $color = $bg[$item->post_name] ?? '#c3cfdf';
    $domain = $external ? wp_parse_url($external, PHP_URL_HOST) : '';
    ?>
    <article class="case-card">
      <a href="<?php echo esc_url(get_permalink($id)); ?>" class="case-cover" style="--cover:<?php echo esc_attr($color); ?>" aria-label="<?php echo esc_attr('Ver case ' . $item->post_title); ?>">
        <div class="case-browser"><div class="case-browser-bar"><i></i><i></i><i></i><span><?php echo esc_html($domain); ?></span></div><img src="<?php echo esc_url(nobre_cover($id)); ?>" alt="<?php echo esc_attr($item->post_title); ?>" loading="lazy"></div>
      </a>
      <div class="case-content"><div class="case-meta"><span><?php echo esc_html($group); ?></span><?php if ($status) : ?><span class="case-status"><?php echo esc_html($status); ?></span><?php endif; ?></div>
      <h3><a href="<?php echo esc_url(get_permalink($id)); ?>"><?php echo esc_html($item->post_title); ?></a></h3><p><?php echo esc_html($item->post_excerpt); ?></p>
      <div class="case-links"><a href="<?php echo esc_url(get_permalink($id)); ?>" class="case-details">Ver case completo <span class="arrow"></span></a><?php if ($external) : ?><a href="<?php echo esc_url($external); ?>" target="_blank" rel="noopener noreferrer">Visitar site <span class="arrow"></span></a><?php endif; ?></div></div>
    </article>
    <?php
}
function nobre_section($slug) {
    $section = nobre_find_slug($slug);
    if ($section && $section->post_type === 'nobre_secao') { nobre_content($section->ID); }
}
function nobre_form_shortcode() {
    ob_start(); ?>
    <form class="form" data-nobre-contact>
      <label>Nome<input name="Nome" required autocomplete="name" placeholder="Seu nome"></label>
      <label>E-mail<input name="E-mail" type="email" required autocomplete="email" placeholder="Seu e-mail"></label>
      <label>WhatsApp<input name="WhatsApp" inputmode="tel" autocomplete="tel"></label>
      <label>Empresa<input name="Empresa" autocomplete="organization"></label>
      <label>Solução<select name="Solução"><option>Selecione uma solução</option><?php foreach (nobre_posts('nobre_servico') as $item) : ?><option><?php echo esc_html($item->post_title); ?></option><?php endforeach; ?></select></label>
      <label>Descreva seu projeto<textarea name="Projeto" required placeholder="Conte o que você precisa"></textarea></label>
      <button class="button" type="submit">Continuar no WhatsApp <span class="arrow"></span></button>
      <p class="status" aria-live="polite">Ao continuar, o WhatsApp abre uma mensagem. Envie-a para concluir o contato.</p>
    </form>
    <?php return ob_get_clean();
}
add_shortcode('nobre_contato', 'nobre_form_shortcode');
function nobre_blog_shortcode() {
    ob_start(); ?>
    <section class="directory"><div class="wrap"><h2>Guias e artigos</h2><div class="catalog">
    <?php foreach (nobre_posts('post', array('orderby' => 'date', 'order' => 'DESC')) as $item) : ?>
      <a href="<?php echo esc_url(get_permalink($item)); ?>"><h3><?php echo esc_html($item->post_title); ?></h3><p><?php echo esc_html($item->post_excerpt ?: wp_trim_words(wp_strip_all_tags($item->post_content), 28)); ?></p><span class="arrow"></span></a>
    <?php endforeach; ?></div></div></section>
    <?php return ob_get_clean();
}
add_shortcode('nobre_blog', 'nobre_blog_shortcode');

function nobre_render_hero($id) {
    $heading = get_post_meta($id, '_nobre_heading', true) ?: get_the_title($id);
    $group = get_post_meta($id, '_nobre_group', true) ?: 'Nobre';
    ?>
    <section class="internal-hero"><div class="wrap inner-grid"><div>
      <div class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span>›</span><?php echo esc_html($group); ?></div>
      <span class="tag"><?php echo esc_html($group); ?></span><h1><?php echo wp_kses($heading, array('span' => array(), 'br' => array())); ?></h1>
      <?php if (get_post_field('post_excerpt', $id)) : ?><p class="lede"><?php echo esc_html(get_post_field('post_excerpt', $id)); ?></p><?php endif; ?>
      <a class="button" href="<?php echo esc_url(nobre_route('contato')); ?>">Solicitar diagnóstico <span class="arrow"></span></a>
    </div><div class="inner-art" style="background-image:url('<?php echo esc_url(nobre_cover($id)); ?>')" role="img" aria-label="<?php echo esc_attr(get_the_title($id)); ?>"></div></div></section>
    <?php
}


function nobre_footer_menu_group($title, $fallback) {
    $tree = nobre_menu_items_by_parent('footer');
    foreach ($tree[0] ?? array() as $item) {
        if ($item->title === $title) {
            foreach ($tree[$item->ID] ?? array() as $link) { echo '<a href="' . esc_url($link->url) . '">' . esc_html($link->title) . '</a>'; }
            return;
        }
    }
    call_user_func($fallback);
}
