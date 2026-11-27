<?php get_header(); ?>
<main>
<section class="internal-hero case-list-hero"><div class="wrap"><h1><?php if (is_search()) { echo esc_html('Resultados para: ' . get_search_query()); } elseif (is_archive()) { the_archive_title(); } else { echo 'Conteúdos e soluções'; } ?></h1></div></section>
<section class="directory"><div class="wrap"><div class="catalog">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<a href="<?php the_permalink(); ?>"><h3><?php the_title(); ?></h3><p><?php echo esc_html(get_the_excerpt()); ?></p><span class="arrow"></span></a>
<?php endwhile; else : ?><p>Nenhum resultado encontrado.</p><?php endif; ?>
</div><?php the_posts_pagination(); ?></div></section>
</main>
<?php get_footer(); ?>
