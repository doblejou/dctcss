<?php

declare(strict_types=1);

return array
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
