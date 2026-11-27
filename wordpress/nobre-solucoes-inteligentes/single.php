<?php get_header(); ?>
<main>
<?php while (have_posts()) : the_post(); ?>
<?php nobre_render_hero(get_the_ID()); ?>
<?php if (get_the_content()) { nobre_content(get_the_ID()); } ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
