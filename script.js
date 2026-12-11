/**
 * JavaScript global do site.
 *
 * Este arquivo controla funções gerais do site, como:
 * - marcar automaticamente o item ativo do menu;
 * - mostrar e ocultar campos de senha.
 */

// Aguarda todo o conteúdo HTML da página ser carregado antes de executar o JavaScript
document.addEventListener('DOMContentLoaded', () => {

  // Captura o nome do arquivo atual da URL, por exemplo: index.php, cursos.php, login.php
  // Caso não encontre nenhum arquivo, define index.php como padrão
  const currentPath = window.location.pathname.split('/').pop().replace('./', '') || 'index.php';

  // Percorre todos os links do menu principal e dos itens do dropdown
  document.querySelectorAll('.nav-link, .dropdown-item').forEach((link) => {

    // Captura o atributo href do link e remove possíveis "./" do caminho
    const href = (link.getAttribute('href') || '').replace('./', '');

    // Ignora links vazios ou links que usam apenas "#"
    if (!href || href === '#') return;

    // Se o link for igual à página atual, adiciona a classe "active"
    // Isso destaca visualmente o item do menu correspondente à página aberta
    if (href === currentPath) {
      link.classList.add('active');
    }
  });

  // Seleciona todos os botões que possuem o atributo data-toggle-password
  // Esses botões são usados para mostrar ou esconder a senha
  document.querySelectorAll('[data-toggle-password]').forEach((button) => {

    // Adiciona um evento de clique em cada botão de mostrar/ocultar senha
    button.addEventListener('click', () => {

      // Pega o seletor do campo de senha informado no atributo data-toggle-password
      const selector = button.getAttribute('data-toggle-password');

      // Localiza o campo de senha correspondente no HTML
      const input = document.querySelector(selector);

      // Localiza o ícone dentro do botão, caso exista
      const icon = button.querySelector('i');

      // Se o campo de senha não for encontrado, a função é encerrada
      if (!input) return;

      // Verifica se a senha já está sendo exibida como texto
      const mostrando = input.type === 'text';

      // Alterna o tipo do campo entre "password" e "text"
      // password: oculta a senha
      // text: mostra a senha
      input.type = mostrando ? 'password' : 'text';

      // Altera o ícone do botão de acordo com o estado da senha
      if (icon) {
        icon.className = mostrando ? 'bi bi-eye' : 'bi bi-eye-slash';
      }

      // Atualiza o texto de acessibilidade do botão
      // Isso ajuda leitores de tela a entenderem a função do botão
      button.setAttribute('aria-label', mostrando ? 'Mostrar senha' : 'Ocultar senha');
    });
  });
});