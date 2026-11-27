<?php
/**
 * Nobre Soluções Inteligentes.
 */
if (!defined('ABSPATH')) { exit; }

define('NOBRE_VERSION', '1.0.0');
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/importer.php';
require_once get_template_directory() . '/inc/display.php';

function nobre_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 64, 'width' => 220, 'flex-width' => true, 'flex-height' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('automatic-feed-links');
    register_nav_menus(array('primary' => __('Menu principal', 'nobre-solucoes-inteligentes'), 'footer' => __('Menu do rodapé', 'nobre-solucoes-inteligentes')));
}
add_action('after_setup_theme', 'nobre_setup');

function nobre_enqueue_assets() {
    wp_enqueue_style('nobre-fonts', 'https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Montserrat:wght@500;600;700;800&display=swap', array(), null);
    wp_enqueue_style('nobre-style', get_template_directory_uri() . '/assets/site.css', array('nobre-fonts'), NOBRE_VERSION);
    wp_enqueue_style('nobre-theme', get_stylesheet_uri(), array('nobre-style'), NOBRE_VERSION);
    wp_enqueue_script('nobre-site', get_template_directory_uri() . '/assets/site.js', array(), NOBRE_VERSION, true);
    wp_localize_script('nobre-site', 'nobreConfig', array('phone' => nobre_phone_digits()));
}
add_action('wp_enqueue_scripts', 'nobre_enqueue_assets');

function nobre_customize($manager) {
    $manager->add_section('nobre_identidade', array('title' => 'Nobre — Identidade e contato', 'priority' => 35));
    foreach (array(
        'nobre_brand' => array('Nome da empresa', 'Nobre Soluções Inteligentes'),
        'nobre_phone' => array('WhatsApp (DDD e número)', '62982634080'),
        'nobre_location' => array('Localização', 'Goiânia – GO, Brasil'),
        'nobre_scope' => array('Área de atendimento', 'Atendimento em todo o Brasil'),
        'nobre_tagline' => array('Descrição da empresa', 'Design, marketing digital, tecnologia e inteligência artificial para empresas que querem crescer.')
    ) as $key => $field) {
        $manager->add_setting($key, array('default' => $field[1], 'sanitize_callback' => 'sanitize_text_field'));
        $manager->add_control($key, array('label' => $field[0], 'section' => 'nobre_identidade', 'type' => 'text'));
    }
}
add_action('customize_register', 'nobre_customize');

function nobre_meta_description() {
    if (!is_singular() && !is_front_page()) { return; }
    $description = is_front_page() ? get_theme_mod('nobre_tagline', 'Sites, sistemas, marketing digital e inteligência artificial.') : get_the_excerpt(get_queried_object_id());
    if ($description) { echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($description)) . '">' . "\n"; }
}
add_action('wp_head', 'nobre_meta_description', 2);

function nobre_schema() {
    $org = array('@context' => 'https://schema.org', '@type' => 'Organization', 'name' => nobre_brand(), 'url' => home_url('/'), 'telephone' => '+' . nobre_phone_digits(), 'areaServed' => 'Brasil');
    $org['@id'] = home_url('/#organization');
    $graph = array($org, array('@type' => 'WebSite', '@id' => home_url('/#website'), 'name' => nobre_brand(), 'url' => home_url('/'), 'publisher' => array('@id' => $org['@id']), 'inLanguage' => get_bloginfo('language')));
    if (is_singular()) {
        $id = get_queried_object_id();
        $url = get_permalink($id);
        $type = get_post_type($id);
        $graph[] = array('@type' => 'BreadcrumbList', 'itemListElement' => array(
            array('@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => home_url('/')),
            array('@type' => 'ListItem', 'position' => 2, 'name' => get_the_title($id), 'item' => $url)
        ));
        if (in_array($type, array('nobre_servico', 'nobre_segmento', 'nobre_regiao'), true)) {
            $graph[] = array('@type' => 'Service', 'name' => get_the_title($id), 'description' => get_post_field('post_excerpt', $id), 'url' => $url, 'provider' => array('@id' => $org['@id']), 'areaServed' => 'Brasil');
        }
        if ($type === 'nobre_case') {
            $case = array('@type' => 'CreativeWork', 'name' => get_the_title($id), 'description' => get_post_field('post_excerpt', $id), 'url' => $url, 'image' => nobre_cover($id), 'publisher' => array('@id' => $org['@id']));
            if (get_post_meta($id, '_nobre_external', true)) { $case['isBasedOn'] = get_post_meta($id, '_nobre_external', true); }
            $graph[] = $case;
        }
    }
    unset($graph[0]['@context']);
    echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>' . "\n";
}
add_action('wp_head', 'nobre_schema', 3);
