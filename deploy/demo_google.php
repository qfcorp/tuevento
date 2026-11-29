<?php
declare(strict_types=1);

/**
 * Cuenta de prueba para que Google revise la app de Android "TuEvento" sin ver datos reales.
 * Arma un NEGOCIO DE EJEMPLO aparte («Quinta Ejemplo Google Play», en demo por 1 año, sin pagos de Tukán) con espacios,
 * catálogo, paquetes y 6 eventos de ejemplo, y su dueño revisor.google@tukanec.com. No toca ningún otro negocio.
 *
 *   Crear (o volver a crear con fechas de hoy y contraseña nueva):  php /var/www/tuevento/deploy/demo_google.php crear
 *   Con una contraseña fija (8 letras o más, la misma en todas las apps; no se imprime):
 *       sudo -u www-data env REVISOR_CLAVE=... php /var/www/tuevento/deploy/demo_google.php crear
 *   Borrar (cuando Google ya aprobó la app):                        php /var/www/tuevento/deploy/demo_google.php borrar
 * La contraseña sale UNA sola vez: cópiala en Play Console → Contenido de la app → Acceso a la app.
 * Los mensajes van sin tildes a propósito (se leen bien por SSH desde el celular).
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require dirname(__DIR__) . '/app/bootstrap.php';

use TuEvento\DemoGoogle;

$accion = $argv[1] ?? '';
try {
    if ($accion === 'crear') {
        $r = (new DemoGoogle(db()))->crear();
        echo "\nListo: negocio de ejemplo \"" . DemoGoogle::NEGOCIO . "\" (N. " . $r['negocio_id'] . ") con " . $r['eventos'] . " eventos de ejemplo.\n";
        echo "Es una demo aparte (1 ano, sin pagos): no toca ningun otro negocio.\n";
        echo "\nCopia esto en Google Play Console (Contenido de la app -> Acceso a la app) y en App Store Connect (Informacion para la revision):\n";
        echo "  Usuario:    " . DemoGoogle::CORREO . "\n";
        if (strlen((string) getenv('REVISOR_CLAVE')) >= 8) {   // (29 nov 2026) la clave fija de REVISOR_CLAVE no se imprime
            echo "  Contrasena: la que pusiste en REVISOR_CLAVE (no se muestra)\n";
        } else {
            echo "  Contrasena: " . $r['clave'] . "\n";
            echo "\n(La contrasena no se guarda en ningun lado: si la pierdes, corre otra vez 'crear'.)\n";
        }
        echo "Pruebala entrando en " . (getenv('TUEVENTO_URL') ?: 'https://tuevento.tukanec.com') . "\n\n";
        exit(0);
    }
    if ($accion === 'borrar') {
        $n = (new DemoGoogle(db()))->borrar();
        echo $n ? "Listo: se borro el negocio de ejemplo y el usuario " . DemoGoogle::CORREO . ".\n" : "No habia negocio de ejemplo. Nada que borrar.\n";
        exit(0);
    }
} catch (Throwable $e) {
    fwrite(STDERR, "\nNo se pudo: " . $e->getMessage() . "\n");
    exit(1);
}
echo "Uso: php /var/www/tuevento/deploy/demo_google.php crear | borrar\n";
exit(1);
