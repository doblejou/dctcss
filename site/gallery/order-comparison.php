<?php
$orders = array
(
    [
        'id' => 'DCT-1042',
        'category' => 'Inventario',
        'deadline' => '11:30',
        'blocker' => 'Faltan dos unidades del recambio R-18.',
        'action' => 'Revisar inventario',
        'detail' => 'Comprueba si hay dos unidades del recambio R-18 en la zona de reposición antes de liberar el pedido.',
    ],
    [
        'id' => 'DCT-1043',
        'category' => 'Dirección',
        'deadline' => '13:00',
        'blocker' => 'Falta el número de portal.',
        'action' => 'Comprobar dirección',
        'detail' => 'Pide el número de portal y confirma la dirección completa antes de preparar la etiqueta de envío.',
    ],
    [
        'id' => 'DCT-1044',
        'category' => 'Inventario',
        'deadline' => '16:00',
        'blocker' => 'La última unidad de la pieza P-7 está dañada.',
        'action' => 'Buscar un reemplazo',
        'detail' => 'Aparta la unidad dañada y comprueba si queda una pieza P-7 en el almacén de reserva.',
    ],

);
$totals = array_count_values(array_column($orders, 'category'));
?>
<section class="dct-stack dct-gap-6" id="comparacion-pedidos" aria-labelledby="comparacion-pedidos-title">
  <h2 id="comparacion-pedidos-title">Del panel a la cola de trabajo</h2>
  <p>El encargo: ayudar al equipo de almacén a desbloquear los pedidos que salen hoy. Las dos vistas usan los mismos pedidos de ejemplo y enlazan a las mismas fichas. Ninguna modifica pedidos.</p>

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
          <?php foreach ($totals as $category => $total): ?>
            <div class="dct-card"><div class="dct-card-body">
              <p class="dct-meta"><?= escape($category) ?></p>
              <p class="dct-title"><?= $total ?></p>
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

  <section class="dct-stack" aria-labelledby="pedidos-despues-title">
    <h3 id="pedidos-despues-title">Después: pedidos retenidos por hora de salida</h3>
    <p>La cola muestra qué retiene cada pedido, cuándo sale y qué revisar. El primero es el que tiene menos margen.</p>
    <ol class="site-order-queue">
      <?php foreach ($orders as $order): ?>
        <li>
          <div class="dct-cluster dct-justify-between">
            <div class="dct-stack dct-gap-1">
              <h4 class="dct-title">Pedido <?= escape($order['id']) ?></h4>
              <p><?= escape($order['blocker']) ?></p>
              <p class="dct-meta">Salida a las <time datetime="<?= escape($order['deadline']) ?>"><?= escape($order['deadline']) ?></time></p>
            </div>
            <a class="dct-button dct-is-secondary" href="#ficha-<?= escape($order['id']) ?>">
              <?= escape($order['action']) ?><span class="dct-sr-only"> del pedido <?= escape($order['id']) ?></span>
            </a>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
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
