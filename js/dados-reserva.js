// Só é usado se a API e a cache falharem
const diasAtras = n => new Date(Date.now() - n * 86400000).toISOString().slice(0, 10);
const FOTO_RESERVA = 'img/perdidos/perdido1.jpg';

const DADOS_RESERVA = {
  animais: [
    { id: 1, nome: 'Bolota', especie: 'Cão',    classe: 'cao',   idade_meses: 24, local: 'Porto',              porte: 'médio',   vacinado: true, esterilizado: true,  foto: FOTO_RESERVA, objetivo: 0, angariado: 0 },
    { id: 2, nome: 'Nino',   especie: 'Coelho', classe: 'outro', idade_meses: 12, local: 'Braga',              porte: 'pequeno', vacinado: true, esterilizado: false, foto: FOTO_RESERVA, objetivo: 0, angariado: 0 },
    { id: 3, nome: 'Mimi',   especie: 'Gato',   classe: 'gato',  idade_meses: 8,  local: 'Gaia',               porte: 'pequeno', vacinado: true, esterilizado: false, foto: FOTO_RESERVA, objetivo: 0, angariado: 0 },
    { id: 4, nome: 'Rex',    especie: 'Cão',    classe: 'cao',   idade_meses: 60, local: 'Matosinhos',         porte: 'grande',  vacinado: true, esterilizado: true,  foto: FOTO_RESERVA, objetivo: 0, angariado: 0 },
    { id: 5, nome: 'Simba',  especie: 'Gato',   classe: 'gato',  idade_meses: 36, local: 'Vila do Conde',      porte: 'médio',   vacinado: true, esterilizado: true,  foto: FOTO_RESERVA, objetivo: 0, angariado: 0 },
    { id: 6, nome: 'Filipa', especie: 'Cão',    classe: 'cao',   idade_meses: 48, local: 'Vila Nova de Gaia',  porte: 'médio',   vacinado: true, esterilizado: true,  foto: FOTO_RESERVA, objetivo: 0, angariado: 0 },
  ],
  perdidos: [
    { id: 1, nome: 'Toto', local: 'Vila Nova de Gaia', data_visto: diasAtras(2), contacto: '', foto: FOTO_RESERVA },
    { id: 2, nome: 'Luna', local: 'Porto (Bonfim)',    data_visto: diasAtras(5), contacto: '', foto: FOTO_RESERVA },
  ],
};