<?php
if (!defined('ABSPATH')) { exit; }

function nobre_register_post_types() {
    $types = array(
        'nobre_servico' => array('Serviços', 'Serviço', 'servicos', 'dashicons-admin-tools', true),
        'nobre_case' => array('Cases', 'Case', 'cases', 'dashicons-portfolio', true),
        'nobre_segmento' => array('Segmentos', 'Segmento', 'segmentos', 'dashicons-networking', true),
        'nobre_regiao' => array('Regiões atendidas', 'Região', 'onde-atendemos', 'dashicons-location-alt', true),
        'nobre_banner' => array('Banners', 'Banner', 'banners', 'dashicons-images-alt2', false),
        'nobre_secao' => array('Seções da home', 'Seção', 'secoes', 'dashicons-layout', false),
        'nobre_faq' => array('Perguntas frequentes', 'Pergunta', 'faq', 'dashicons-editor-help', false)
    );
    foreach ($types as $type => $item) {
        register_post_type($type, array(
            'labels' => array('name' => $item[0], 'singular_name' => $item[1], 'add_new_item' => 'Adicionar ' . $item[1], 'edit_item' => 'Editar ' . $item[1], 'all_items' => 'Todos os itens'),
            'public' => $item[4], 'show_ui' => true, 'show_in_rest' => true,
            'publicly_queryable' => $item[4], 'exclude_from_search' => !$item[4],
            'has_archive' => $item[4], 'rewrite' => $item[4] ? array('slug' => $item[2], 'with_front' => false) : false,
            'menu_icon' => $item[3], 'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions')
        ));
    }
    register_taxonomy('nobre_grupo', array('nobre_servico'), array(
        'labels' => array('name' => 'Grupos de serviços', 'singular_name' => 'Grupo de serviço'),
        'public' => true, 'show_in_rest' => true, 'hierarchical' => true,
        'rewrite' => array('slug' => 'grupo-servico')
    ));
    register_taxonomy('nobre_setor', array('nobre_case'), array(
        'labels' => array('name' => 'Setores dos cases', 'singular_name' => 'Setor'),
        'public' => true, 'show_in_rest' => true, 'hierarchical' => true,
        'rewrite' => array('slug' => 'setor-case')
    ));
}
add_action('init', 'nobre_register_post_types');

function nobre_meta_fields($post_type) {
    $fields = array(
        '_nobre_heading' => array('Título principal (hero)', 'text'),
        '_nobre_cover' => array('Arquivo de capa do tema (opcional; a imagem destacada tem prioridade)', 'text'),
        '_nobre_group' => array('Categoria ou identificação', 'text')
    );
    if ($post_type === 'nobre_case') {
        $fields['_nobre_external'] = array('URL do site do cliente', 'url');
        $fields['_nobre_status'] = array('Status do case', 'text');
        $fields['_nobre_specs'] = array('Especificações (uma por linha: título|descrição)', 'textarea');
    }
    if ($post_type === 'nobre_banner') {
        $fields['_nobre_button'] = array('Texto do botão', 'text');
        $fields['_nobre_external'] = array('Link do botão (slug ou URL)', 'text');
    }
    if ($post_type === 'nobre_servico') {
        $fields['_nobre_featured'] = array('Exibir na home', 'checkbox');
    }
    return $fields;
}

function nobre_add_meta_boxes() {
    foreach (array('nobre_servico', 'nobre_case', 'nobre_segmento', 'nobre_regiao', 'nobre_banner', 'page', 'post') as $type) {
        add_meta_box('nobre_details', 'Nobre — configurações da página', 'nobre_render_meta_box', $type, 'normal', 'default');
    }
}
add_action('add_meta_boxes', 'nobre_add_meta_boxes');

function nobre_render_meta_box($post) {
    wp_nonce_field('nobre_save_details', 'nobre_details_nonce');
    foreach (nobre_meta_fields($post->post_type) as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($field[0]) . '</strong></label><br>';
        if ($field[1] === 'textarea') {
            echo '<textarea class="widefat" rows="5" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '">' . esc_textarea($value) . '</textarea>';
        } elseif ($field[1] === 'checkbox') {
            echo '<input type="checkbox" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="1" ' . checked($value, '1', false) . '>';
        } else {
            echo '<input class="widefat" type="' . esc_attr($field[1]) . '" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '">';
        }
        echo '</p>';
    }
}

function nobre_save_meta($post_id) {
    if (!isset($_POST['nobre_details_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nobre_details_nonce'])), 'nobre_save_details')) { return; }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }
    foreach (nobre_meta_fields(get_post_type($post_id)) as $key => $field) {
        if ($field[1] === 'checkbox') { update_post_meta($post_id, $key, isset($_POST[$key]) ? '1' : '0'); continue; }
        if (!isset($_POST[$key])) { continue; }
        $value = wp_unslash($_POST[$key]);
        if ($field[1] === 'url') { $value = esc_url_raw($value); }
        elseif ($field[1] === 'textarea') { $value = sanitize_textarea_field($value); }
        elseif ($key === '_nobre_heading') { $value = wp_kses($value, array('span' => array(), 'br' => array())); }
        else { $value = sanitize_text_field($value); }
        update_post_meta($post_id, $key, $value);
    }
}
add_action('save_post', 'nobre_save_meta');
