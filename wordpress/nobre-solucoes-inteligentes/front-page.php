<?php get_header(); ?>
<main id="inicio">
<?php
$banners = nobre_posts('nobre_banner');
foreach ($banners as $index => $banner) :
    $heading = get_post_meta($banner->ID, '_nobre_heading', true) ?: $banner->post_title;
    $button = get_post_meta($banner->ID, '_nobre_button', true) ?: 'Solicitar orçamento';
    $target = get_post_meta($banner->ID, '_nobre_external', true) ?: 'contato';
    $url = preg_match('~^https?://~i', $target) ? $target : nobre_route($target);
?>
<section class="hero dark" data-banner <?php if ($index > 0) { echo 'hidden'; } ?>>
  <div class="hero-art" style="background-image:url('<?php echo esc_url(nobre_cover($banner->ID)); ?>')" role="img" aria-label="Soluções digitais Nobre"></div>
  <div class="wrap hero-inner"><div class="hero-copy">
    <h1><?php echo wp_kses($heading, array('span' => array(), 'br' => array())); ?></h1>
    <p><?php echo esc_html($banner->post_excerpt); ?></p>
    <div class="actions"><a class="button" href="<?php echo esc_url($url); ?>"><?php echo esc_html($button); ?> <span class="arrow"></span></a><a class="outline" href="<?php echo esc_url(nobre_route('cases')); ?>">Ver cases</a></div>
    <div class="location"><?php echo esc_html(get_theme_mod('nobre_location', 'Goiânia – GO') . ' · ' . get_theme_mod('nobre_scope', 'Atendimento em todo o Brasil')); ?></div>
  </div></div>
</section>
<?php endforeach; ?>
<?php if (!$banners) : ?>
<section class="hero dark"><div class="hero-art"></div><div class="wrap hero-inner"><div class="hero-copy"><h1>A presença digital que o seu <span>negócio merece.</span></h1><p><?php echo esc_html(get_theme_mod('nobre_tagline', 'Sites, sistemas, marketing e inteligência artificial.')); ?></p><a class="button" href="<?php echo esc_url(nobre_route('contato')); ?>">Solicitar orçamento <span class="arrow"></span></a></div></div></section>
<?php endif; ?>
<?php if (count($banners) > 1) : ?>
<div class="banner-controls" aria-label="Selecionar banner"><?php foreach ($banners as $index => $banner) : ?><button type="button" data-banner-select aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr('Banner ' . ($index + 1)); ?>"></button><?php endforeach; ?></div>
<?php endif; ?>

<?php nobre_section('sobre-home'); ?>
<section class="services" id="solucoes"><div class="wrap"><div class="section-head"><h2>Soluções para o seu crescimento.</h2><p>Da presença digital à operação inteligente, tudo conectado ao seu negócio.</p></div>
<div class="service-grid">
<?php
$services = nobre_posts('nobre_servico', array('meta_key' => '_nobre_featured', 'meta_value' => '1', 'posts_per_page' => 5));
foreach ($services as $index => $item) :
?>
<article class="service<?php echo $index === 0 ? ' primary' : ''; ?>">
  <div class="service-img" style="<?php echo $index === 0 ? 'background-image:linear-gradient(0deg,#081324 0%,#08132410 78%),url(' : 'background-image:url('; ?>'<?php echo esc_url(nobre_cover($item->ID)); ?>')"></div>
  <div class="service-text"><h3><?php echo esc_html($item->post_title); ?></h3><p><?php echo esc_html($item->post_excerpt); ?></p><a class="service-link" href="<?php echo esc_url(get_permalink($item)); ?>">Saiba mais <span class="arrow"></span></a></div>
</article>
<?php endforeach; ?>
</div><div class="case-all"><a class="button" href="<?php echo esc_url(nobre_route('servicos')); ?>">Todas as soluções <span class="arrow"></span></a></div></div></section>
<?php nobre_section('jornada-home'); ?>
<section id="cases" class="case-section dark"><div class="wrap"><div class="case-heading"><div><span class="tag">Cases reais</span><h2>Tecnologia que ganha forma.</h2></div><p>Sites, lojas e plataformas que você pode conhecer de perto. Explore as entregas e visite os sites.</p></div>
<div class="cases-grid"><?php foreach (nobre_posts('nobre_case', array('posts_per_page' => 4)) as $item) { nobre_case_card($item); } ?></div>
<div class="case-all"><a class="button" href="<?php echo esc_url(nobre_route('cases')); ?>">Ver todos os cases <span class="arrow"></span></a></div></div></section>
<?php nobre_section('processo-home'); ?>
<?php $faqs = nobre_posts('nobre_faq'); if ($faqs) : ?>
<section class="faq" id="faq"><div class="wrap faq-grid"><div><p class="eyebrow">PERGUNTAS FREQUENTES</p><h2>Tire suas dúvidas.</h2><div class="rule"></div></div><div>
<?php foreach ($faqs as $item) : ?><details><summary><?php echo esc_html($item->post_title); ?></summary><div class="faq-answer"><?php nobre_content($item->ID); ?></div></details><?php endforeach; ?>
</div></div></section>
<?php endif; ?>
<div class="wrap cta-wrap"><div class="cta"><h2>Vamos construir seu próximo projeto?</h2><a class="button" href="<?php echo esc_url(nobre_route('contato')); ?>">Conversar agora <span class="arrow"></span></a></div></div>
</main>
<?php get_footer(); ?>
