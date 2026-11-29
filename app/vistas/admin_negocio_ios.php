<?php
/**
 * Ficha de un negocio en el panel del súper usuario, dentro de la app de iPhone (regla 3.1.1 de Apple, 29 nov 2026; igual que TuGym).
 * Solo lo neutro: quién es, cómo está la cuenta, sus números, «Ver como el negocio (soporte)» y «Nueva contraseña del dueño».
 * Sin plan, precios, pagos, demo, módulos ni WhatsApp para ofrecer el plan: eso se hace desde la web.
 * Variables: $negocio, $claveNueva.
 */
$n = $negocio;
?>
<p><a href="<?= e(url('admin_negocios')) ?>">← Todos los negocios</a></p>
<div class="cabecera tk-titulo-pagina" data-ficha-ios>
    <div><h1><?= e($n['nombre']) ?></h1>
        <p><span class="etq est-<?= e($n['estado_cuenta']) ?>"><?= e(estado_admin_ios((string) $n['estado_cuenta'])) ?></span> · <?= e($n['ciudad']) ?></p></div>
    <?php if (empty($n['eliminado_en'])): ?>
    <form method="post" action="<?= e(url('admin_ver', ['id' => $n['id']])) ?>"><?= campo_csrf() ?>
        <button data-ico="ojo" class="boton tk-boton boton-claro secundario" type="submit">Ver como el negocio (soporte)</button></form>
    <?php endif; ?>
</div>

<?php if ($claveNueva): ?>
    <section class="bloque tk-tarjeta">
        <h2>Nueva contraseña del dueño</h2>
        <p>Correo: <strong><?= e($claveNueva['email']) ?></strong> · Contraseña: <strong class="clave-temporal"><?= e($claveNueva['clave']) ?></strong></p>
        <p class="suave">Se muestra solo esta vez. Envíasela y pídele que la cambie.</p>
    </section>
<?php endif; ?>

<div class="rejilla rejilla-4">
    <div class="bloque tk-tarjeta"><div class="cifra"><?= (int) $n['eventos_30'] ?></div><p class="cifra-nombre">Eventos en 30 días</p></div>
    <div class="bloque tk-tarjeta"><div class="cifra"><?= (int) $n['espacios'] ?></div><p class="cifra-nombre">Espacios</p></div>
    <div class="bloque tk-tarjeta"><div class="cifra"><?= (int) $n['usuarios'] ?></div><p class="cifra-nombre">Usuarios</p></div>
</div>

<section class="bloque tk-tarjeta">
    <h2>Dueño</h2>
    <p><strong><?= e($n['dueno']) ?></strong><br><?= e($n['dueno_email']) ?><?= !empty($n['dueno_telefono']) ? ' · ' . e($n['dueno_telefono']) : '' ?></p>
    <?php if (empty($n['eliminado_en'])): ?>
    <form method="post" action="<?= e(url('admin_negocio', ['id' => $n['id'], 'accion' => 'clave'])) ?>"><?= campo_csrf() ?>
        <button class="boton tk-boton boton-claro secundario boton-chico chico" type="submit" data-confirmar="¿Crear una contraseña nueva para el dueño? La anterior deja de funcionar.">Nueva contraseña</button></form>
    <?php endif; ?>
</section>
