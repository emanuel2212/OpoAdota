<?php /* Cartão de animal perdido. Espera $perdido e $completo (true = mostra contacto). */ ?>
        <div class="card">
          <div class="foto">
            <img src="<?= e(foto_perdido($perdido)) ?>" onerror="this.onerror=null;this.src='img/perdidos/perdido1.jpg'" alt="<?= e($perdido['nome']) ?>, animal perdido visto em <?= e($perdido['local']) ?>">
          </div>
          <div class="info">
            <span class="tag urgente">Perdido</span>
            <h3><?= e($perdido['nome']) ?></h3>
            <p class="meta">Visto em <?= e($perdido['local']) ?> · <?= e(tempo_decorrido($perdido['data_visto'])) ?></p>
<?php if ($completo): ?>
            <p class="meta">Contacto: <?= e($perdido['contacto']) ?></p>
<?php else: ?>
            <a href="perdidos.php" class="btn-card">Ver detalhes →</a>
<?php endif; ?>
          </div>
        </div>
