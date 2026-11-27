<?php
if (!defined('ABSPATH')) { exit; }

function nobre_seed_data() {
    $path = get_template_directory() . '/inc/starter.json';
    $data = json_decode(file_get_contents($path), true);
    return is_array($data) ? $data : array();
}

/** Importa somente itens ausentes, sem sobrescrever conteúdo existente. */
function nobre_import_starter() {
    nobre_register_post_types();
    $created = 0;
    $media = nobre_import_media();
    foreach (nobre_seed_data() as $item) {
        $type = $item['type'];
        $slug = sanitize_title($item['slug']);
        $existing = get_page_by_path($slug, OBJECT, $type);
        if ($existing) {
            if (!empty($item['cover']) && isset($media[$item['cover']]) && !has_post_thumbnail($existing->ID)) {
                set_post_thumbnail($existing->ID, $media[$item['cover']]);
            }
            continue;
        }
        $content = $item['body'] ?? '';
        if ($type !== 'nobre_faq' && $type !== 'nobre_case' && $content !== '') {
            $content = '<!-- wp:html -->' . $content . '<!-- /wp:html -->';
        }
        $id = wp_insert_post(array(
            'post_type' => $type, 'post_status' => 'publish', 'post_name' => $slug,
            'post_title' => $item['title'], 'post_excerpt' => $item['excerpt'] ?? '',
            'post_content' => $content, 'menu_order' => intval($item['order'] ?? 0)
        ), true);
        if (is_wp_error($id)) { continue; }
        $created++;
        update_post_meta($id, '_nobre_source_slug', $slug);
        if (!empty($item['cover']) && isset($media[$item['cover']])) { set_post_thumbnail($id, $media[$item['cover']]); }
        foreach (array('heading' => '_nobre_heading', 'cover' => '_nobre_cover', 'group' => '_nobre_group', 'url' => '_nobre_external', 'status' => '_nobre_status', 'specs' => '_nobre_specs', 'button' => '_nobre_button', 'featured' => '_nobre_featured') as $from => $to) {
            if (isset($item[$from])) { update_post_meta($id, $to, $item[$from]); }
        }
        if ($type === 'nobre_servico' && !empty($item['group'])) { wp_set_object_terms($id, $item['group'], 'nobre_grupo'); }
        if ($type === 'nobre_case' && !empty($item['group'])) { wp_set_object_terms($id, $item['group'], 'nobre_setor'); }
    }
    $home = get_page_by_path('inicio', OBJECT, 'page');
    if (!$home) {
        $id = wp_insert_post(array('post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Início', 'post_name' => 'inicio'));
        if ($id && !is_wp_error($id)) { $home = get_post($id); }
    }
    if ($home && !get_option('page_on_front')) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home->ID);
    }
    nobre_import_menu();
    nobre_import_footer_menu();
    update_option('nobre_starter_imported', NOBRE_VERSION);
    flush_rewrite_rules();
    return $created;
}

function nobre_activate() {
    nobre_register_post_types();
    /* A demonstração é instalada pelo botão de importação, sob demanda. */
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'nobre_activate');

function nobre_admin_import_page() {
    add_theme_page('Importar demo completa', 'Importar demo Nobre', 'manage_options', 'nobre-importar', 'nobre_render_import_page');
}
add_action('admin_menu', 'nobre_admin_import_page');

function nobre_render_import_page() {
    if (!current_user_can('manage_options')) { return; }
    if (isset($_GET['nobre_imported'])) {
        echo '<div class="notice notice-success is-dismissible"><p>Importação concluída. ' . esc_html(absint($_GET['nobre_imported'])) . ' itens criados.</p></div>';
    }
    echo '<div class="wrap"><h1>Importar demo completa</h1><p>Importe todos os menus, imagens, páginas, artigos, serviços, cases, segmentos, regiões, banners, seções e FAQs da demonstração. Os conteúdos e menus existentes são preservados.</p><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
    wp_nonce_field('nobre_import_starter');
    echo '<input type="hidden" name="action" value="nobre_import_starter">';
    submit_button('Importar demo completa');
    echo '</form></div>';
}

function nobre_admin_import_action() {
    if (!current_user_can('manage_options')) { wp_die('Acesso restrito.'); }
    check_admin_referer('nobre_import_starter');
    $count = nobre_import_starter();
    wp_safe_redirect(add_query_arg(array('page' => 'nobre-importar', 'nobre_imported' => $count), admin_url('themes.php')));
    exit;
}
add_action('admin_post_nobre_import_starter', 'nobre_admin_import_action');

/** Copia as imagens da demonstração para a Biblioteca de Mídia. */
function nobre_import_media() {
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $ids = array();
    $folder = get_template_directory() . '/assets/';
    foreach (glob($folder . '*.webp') ?: array() as $file) {
        $basename = basename($file);
        $existing = get_posts(array('post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_nobre_asset', 'meta_value' => $basename, 'fields' => 'ids', 'posts_per_page' => 1));
        if ($existing) { $ids[$basename] = (int) $existing[0]; continue; }
        $upload = wp_upload_bits($basename, null, file_get_contents($file));
        if (!empty($upload['error'])) { continue; }
        $id = wp_insert_attachment(array('post_mime_type' => 'image/webp', 'post_title' => str_replace('-', ' ', pathinfo($basename, PATHINFO_FILENAME)), 'post_status' => 'inherit', 'guid' => $upload['url']), $upload['file'], 0, true);
        if (is_wp_error($id)) { continue; }
        update_post_meta($id, '_nobre_asset', $basename);
        wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $upload['file']));
        $ids[$basename] = (int) $id;
    }
    return $ids;
}

function nobre_add_menu_item($menu_id, $title, $parent = 0, $post = null, $url = '#') {
    $args = array('menu-item-title' => $title, 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent);
    if ($post instanceof WP_Post) {
        $args['menu-item-type'] = 'post_type';
        $args['menu-item-object'] = $post->post_type;
        $args['menu-item-object-id'] = $post->ID;
    } else {
        $args['menu-item-type'] = 'custom';
        $args['menu-item-url'] = $url;
    }
    $id = wp_update_nav_menu_item($menu_id, 0, $args);
    return is_wp_error($id) ? 0 : (int) $id;
}

/** Cria o menu nativo do WordPress uma única vez. */
function nobre_import_menu() {
    $label = 'Menu Principal Nobre';
    $menu = wp_get_nav_menu_object($label);
    if ($menu) {
        $locations = get_theme_mod('nav_menu_locations', array());
        if (empty($locations['primary'])) { $locations['primary'] = (int) $menu->term_id; set_theme_mod('nav_menu_locations', $locations); }
        return (int) $menu->term_id;
    }
    $menu_id = wp_create_nav_menu($label);
    if (is_wp_error($menu_id)) { return 0; }
    nobre_add_menu_item($menu_id, 'Início', 0, get_page_by_path('inicio'), home_url('/'));
    $services = nobre_add_menu_item($menu_id, 'Serviços', 0, null, get_post_type_archive_link('nobre_servico'));
    foreach (array('Atrair', 'Converter', 'Atender e vender', 'Estratégia') as $group) {
        $parent = nobre_add_menu_item($menu_id, $group, $services);
        $items = get_posts(array('post_type' => 'nobre_servico', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'tax_query' => array(array('taxonomy' => 'nobre_grupo', 'field' => 'name', 'terms' => $group))));
        foreach ($items as $item) { nobre_add_menu_item($menu_id, $item->post_title, $parent, $item); }
    }
    nobre_add_menu_item($menu_id, 'Todos os serviços', $services, null, get_post_type_archive_link('nobre_servico'));
    $segments = nobre_add_menu_item($menu_id, 'Segmentos', 0, null, get_post_type_archive_link('nobre_segmento'));
    foreach (array('Especialidades' => 'nobre_segmento', 'Onde atendemos' => 'nobre_regiao') as $group => $type) {
        $parent = nobre_add_menu_item($menu_id, $group, $segments);
        foreach (get_posts(array('post_type' => $type, 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC')) as $item) { nobre_add_menu_item($menu_id, $item->post_title, $parent, $item); }
    }
    nobre_add_menu_item($menu_id, 'Cases', 0, null, get_post_type_archive_link('nobre_case'));
    $company = nobre_add_menu_item($menu_id, 'Empresa');
    foreach (array('quem-somos', 'trabalhe-conosco', 'contato', 'imprensa', 'metodologia-seo') as $slug) {
        $item = get_page_by_path($slug, OBJECT, array('page', 'nobre_servico'));
        if ($item) { nobre_add_menu_item($menu_id, $item->post_title, $company, $item); }
    }
    $blog = get_page_by_path('blog', OBJECT, 'page');
    if ($blog) { nobre_add_menu_item($menu_id, 'Blog', 0, $blog); }
    $locations = get_theme_mod('nav_menu_locations', array());
    if (empty($locations['primary'])) { $locations['primary'] = (int) $menu_id; set_theme_mod('nav_menu_locations', $locations); }
    return (int) $menu_id;
}


function nobre_import_footer_menu() {
    $menu = wp_get_nav_menu_object('Rodapé Nobre');
    if (!$menu) {
        $menu_id = wp_create_nav_menu('Rodapé Nobre');
        if (is_wp_error($menu_id)) { return 0; }
        foreach (array('Atrair', 'Converter', 'Atender e vender', 'Estratégia e segmentos', 'Empresa', 'Onde atendemos', 'Informações legais') as $group) {
            $parent = nobre_add_menu_item($menu_id, $group);
            if (in_array($group, array('Atrair', 'Converter', 'Atender e vender'), true)) {
                foreach (nobre_service_group($group) as $item) { nobre_add_menu_item($menu_id, $item->post_title, $parent, $item); }
            } elseif ($group === 'Estratégia e segmentos') {
                foreach (array_merge(nobre_service_group('Estratégia'), nobre_posts('nobre_segmento')) as $item) { nobre_add_menu_item($menu_id, $item->post_title, $parent, $item); }
            } elseif ($group === 'Onde atendemos') {
                foreach (nobre_posts('nobre_regiao') as $item) { nobre_add_menu_item($menu_id, $item->post_title, $parent, $item); }
            } else {
                $slugs = $group === 'Empresa' ? array('quem-somos','trabalhe-conosco','cases','blog','contato','metodologia-seo','imprensa') : array('politica-de-privacidade','politica-de-cookies','mapa-do-site');
                foreach ($slugs as $slug) {
                    if ($slug === 'cases') { nobre_add_menu_item($menu_id, 'Cases', $parent, null, get_post_type_archive_link('nobre_case')); continue; }
                    $item = get_page_by_path($slug, OBJECT, array('page','nobre_servico'));
                    if ($item) { nobre_add_menu_item($menu_id, $item->post_title, $parent, $item); }
                }
            }
        }
    } else { $menu_id = (int) $menu->term_id; }
    $locations = get_theme_mod('nav_menu_locations', array());
    if (empty($locations['footer'])) { $locations['footer'] = (int) $menu_id; set_theme_mod('nav_menu_locations', $locations); }
    return (int) $menu_id;
}
