async function carregarInicio() {
  const elAnimais  = document.getElementById('destaques');
  const elPerdidos = document.getElementById('ultimos-perdidos');

  let animais, perdidos;
  try {
    [animais, perdidos] = await Promise.all([
      getJSONComCache(`${API}/animais.php?limite=2`),
      getJSONComCache(`${API}/perdidos.php?limite=2`),
    ]);
  } catch (e) {
    console.warn('Servidor indisponível, a usar dados de reserva.', e);
    animais  = DADOS_RESERVA.animais.slice(0, 2);
    perdidos = DADOS_RESERVA.perdidos.slice(0, 2);
  }

  elAnimais.innerHTML  = animais.map(cardAnimal).join('');
  elPerdidos.innerHTML = perdidos.map(p => cardPerdido(p)).join('');
}

carregarInicio();