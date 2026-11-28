const FOTO_PADRAO = 'img/perdidos/perdido1.jpg';

function esc(t) {
  const d = document.createElement('div');
  d.textContent = t ?? '';
  return d.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

function formatarIdade(meses) {
  if (meses < 12) return `${meses} ${meses === 1 ? 'mês' : 'meses'}`;
  const anos = Math.floor(meses / 12);
  return `${anos} ${anos === 1 ? 'ano' : 'anos'}`;
}

function tempoDecorrido(data) {
  const dias = Math.floor((Date.now() - new Date(data + 'T00:00:00')) / 86400000);
  if (dias <= 0) return 'hoje';
  if (dias === 1) return 'há 1 dia';
  if (dias < 7) return `há ${dias} dias`;
  const semanas = Math.floor(dias / 7);
  return `há ${semanas} ${semanas === 1 ? 'semana' : 'semanas'}`;
}

const SEM_FOTO = `onerror="this.onerror=null;this.src='${FOTO_PADRAO}'"`;

function cardAnimal(a) {
  return `
        <div class="card ${esc(a.classe)}">
          <div class="foto">
            <img src="${esc(a.foto || FOTO_PADRAO)}" ${SEM_FOTO} alt="${esc(a.nome)}, ${esc(a.especie.toLowerCase())} de ${esc(formatarIdade(a.idade_meses))} disponível para adoção em ${esc(a.local)}">
          </div>
          <div class="info">
            <span class="tag">${esc(a.especie)}</span>
            <h3>${esc(a.nome)}</h3>
            <p class="meta">${esc(formatarIdade(a.idade_meses))} · ${esc(a.local)}</p>
            <a href="animal.html?id=${Number(a.id)}" class="btn-card">Ver mais →</a>
          </div>
        </div>`;
}

function cardPerdido(p, completo = false) {
  return `
        <div class="card">
          <div class="foto">
            <img src="${esc(p.foto || FOTO_PADRAO)}" ${SEM_FOTO} alt="${esc(p.nome)}, animal perdido visto em ${esc(p.local)}">
          </div>
          <div class="info">
            <span class="tag urgente">Perdido</span>
            <h3>${esc(p.nome)}</h3>
            <p class="meta">Visto em ${esc(p.local)} · ${esc(tempoDecorrido(p.data_visto))}</p>
            ${completo
              ? `<p class="meta">Contacto: ${esc(p.contacto)}</p>`
              : `<a href="perdidos.html" class="btn-card">Ver detalhes →</a>`}
          </div>
        </div>`;
}