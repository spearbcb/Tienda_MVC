<?php

session_start();

require_once __DIR__ . "/../../vendor/autoload.php";   // SDK de Mercado Pago (lo genera Composer)
require_once __DIR__ . "/../../conexion.php";           // clase BD (PDO)
require_once __DIR__ . "/../../helpers.php";            // e(), dinero(), carrito_items()

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;

// Solo compra quien inició sesión
if (!usuario_actual()) {
    header("Location: ../../?controlador=usuarios&accion=login");
    exit();
}
MercadoPagoConfig::setAccessToken('APP_USR-2561713825486867-110821-095aab16cd9aded9817b27d1c734c9b9-3823649605');

// 2) Productos y total del carrito (precios leídos de la BD, nunca del navegador)
$items = carrito_items();
$total = array_sum(array_column($items, "subtotal"));
$error = "";
$preference = null;

// 3) Si hay productos, se crea la preferencia (la orden de pago)
if ($items) {
    $productos_mp = [];
    foreach ($items as $i) {
        $productos_mp[] = [
            "id"          => (string)$i["id"],
            "title"       => $i["nombre"],
            "quantity"    => (int)$i["cantidad"],
            "unit_price"  => (float)$i["precio"],
            "currency_id" => "PEN",
        ];
    }

    try {
        $client = new PreferenceClient();
        $preference = $client->create([
            "items" => $productos_mp,
            "back_urls" => [
                "success" => "http://localhost/Tienda/recursos_vistas/pedidos/exito.php",
                "failure" => "http://localhost/Tienda/recursos_vistas/pedidos/checkout.php",
                "pending" => "http://localhost/Tienda/recursos_vistas/pedidos/exito.php",
            ],
        ]);
    } catch (MPApiException $ex) {
        $error = "Mercado Pago rechazó la solicitud: " . json_encode($ex->getApiResponse()->getContent());
    } catch (Throwable $ex) {
        $error = "No se pudo crear la preferencia de pago: " . $ex->getMessage();
    }
}

// Mercado Pago agrega ?status=... cuando devuelve al cliente por la URL "failure"
$status_retorno = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finalizar compra | Tienda MVC</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; padding: 2rem 1rem;
            background: #0f0b17; color: #e9e4f2;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            display: flex; justify-content: center; align-items: flex-start;
        }
        .tarjeta {
            width: 100%; max-width: 560px;
            background: #17121f; border: 1px solid #c084fc; border-radius: 18px;
            padding: 1.75rem; box-shadow: 0 0 30px rgba(192, 132, 252, .18);
        }
        h1 { margin: 0 0 .25rem; font-size: 1.6rem; color: #ffffff; }
        h1 span { color: #c084fc; }
        .sub { margin: 0 0 1.25rem; color: #9b8fb0; font-size: .9rem; }
        ul { list-style: none; margin: 0 0 1rem; padding: 0; }
        li { display: flex; justify-content: space-between; gap: 1rem; padding: .65rem 0; border-bottom: 1px solid #2d2440; }
        .total { display: flex; justify-content: space-between; align-items: center; font-size: 1.3rem; font-weight: 700; margin-bottom: 1.5rem; }
        .total span:last-child { color: #c084fc; }
        .btn-pagar {
            display: block; width: 100%; text-align: center; text-decoration: none;
            background: #c084fc; color: #ffffff; font-weight: 700; font-size: 1.05rem;
            padding: .9rem 1rem; border-radius: 12px;
            box-shadow: 0 6px 18px rgba(192, 132, 252, .35); transition: all .2s;
        }
        .btn-pagar:hover { background: #a855f7; transform: translateY(-1px); }
        .volver { display: block; text-align: center; margin-top: 1rem; color: #c084fc; text-decoration: none; font-size: .9rem; }
        .volver:hover { text-decoration: underline; }
        .nota { margin-top: 1.25rem; text-align: center; color: #8b819c; font-size: .8rem; }
        .aviso { padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .92rem; }
        .aviso.error { background: rgba(248, 113, 113, .12); border: 1px solid #f87171; color: #fecaca; }
        .aviso.warn  { background: rgba(251, 191, 36, .10);  border: 1px solid #fbbf24; color: #fde68a; }
    </style>
</head>
<body>
    <div class="tarjeta">
        <h1>Finalizar <span>compra</span></h1>
        <p class="sub">Revisa tu pedido y paga de forma segura con Mercado Pago.</p>

        <?php if ($status_retorno !== ""): ?>
            <div class="aviso warn">
                El pago no se completó (estado: <strong><?= e($status_retorno) ?></strong>).
                Puedes intentarlo de nuevo con el botón de abajo.
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="aviso error"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if (!$items): ?>
            <div class="aviso warn">Tu carrito está vacío.</div>
            <a class="volver" href="../../?controlador=productos&accion=catalogo">&larr; Ir al catálogo</a>
        <?php else: ?>
            <ul>
                <?php foreach ($items as $i): ?>
                    <li>
                        <span><?= (int)$i["cantidad"] ?> &times; <?= e($i["nombre"]) ?></span>
                        <span><?= dinero($i["subtotal"]) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="total"><span>Total</span><span><?= dinero($total) ?></span></div>

            <?php if ($preference): ?>
                <a class="btn-pagar" href="<?= e($preference->init_point) ?>">Pagar con Mercado Pago</a>
            <?php endif; ?>

            <a class="volver" href="../../?controlador=carrito&accion=ver">&larr; Volver al carrito</a>
            <p class="nota">Entorno de prueba (Sandbox): se usa dinero ficticio.</p>
        <?php endif; ?>
    </div>
</body>
</html>
