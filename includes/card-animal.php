<?php /* Cartão de animal para adoção. Espera a variável $animal. */ ?>
        <div class="card <?= e($animal['classe']) ?>">
          <div class="foto">
            <img src="<?= e(foto_animal($animal)) ?>" onerror="this.onerror=null;this.src='img/perdidos/perdido1.jpg'" alt="<?= e($animal['nome']) ?>, <?= e(mb_strtolower($animal['especie'])) ?> de <?= e(formatar_idade($animal['idade_meses'])) ?> disponível para adoção em <?= e($animal['local']) ?>">
          </div>
          <div class="info">
            <span class="tag"><?= e($animal['especie']) ?></span>
            <h3><?= e($animal['nome']) ?></h3>
            <p class="meta"><?= e(formatar_idade($animal['idade_meses'])) ?> · <?= e($animal['local']) ?></p>
            <a href="animal.php?id=<?= (int) $animal['id'] ?>" class="btn-card">Ver mais →</a>
          </div>
        </div>
