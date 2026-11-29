<?php
// App de iPhone (regla 3.1.1 de Apple, 29 nov 2026): el resumen trae ingresos, demos y pedidos de Tukán; en la app se va a la lista
if (en_app_ios()) redirigir('admin_negocios');
$panel = new TuEvento\PanelTukan(db());
$pedidosDemo = new TuEvento\PedidosDemo(db());
if (es_post()) {   // pedido de demo: contactado o descartado
    verificar_csrf();
    try {
        $pid = (int) ($_POST['pedido'] ?? 0);
        $estado = ($_POST['estado'] ?? '') === 'descartada' ? 'descartada' : 'contactada';
        $pedidosDemo->marcar($pid, $estado);
        registrar_admin('Pedido de demo N.º ' . $pid . ': ' . TuEvento\PedidosDemo::ESTADOS[$estado]);
        aviso('Pedido de demo marcado como ' . mb_strtolower(TuEvento\PedidosDemo::ESTADOS[$estado]) . '.');
    } catch (RuntimeException $e) {
        aviso($e->getMessage(), 'error');
    }
    redirigir('admin');
}
$r = $panel->resumen();
$registro = $panel->registro(null, 12);
$pedidos = $pedidosDemo->abiertos();
vista_admin('admin', compact('r', 'registro', 'pedidos'), 'Resumen · Panel Tukán');
