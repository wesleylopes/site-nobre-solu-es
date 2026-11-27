<?php get_header(); ?>
<main>
<section class="internal-hero case-list-hero"><div class="wrap"><div class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span>›</span>Serviços</div><span class="tag">Soluções digitais</span><h1>Soluções para cada etapa do seu negócio.</h1><p class="lede">Encontre a especialidade adequada à sua empresa.</p></div></section>
<?php foreach (array('Atrair', 'Converter', 'Atender e vender', 'Estratégia') as $group) : ?>
<section class="directory"><div class="wrap"><h2><?php echo esc_html($group); ?></h2><div class="catalog">
<?php foreach (nobre_service_group($group) as $item) : ?>
<a href="<?php echo esc_url(get_permalink($item)); ?>"><h3><?php echo esc_html($item->post_title); ?></h3><p><?php echo esc_html($item->post_excerpt); ?></p><span class="arrow"></span></a>
<?php endforeach; ?>
</div></div></section>
<?php endforeach; ?>
</main>
<?php get_footer(); ?>
