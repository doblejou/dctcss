<?php
$orders = require __DIR__ . '/orders.php';
$ordersByCause = array();
foreach ($orders as $order)
{
    $ordersByCause[$order['category']][] = $order;
}

$renderOrder = static function (array $order): void
{
?>
  <li>
    <div class="dct-cluster dct-justify-between">
      <div class="dct-stack dct-gap-1">
        <p class="dct-title">Pedido <?= escape($order['id']) ?></p>
        <p><?= escape($order['blocker']) ?></p>
        <p class="dct-meta">Salida a las <time datetime="<?= escape($order['deadline']) ?>"><?= escape($order['deadline']) ?></time></p>
      </div>
      <a class="dct-button dct-is-secondary" href="#ficha-<?= escape($order['id']) ?>">
        <?= escape($order['action']) ?><span class="dct-sr-only"> · Pedido <?= escape($order['id']) ?></span>
      </a>
    </div>
  </li>
<?php
};
?>
<section class="dct-stack dct-gap-6" id="comparacion-pedidos" aria-labelledby="comparacion-pedidos-title">
  <h2 id="comparacion-pedidos-title">Del panel a la cola de trabajo</h2>
  <p>El encargo: ayudar al equipo de almacén a desbloquear los pedidos que salen hoy. Las vistas usan los mismos pedidos de ejemplo y enlazan a las mismas fichas. Ninguna modifica pedidos.</p>
  <div class="dct-cluster">
    <a href="#pedidos-por-hora">Ver cola por hora</a>
    <a href="#pedidos-por-causa">Ver grupos por causa</a>
  </div>

  <section class="dct-stack" aria-labelledby="pedidos-antes-title">
    <h3 id="pedidos-antes-title">Antes: resumen del almacén</h3>
    <p>Los totales indican cuántos pedidos están retenidos. Para decidir por cuál empezar, hay que abrir sus fichas.</p>
    <div class="dct-card">
      <div class="dct-card-body dct-stack">
        <div class="dct-grid">
          <div class="dct-card"><div class="dct-card-body">
            <p class="dct-meta">Retenidos</p>
            <p class="dct-title"><?= count($orders) ?></p>
          </div></div>
          <?php foreach ($ordersByCause as $category => $group): ?>
            <div class="dct-card"><div class="dct-card-body">
              <p class="dct-meta"><?= escape($category) ?></p>
              <p class="dct-title"><?= count($group) ?></p>
            </div></div>
          <?php endforeach; ?>
        </div>
        <div class="dct-cluster">
          <?php foreach ($orders as $order): ?>
            <a href="#ficha-<?= escape($order['id']) ?>">Pedido <?= escape($order['id']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="dct-stack" id="pedidos-por-hora" aria-labelledby="pedidos-despues-title">
    <h3 id="pedidos-despues-title">Después: pedidos retenidos por hora de salida</h3>
    <p>Si una persona resuelve todos los bloqueos, la cola le dice por dónde empezar: el primer pedido es el que sale antes.</p>
    <ol class="site-order-queue">
      <?php foreach ($orders as $order): ?>
        <?php $renderOrder($order); ?>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="dct-stack" id="pedidos-por-causa" aria-labelledby="pedidos-por-causa-title">
    <h3 id="pedidos-por-causa-title">Alternativa: pedidos retenidos por causa</h3>
    <p>Si inventario y atención al cliente se reparten el trabajo, cada equipo empieza por su grupo. Los horarios mantienen la prioridad dentro de cada grupo, no en la vista entera.</p>
    <?php foreach ($ordersByCause as $category => $group): ?>
      <div class="dct-stack dct-gap-2">
        <h4><?= escape($category) ?></h4>
        <ul class="site-order-queue">
          <?php foreach ($group as $order): ?>
            <?php $renderOrder($order); ?>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </section>

  <section class="dct-stack" aria-labelledby="pedidos-fichas-title">
    <h3 id="pedidos-fichas-title">Fichas de los pedidos de ejemplo</h3>
    <dl class="site-order-queue">
      <?php foreach ($orders as $order): ?>
        <div class="dct-stack dct-gap-1">
          <dt class="dct-title" id="ficha-<?= escape($order['id']) ?>" tabindex="-1">Pedido <?= escape($order['id']) ?></dt>
          <dd><?= escape($order['blocker']) ?> Salida: <?= escape($order['deadline']) ?>. <?= escape($order['detail']) ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </section>
</section>
