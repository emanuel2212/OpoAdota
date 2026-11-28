const API = 'api';

async function getJSON(url) {
  const resp = await fetch(url);
  if (!resp.ok) throw new Error(`Erro ${resp.status}`);
  return resp.json();
}

// Guarda a última resposta boa e usa-a se o servidor falhar
async function getJSONComCache(url) {
  try {
    const dados = await getJSON(url);
    try { localStorage.setItem('cache:' + url, JSON.stringify(dados)); } catch {}
    return dados;
  } catch (e) {
    let guardado = null;
    try { guardado = localStorage.getItem('cache:' + url); } catch {}
    if (guardado) return JSON.parse(guardado);
    throw e;
  }
}