document.addEventListener('DOMContentLoaded', () => {
  const nav = document.getElementById('nav');
  const menu = document.querySelector('.menu');
  if (nav && menu) {
    menu.addEventListener('click', () => menu.setAttribute('aria-expanded', String(nav.classList.toggle('open'))));
    document.querySelectorAll('.nav-trigger').forEach(button => {
      button.addEventListener('click', () => {
        const open = button.parentElement.classList.toggle('open');
        button.setAttribute('aria-expanded', String(open));
      });
    });
    document.addEventListener('click', event => {
      if (!event.target.closest('.nav-wrap')) {
        document.querySelectorAll('.nav-wrap.open').forEach(item => {
          item.classList.remove('open');
          item.querySelector('button').setAttribute('aria-expanded', 'false');
        });
      }
    });
  }
  document.querySelectorAll('[data-nobre-contact]').forEach(form => {
    form.addEventListener('submit', event => {
      event.preventDefault();
      const config = window.nobreConfig || { phone: '5562982634080' };
      const description = Array.from(new FormData(form).entries()).map(([key, value]) => key + ': ' + value).join('\n');
      const url = 'https://wa.me/' + config.phone + '?text=' + encodeURIComponent('Olá! Gostaria de solicitar um orçamento.\n' + description);
      window.open(url, '_blank', 'noopener,noreferrer');
      form.querySelector('.status').textContent = 'Confira o briefing no WhatsApp e envie a mensagem para concluir.';
    });
  });
  const banners = Array.from(document.querySelectorAll('[data-banner]'));
  const buttons = Array.from(document.querySelectorAll('[data-banner-select]'));
  function select(index) {
    banners.forEach((banner, i) => { banner.hidden = i !== index; });
    buttons.forEach((button, i) => button.setAttribute('aria-current', i === index ? 'true' : 'false'));
  }
  if (banners.length > 1) {
    buttons.forEach((button, index) => button.addEventListener('click', () => select(index)));
  }
});
