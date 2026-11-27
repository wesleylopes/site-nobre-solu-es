<?php get_header(); ?>
<main>
<?php while (have_posts()) : the_post(); $id = get_the_ID();
    $external = get_post_meta($id, '_nobre_external', true);
    $status = get_post_meta($id, '_nobre_status', true);
    $group = get_post_meta($id, '_nobre_group', true);
    $specs = get_post_meta($id, '_nobre_specs', true);
    $domain = $external ? wp_parse_url($external, PHP_URL_HOST) : '';
?>
<section class="internal-hero case-detail-hero"><div class="wrap"><div class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span>›</span><a href="<?php echo esc_url(nobre_route('cases')); ?>">Cases</a><span>›</span><?php the_title(); ?></div>
<span class="tag"><?php echo esc_html($group); ?></span><h1><?php the_title(); ?></h1><p class="lede"><?php echo esc_html(get_post_field('post_excerpt', $id)); ?></p>
<?php if ($external) : ?><a class="button" href="<?php echo esc_url($external); ?>" target="_blank" rel="noopener noreferrer">Visitar site <span class="arrow"></span></a><?php endif; ?>
<?php if ($status) : ?><span class="case-status case-detail-status"><?php echo esc_html($status); ?></span><?php endif; ?>
</div></section>
<section class="case-detail-image"><div class="wrap"><div class="case-cover" style="--cover:#c3cfdf"><div class="case-browser"><div class="case-browser-bar"><i></i><i></i><i></i><span><?php echo esc_html($domain); ?></span></div><img src="<?php echo esc_url(nobre_cover($id)); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"></div></div></div></section>
<section class="internal-intro"><div class="wrap two-col"><h2>Sobre a entrega.</h2><div><?php nobre_content($id); ?></div></div></section>
<?php if ($specs) : ?><section class="feature-section"><div class="wrap"><h2>Especificações do sistema.</h2><div class="case-spec-grid">
<?php foreach (preg_split('/\r\n|\r|\n/', $specs) as $row) : $fields = array_map('trim', explode('|', $row, 2)); if (!$fields[0]) { continue; } ?>
<article class="feature"><h3><?php echo esc_html($fields[0]); ?></h3><p><?php echo esc_html($fields[1] ?? ''); ?></p></article>
<?php endforeach; ?></div></div></section><?php endif; ?>
<section class="related"><div class="wrap"><h2>Conheça outros cases.</h2><div class="related-list"><?php foreach (nobre_posts('nobre_case', array('post__not_in' => array($id))) as $item) : ?><a href="<?php echo esc_url(get_permalink($item)); ?>"><?php echo esc_html($item->post_title); ?> <span class="arrow"></span></a><?php endforeach; ?></div></div></section>
<div class="wrap cta-wrap"><div class="cta"><h2>Vamos desenvolver sua próxima solução?</h2><a href="<?php echo esc_url(nobre_route('contato')); ?>" class="button">Solicitar orçamento <span class="arrow"></span></a></div></div>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
