<?php get_header(); ?>
<main>
<section class="internal-hero case-list-hero"><div class="wrap"><div class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span>›</span>Cases</div><span class="tag">Portfólio em execução</span><h1>Cases que você pode conferir.</h1><p class="lede">Conheça as entregas e explore cada experiência.</p></div></section>
<section class="case-section dark"><div class="wrap"><div class="cases-grid"><?php while (have_posts()) : the_post(); nobre_case_card(get_post()); endwhile; ?></div><?php the_posts_pagination(); ?></div></section>
<div class="wrap cta-wrap" style="padding-top:35px"><div class="cta"><h2>Seu negócio pode ser o próximo case.</h2><a class="button" href="<?php echo esc_url(nobre_route('contato')); ?>">Solicitar diagnóstico <span class="arrow"></span></a></div></div>
</main>
<?php get_footer(); ?>
