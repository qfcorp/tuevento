<?php
declare(strict_types=1);

/**
 * Menú de TuEvento (identidad gráfica común Tukán, docs/LINEA_GRAFICA.md). UNA sola definición para el menú de la izquierda
 * y la pantalla «Más». Devuelve los grupos: [título, [[ruta, texto, emoji, ayuda corta], …]].
 * Ninguna opción va sin emoji. Los módulos apagados y los permisos del usuario quitan opciones, igual que antes.
 */
function tk_menu(array $u): array
{
    $coord = $u['rol'] === 'coordinador';
    $admin = es_admin_total($u);
    $mod = fn(string $id): bool => modulo_activo($u, $id);

    $principal = [['inicio', 'Inicio', '📊', 'Lo de hoy y las cifras del mes'], ['calendario', 'Calendario', '📅', 'Fechas libres y ocupadas'],
                  ['eventos', 'Eventos', '🎉', 'Consultas, cotizados y vendidos'], ['notificaciones', 'Avisos', '🔔', 'Pagos, firmas y consultas nuevas']];

    $ventas = [];
    if (!$coord) {
        $ventas[] = ['clientes', 'Clientes', '👥', 'Fichas e historial'];
        $ventas[] = ['seguimiento', 'Seguimiento', '📞', 'Llamadas y visitas pendientes'];
        $ventas[] = ['mensajes', 'Mensajes por WhatsApp', '💬', 'Recordatorios listos para enviar'];
        $ventas[] = ['catalogo', 'Catálogo y precios', '🏷️', 'Menús, bebidas, decoración…'];
        if ($mod('paquetes')) $ventas[] = ['paquetes', 'Paquetes', '📦', 'Boda Oro, Quince años…'];
        if ($mod('cuestionarios')) $ventas[] = ['extras', 'Extras del portal', '🎁', 'Lo que el cliente pide en línea: hora extra, fotocabina…'];
        if ($mod('metas') && $admin) $ventas[] = ['metas', 'Metas de ventas', '🎯', 'Cuánto quieres vender cada mes'];
    }

    $dinero = [];
    if (!$coord) {
        $dinero[] = ['cobros', 'Cobros', '💳', 'Lo que te deben y lo que ya cobraste'];
        if ($mod('proveedores')) $dinero[] = ['por_pagar', 'Por pagar', '🧾', 'Lo que debes a proveedores y cuándo vence'];
        $dinero[] = ['reportes', 'Reportes', '📈', 'Ventas, cobranza, ocupación'];
    }

    $operacion = [['espacios', 'Espacios', '🏛️', 'Salones, jardines, fechas cerradas']];
    if ($mod('plano')) $operacion[] = ['plano', 'Planos del salón', '🗺️', 'Distribución de mesas de cada espacio'];
    if ($mod('dia_evento')) $operacion[] = ['personal', 'Personal', '🧑‍🍳', 'Meseros, cocina, seguridad'];
    if ($mod('proveedores')) $operacion[] = ['proveedores', 'Proveedores', '🚚', 'DJ, fotógrafos, floristas'];
    if ($mod('incidencias')) $operacion[] = ['incidencias', 'Incidencias', '⚠️', 'Problemas de los eventos y cómo se resolvieron'];
    if ($mod('mobiliario')) $operacion[] = ['mobiliario', 'Mobiliario', '🪑', 'Sillas, mesas, mantelería'];

    $config = [];
    if ($admin) {
        $config[] = ['configuracion', 'Configuración', '⚙️', 'Datos, reglas, cobros, página pública'];
        if ($mod('contratos')) $config[] = ['contrato', 'Plantillas de contrato', '✍️', 'Cláusulas y variables del contrato'];
        if ($mod('cuestionarios')) $config[] = ['cuestionarios', 'Formularios del evento', '📋', 'Preguntas para el cliente por tipo de evento'];
        $config[] = ['usuarios', 'Usuarios', '🧑‍💼', 'Vendedores y coordinadores'];
        if ($mod('facturacion') || !en_app_ios()) $config[] = ['tufactura', 'Factura electrónica', '🧾', en_app_ios() ? 'Factura del SRI de cada pago' : 'Factura del SRI de cada pago, con TuFactura'];   // iPhone: solo si ya la tiene
        $config[] = ['planes', 'Mi plan', '⭐', en_app_tienda() ? 'Tu plan y tus módulos' : 'Tus módulos, lo que pagas y lo que puedes agregar'];
    }
    if ($mod('acortador')) $config[] = ['acortador', 'Achicar enlaces', '🔗', 'Enlaces cortos para WhatsApp, redes y QR'];   // 🔗 módulo «acortador» (todos los usuarios)
    $config[] = ['mi_cuenta', 'Mi cuenta', '👤', 'Contraseña y Telegram'];
    $config[] = ['ayuda', 'Ayuda', '❓', 'Pregunte cómo hacer algo y le respondemos al instante'];

    return array_values(array_filter([['Principal', $principal], ['Ventas', $ventas], ['Dinero', $dinero], ['Operación', $operacion], ['Configuración', $config]], fn($g) => $g[1]));
}

/** A qué opción del menú pertenece la pantalla actual (las pantallas de adentro marcan a su «madre»). */
function tk_menu_actual(string $ruta, bool $conId): string
{
    static $madre = [
        'evento' => 'eventos', 'evento_nuevo' => 'eventos', 'evento_editar' => 'eventos', 'cotizacion' => 'eventos', 'evento_pagos' => 'eventos',
        'evento_dia' => 'eventos', 'invitados' => 'eventos', 'evento_formulario' => 'eventos', 'ia_cotizacion' => 'eventos',
        'cliente' => 'clientes', 'proveedor' => 'proveedores', 'compras' => 'proveedores', 'compra' => 'proveedores', 'puntaje_proveedores' => 'proveedores',
    ];
    if (in_array($ruta, ['contrato', 'plano'], true) && $conId) return 'eventos';   // el contrato y el plano DE un evento
    return $madre[$ruta] ?? $ruta;
}

/** Iniciales de un nombre: «Dimitry Quishpe» → «DQ». */
function tk_iniciales(string $nombre): string
{
    $p = preg_split('/\s+/', trim($nombre)) ?: [];
    $i = mb_substr($p[0] ?? '', 0, 1) . mb_substr($p[1] ?? '', 0, 1);
    return mb_strtoupper($i !== '' ? $i : '?');
}

/**
 * Menú del SUPERADMINISTRADOR (Panel Tukán de TuEvento, 29 nov 2026): misma forma que tk_menu() para usar el kit común.
 * Una sola definición para el menú de la izquierda y para los botones grandes del Inicio del panel.
 */
function tk_menu_admin(): array
{
    if (en_app_ios()) {   // App de iPhone (regla 3.1.1 de Apple, 29 nov 2026): sin Inicio (ingresos y demos), Nueva demo ni Planes y precios
        return [['Clientes', [['admin_negocios', 'Negocios', '🏢', 'Todos los clientes y entrar a su panel']]],
                ['Ajustes', [['admin_faq', 'Preguntas IA', '🤖', 'Preguntas frecuentes del asistente de ayuda']]]];
    }
    return [
        ['Principal', [['admin', 'Inicio', '🏠', 'Cifras del mes y pedidos de demo']]],
        ['Clientes', [['admin_negocios', 'Negocios', '🏢', 'Todos los salones: plan, módulos y entrar a su panel'],
                      ['admin_nuevo', 'Nueva demo', '➕', 'Crear una demo para un cliente']]],
        ['Ventas y ajustes', [['admin_planes', 'Planes y precios', '💳', 'Precios, módulos y planes del programa'],
                              ['admin_faq', 'Preguntas IA', '🤖', 'Preguntas frecuentes del asistente de ayuda']]],
    ];
}

/** A qué opción del menú del súper pertenece la pantalla actual. */
function tk_menu_admin_actual(string $ruta): string
{
    return ['admin_negocio' => 'admin_negocios', 'admin_ver' => 'admin_negocios', 'admin_entrar' => 'admin_negocios'][$ruta] ?? $ruta;
}

/** Botones grandes con ícono para ir a cada sección, todos en una sola rejilla (3 columnas en celular, 6 en escritorio). $contadores: ruta => número. */
function tk_botones_ir(array $menu, array $contadores = [], string $sin = ''): string
{
    $h = '<section class="tk-ir-seccion"><h2 class="tk-ir-titulo">Ir a</h2><div class="tk-ir">';
    foreach ($menu as [, $opciones]) {
        foreach ($opciones as [$r, $texto, $emoji, $ayuda]) {
            if ($r === $sin) continue;
            $n = (int) ($contadores[$r] ?? 0);
            $h .= '<a class="tk-ir-boton" href="' . e(url($r)) . '"><span class="tk-ir-ico" aria-hidden="true">' . $emoji . '</span><b>' . e($texto) . '</b>'
                . ($ayuda !== '' ? '<small>' . e($ayuda) . '</small>' : '') . ($n > 0 ? '<span class="tk-globito">' . $n . '</span>' : '') . '</a>';
        }
    }
    return $h . '</div></section>';
}
