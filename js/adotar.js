async function carregarAdotar() {
  const lista = document.getElementById('lista-animais');
  const aviso = document.getElementById('aviso-animais');

  let animais;
  let offline = false;

  try {
    animais = await getJSONComCache(`${API}/animais.php`);
  } catch (e) {
    console.warn('Servidor indisponível, a usar dados de reserva.', e);
    animais = DADOS_RESERVA.animais;
    offline = true;
  }

  lista.innerHTML = animais.map(cardAnimal).join('');

  if (animais.length === 0) {
    aviso.textContent = 'Neste momento não há animais disponíveis para adoção.';
    aviso.hidden = false;
  } else if (offline) {
    aviso.textContent = 'Está a ver uma lista de exemplo: não foi possível contactar o servidor.';
    aviso.hidden = false;
  }
}

carregarAdotar();