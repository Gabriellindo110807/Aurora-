<h1><?=$t('order.history_title')?></h1>
<?php if (!empty($orders)): ?>
  <?php foreach ($orders as $o): ?>
    <div style="border:1px solid #eee;padding:12px;border-radius:10px;margin-bottom:12px">
      <div><strong>#<?= (int)$o['id'] ?></strong> — <?= htmlspecialchars($o['created_at']) ?> — R$ <?= number_format($o['total_amount'], 2, ',', '.') ?></div>
      <details>
        <summary><?=$t('order.items')?></summary>
        <pre style="white-space:pre-wrap"><?= htmlspecialchars($o['items']) ?></pre>
      </details>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p><?=$t('order.no_history')?></p>
<?php endif; ?>
