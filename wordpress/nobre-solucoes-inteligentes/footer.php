<footer class="big-footer"><div class="wrap">
<div class="footer-top">
<div class="foot-brand"><a class="logo" href="<?php echo esc_url(home_url('/')); ?>">nobre<span>.</span></a><p class="brand-full"><?php echo esc_html(nobre_brand()); ?></p><p><?php echo esc_html(get_theme_mod('nobre_tagline', 'Design, marketing digital, tecnologia e inteligência artificial para empresas que querem crescer.')); ?></p><a class="button" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url(nobre_whatsapp()); ?>">Conversar no WhatsApp <span class="arrow"></span></a></div>
<?php foreach (array('Atrair','Converter','Atender e vender') as $group) : ?>
<div class="footer-group"><h3><?php echo esc_html($group); ?></h3><?php nobre_footer_menu_group($group, function() use ($group) { nobre_post_links(nobre_service_group($group)); }); ?></div>
<?php endforeach; ?>
</div>
<div class="footer-bottom-grid">
<div class="footer-group"><h3>Estratégia e segmentos</h3><?php nobre_footer_menu_group('Estratégia e segmentos', function() { nobre_post_links(nobre_service_group('Estratégia')); nobre_post_links(nobre_posts('nobre_segmento')); }); ?></div>
<div class="footer-group"><h3>Empresa</h3><?php nobre_footer_menu_group('Empresa', function() { nobre_slug_links(array('quem-somos','trabalhe-conosco','cases','blog','contato','metodologia-seo','imprensa')); }); ?></div>
<div class="footer-group"><h3>Onde atendemos</h3><?php nobre_footer_menu_group('Onde atendemos', function() { nobre_post_links(nobre_posts('nobre_regiao')); }); ?></div>
<div class="footer-group"><h3>Contato</h3><p><?php echo esc_html(nobre_brand()); ?></p><p><?php echo esc_html(get_theme_mod('nobre_location','Goiânia – GO, Brasil')); ?></p><p><?php echo esc_html(get_theme_mod('nobre_scope','Atendimento em todo o Brasil')); ?></p><a href="tel:+<?php echo esc_attr(nobre_phone_digits()); ?>"><?php echo esc_html(nobre_phone_display()); ?></a><a href="<?php echo esc_url(nobre_whatsapp()); ?>" target="_blank" rel="noopener noreferrer">Falar pelo WhatsApp</a><a href="<?php echo esc_url(nobre_route('contato')); ?>">Solicitar diagnóstico</a></div>
</div>
<div class="footer-legal"><small>© <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(nobre_brand()); ?> · Todos os direitos reservados</small><div class="legal-links"><?php nobre_footer_menu_group('Informações legais', function() { nobre_slug_links(array('politica-de-privacidade','politica-de-cookies','mapa-do-site')); }); ?></div></div></div></footer>
<a class="floating whatsapp-link" href="<?php echo esc_url(nobre_whatsapp()); ?>" target="_blank" rel="noopener noreferrer" aria-label="Conversar pelo WhatsApp"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3.5a8.4 8.4 0 0 0-7.26 12.63L3.5 20.5l4.5-1.19A8.5 8.5 0 1 0 12 3.5Z" stroke="currentColor" stroke-width="1.65"/><path d="M9 8c.4-.25.8-.1 1 .32l.66 1.5c.14.33-.1.65-.63 1.08.65 1.38 1.55 2.24 2.91 2.84.5-.59.79-.8 1.13-.66l1.58.7c.45.2.54.59.31 1.04-.52 1-1.35 1.3-2.54 1.02-2.8-.65-5.14-3-5.63-5.79-.19-1.08-1.74 1.21-2.05Z" fill="currentColor"/></svg></a>
<?php wp_footer(); ?>
</body></html>
