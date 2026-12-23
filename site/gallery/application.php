<?php
$reportFilters = <<<'HTML'
<form action="/informes" method="get">
  <fieldset class="dct-fieldset">
    <legend class="dct-legend">Qué incluir</legend>
    <div class="dct-field">
      <label class="dct-label" for="application-period">Periodo</label>
      <select class="dct-select" id="application-period" name="period">
        <option value="shift">Este turno</option>
        <option value="today">Hoy</option>
        <option value="week">Esta semana</option>
      </select>
    </div>
    <div class="dct-field">
      <label class="dct-label" for="application-owner">Responsable</label>
      <input class="dct-input" id="application-owner" name="owner" type="search" placeholder="Nombre o equipo">
    </div>
    <label class="dct-switch">
      <input name="risk-only" type="checkbox" role="switch">
      <span>Incluir solo pedidos retenidos</span>
    </label>
  </fieldset>
</form>
HTML;
?>

<section class="dct-stack site-gallery-section" id="aplicacion-demo" aria-labelledby="aplicacion-demo-title">
  <h2 class="dct-title" id="aplicacion-demo-title">Mesa de expediciones</h2>
  <p id="alcance">El pedido DCT-1043 está retenido. Averigua qué falta antes de las 15:20 y prepara el informe para el siguiente turno.</p>
  <div class="dct-cluster">
    <a class="dct-button dct-is-primary dct-is-hover-elevated" href="#application-orders">Ver la cola</a>
    <a class="dct-button" href="#application-detail">Abrir DCT-1043</a>
  </div>

  <div class="dct-card" id="application-preview">
    <div class="dct-card-body dct-p-3">
      <nav class="dct-navbar dct-is-inverse" aria-label="Mesa de expediciones" data-dct-density="compact">
        <a class="dct-navbar-brand" href="#aplicacion-demo">Muelle Norte</a>
        <div class="dct-navbar-menu dct-cluster dct-gap-1">
          <a class="dct-navbar-item" href="#application-orders">Cola</a>
          <a class="dct-navbar-item" href="#application-detail">Ficha</a>
          <a class="dct-navbar-item" href="#application-settings">Informe</a>
          <div class="dct-navbar-actions">
            <button class="dct-button dct-is-small" type="button" popovertarget="application-shift">Nota de turno</button>
          </div>
        </div>
      </nav>

      <div class="dct-popover" id="application-shift" popover>
        <p class="dct-title">Nota de turno</p>
        <p>El transportista recoge a las 16:00. Los pedidos posteriores pasan al siguiente corte.</p>
        <button class="dct-button dct-is-small" type="button" popovertarget="application-shift" popovertargetaction="hide">Cerrar nota</button>
      </div>

      <div class="dct-main dct-stack dct-gap-5">
        <header class="dct-cluster dct-justify-between">
          <div>
            <p class="dct-meta">Turno de tarde · Próximo corte a las 16:00</p>
            <h3 class="dct-display">Qué sale hoy</h3>
          </div>
          <span class="dct-badge dct-is-warning">1 pedido retenido</span>
        </header>

        <section class="dct-stack" id="application-orders" aria-labelledby="application-orders-title">
          <h4 class="dct-title" id="application-orders-title">Cola por hora de salida</h4>
          <p class="dct-help" id="application-orders-help">En pantallas estrechas, desplaza la tabla para consultar el cliente y el importe.</p>
          <div class="dct-table-wrap" tabindex="0" role="region" aria-labelledby="application-orders-caption" aria-describedby="application-orders-help">
            <table class="dct-table dct-is-hoverable">
              <caption class="dct-table-caption" id="application-orders-caption">Pedidos del corte de las 16:00</caption>
              <thead>
                <tr>
                  <th scope="col">Pedido</th>
                  <th scope="col">Salida</th>
                  <th scope="col">Qué falta</th>
                  <th scope="col">Cliente</th>
                  <th class="dct-is-numeric" scope="col">Importe</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th scope="row"><a href="#application-detail">DCT-1043</a></th>
                  <td>15:20</td>
                  <td><span class="dct-badge dct-is-warning">Retenido</span> · confirmar inventario</td>
                  <td>Cooperativa del Norte</td>
                  <td class="dct-is-numeric">128,00 €</td>
                </tr>
                <tr>
                  <th scope="row">DCT-1044</th>
                  <td>15:40</td>
                  <td>En preparación · cerrar embalaje</td>
                  <td>Laboratorio Hamilton</td>
                  <td class="dct-is-numeric">215,00 €</td>
                </tr>
                <tr>
                  <th scope="row">DCT-1045</th>
                  <td>15:50</td>
                  <td>Listo · recoger en el muelle</td>
                  <td>Taller Litoral</td>
                  <td class="dct-is-numeric">84,50 €</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <article class="dct-stack dct-gap-3" id="application-detail" aria-labelledby="application-detail-title" tabindex="-1">
          <header class="dct-stack dct-gap-1">
            <p class="dct-meta">Pedido DCT-1043 · Cooperativa del Norte</p>
            <h4 class="dct-title" id="application-detail-title">Confirmar inventario antes de las 15:20</h4>
          </header>
          <dl class="dct-detail-list">
            <div class="dct-detail-pair"><dt>Estado</dt><dd>Retenido</dd></div>
            <div class="dct-detail-pair"><dt>Importe</dt><dd>128,00 €</dd></div>
            <div class="dct-detail-pair"><dt>Responsable</dt><dd>Equipo de almacén</dd></div>
            <div class="dct-detail-pair"><dt>Contacto</dt><dd>coordinaciondeexpedicionesdelnorte@example.com</dd></div>
          </dl>
          <aside class="dct-message dct-is-warning" aria-labelledby="application-warning-title">
            <div class="dct-message-body">
              <p class="dct-message-title" id="application-warning-title">Faltan dos unidades del lote B12</p>
              <p class="dct-message-content">El recuento marca 10 de 12. Confirma la reserva antes de entregar el pedido al transportista.</p>
            </div>
          </aside>
          <details class="dct-disclosure">
            <summary class="dct-disclosure-summary">Ver el último movimiento</summary>
            <div class="dct-disclosure-content"><p>A las 14:05, el equipo movió 10 unidades a la zona de expedición. La reserva de las otras dos sigue pendiente.</p></div>
          </details>
        </article>

        <section class="dct-grid" aria-label="Cierre de turno">
          <article class="dct-stack dct-gap-3" id="application-settings" data-dct-density="compact" aria-labelledby="application-settings-title">
            <h4 class="dct-title" id="application-settings-title">Filtros del informe</h4><?= inert_form_preview($reportFilters) ?>
          </article>
          <article class="dct-stack dct-gap-3" aria-labelledby="application-report-title">
            <header class="dct-stack dct-gap-1">
              <p class="dct-meta">Relevo</p>
              <h4 class="dct-title" id="application-report-title">Informe del turno</h4>
            </header>
            <div class="dct-content">
              <p>Deja constancia de los pedidos retenidos para que el siguiente turno sepa qué revisar.</p>
            </div>
            <div class="dct-cluster">
              <button hidden class="dct-button dct-is-primary" id="application-dialog-trigger" type="button" aria-haspopup="dialog" aria-controls="application-dialog">Revisar publicación</button>
              <noscript>El siguiente turno recibiría el informe. Esta demostración no envía datos.</noscript>
            </div>
          </article>
        </section>

        <dialog class="dct-dialog" id="application-dialog" aria-labelledby="application-dialog-title">
          <header class="dct-dialog-header">
            <h3 class="dct-dialog-title" id="application-dialog-title">Publicar el informe del turno</h3>
          </header>
          <div class="dct-dialog-body">
            <p id="report-summary"></p>
            <p>Esta demostración no envía datos al siguiente turno.</p>
          </div>
          <form class="dct-dialog-actions" method="dialog">
            <button class="dct-button" type="submit" value="cancel">Cancelar</button>
            <button class="dct-button dct-is-primary" type="submit" value="publish">Simular publicación</button>
          </form>
        </dialog>
      </div>
    </div>
  </div>
</section>
