<?php
// Acesso à base de dados com PDO e consultas preparadas (SQL em sql/opoadota.sql).
// Todas as funções recebem a ligação ($ligacao, criada em includes/database.php).

const SQL_ANIMAIS = 'SELECT a.id, a.nome, e.nome AS especie, e.classe, a.idade_meses,
                            a.localizacao AS local, a.porte, a.descricao, a.vacinado,
                            a.esterilizado, a.foto, a.objetivo, a.angariado
                     FROM animais a
                     JOIN especies e ON e.id = a.especie_id';

// Converte os tipos vindos do MySQL (tudo texto) para int/bool/float
function normalizar_animal(array $a): array
{
    $a['id'] = (int) $a['id'];
    $a['idade_meses'] = (int) $a['idade_meses'];
    $a['vacinado'] = (bool) $a['vacinado'];
    $a['esterilizado'] = (bool) $a['esterilizado'];
    $a['objetivo'] = (float) $a['objetivo'];
    $a['angariado'] = (float) $a['angariado'];
    return $a;
}

function listar_animais(PDO $ligacao, ?int $limite = null): array
{
    $sql = SQL_ANIMAIS . ' ORDER BY a.id ASC';
    if ($limite !== null) {
        $sql .= ' LIMIT ' . (int) $limite;
    }
    $animais = [];
    foreach ($ligacao->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $linha) {
        $animais[] = normalizar_animal($linha);
    }
    return $animais;
}

function procurar_animal(PDO $ligacao, int $id): ?array
{
    $consulta = $ligacao->prepare(SQL_ANIMAIS . ' WHERE a.id = ?');
    $consulta->execute([$id]);
    $linha = $consulta->fetch(PDO::FETCH_ASSOC);
    return $linha ? normalizar_animal($linha) : null;
}

function listar_perdidos(PDO $ligacao, ?int $limite = null): array
{
    $sql = 'SELECT id, nome, localizacao AS local, data_visto, contacto, foto
            FROM perdidos
            ORDER BY data_visto DESC, id DESC';
    if ($limite !== null) {
        $sql .= ' LIMIT ' . (int) $limite;
    }
    return $ligacao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function inserir_pedido_adocao(PDO $ligacao, int $animal_id, string $nome, string $contacto, string $mensagem): void
{
    $consulta = $ligacao->prepare(
        'INSERT INTO pedidos_adocao (animal_id, nome, contacto, mensagem) VALUES (?, ?, ?, ?)'
    );
    $consulta->execute([$animal_id, $nome, $contacto, $mensagem]);
}

function inserir_perdido(PDO $ligacao, string $nome, string $local, string $contacto, string $descricao): void
{
    $consulta = $ligacao->prepare(
        'INSERT INTO perdidos (nome, localizacao, data_visto, contacto, descricao)
         VALUES (?, ?, CURRENT_DATE, ?, ?)'
    );
    $consulta->execute([$nome, $local, $contacto, $descricao]);
}

// Grava a doação e soma-a ao valor angariado (as duas operações em transação)
function registar_doacao(PDO $ligacao, int $animal_id, float $valor, bool $anonima): void
{
    $ligacao->beginTransaction();
    try {
        $ligacao->prepare('INSERT INTO doacoes (animal_id, valor, anonima) VALUES (?, ?, ?)')
                ->execute([$animal_id, $valor, $anonima ? 1 : 0]);
        $ligacao->prepare('UPDATE animais SET angariado = angariado + ? WHERE id = ?')
                ->execute([$valor, $animal_id]);
        $ligacao->commit();
    } catch (PDOException $erro) {
        $ligacao->rollBack();
        throw $erro;
    }
}
