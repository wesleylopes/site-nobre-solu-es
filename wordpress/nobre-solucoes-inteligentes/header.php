<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="header"><div class="wrap nav">
<?php if (has_custom_logo()) : the_custom_logo(); else : ?>
<a class="logo header-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(nobre_brand()); ?>">nobre<span>.</span><small>SOLUÇÕES INTELIGENTES</small></a>
<?php endif; ?>
<nav class="site-nav" id="nav" aria-label="Navegação principal"><?php nobre_render_primary_nav(); ?></nav>
<a class="button" href="<?php echo esc_url(nobre_route('contato')); ?>">Solicitar orçamento <span class="arrow"></span></a>
<button class="menu" aria-label="Abrir menu" aria-expanded="false" aria-controls="nav">☰</button>
</div></header>
