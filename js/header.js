function marcarMenuAtivo() {
  const atual = location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('nav a[href]').forEach(a => {
    if (a.getAttribute('href') === atual) a.classList.add('ativo');
  });
}

async function carregarSessao() {
  const li = document.getElementById('menu-auth');
  if (!li) return;
  try {
    const s = await getJSON(`${API}/sessao.php`);
    if (!s.logado) return;
    li.className = 'menu-utilizador';
    li.innerHTML = `
      <a href="#" class="btn-ajudar">${esc(s.nome)} ▼</a>
      <div class="menu-dropdown"><a href="logout.php">Sair</a></div>`;
    li.querySelector('a').addEventListener('click', e => {
      e.preventDefault();
      li.querySelector('.menu-dropdown').classList.toggle('mostrar');
    });
  } catch (e) {
    // servidor desligado: fica o botão "Entrar" e o site continua a funcionar
  }
}

marcarMenuAtivo();
carregarSessao();