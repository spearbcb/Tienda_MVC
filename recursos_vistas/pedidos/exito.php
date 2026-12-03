<?php
// recursos_vistas/pedidos/exito.php
// Página a la que Mercado Pago devuelve al cliente (back_urls success y pending)

session_start();
require_once __DIR__ . "/../../helpers.php";   // e()

// Mercado Pago agrega estos datos a la URL: exito.php?status=approved&payment_id=123...
$status     = $_GET["status"] ?? "desconocido";
$payment_id = $_GET["payment_id"] ?? "-";
if ($payment_id === "" || $payment_id === "null") {
    $payment_id = "-";
}

[$icono, $titulo, $mensaje, $color] = match ($status) {
    "approved" => ["✔", "¡Pago aprobado!", "Tu pago de prueba fue aprobado. ¡Gracias por tu compra!", "#4ade80"],
    "pending", "in_process" => ["⏳", "Pago pendiente", "Tu pago quedó pendiente de confirmación.", "#fbbf24"],
    "rejected" => ["✖", "Pago rechazado", "El pago fue rechazado. Puedes intentarlo nuevamente.", "#f87171"],
    default => ["?", "Estado desconocido", "No recibimos el estado del pago.", "#c084fc"],
};

// Si el pago fue aprobado, el carrito ya cumplió su función
if ($status === "approved") {
    unset($_SESSION["carrito"]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultado del pago | Tienda MVC</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; padding: 1rem;
            background: #0f0b17; color: #e9e4f2;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            display: flex; justify-content: center; align-items: center;
        }
        .tarjeta {
            width: 100%; max-width: 480px; text-align: center;
            background: #17121f; border: 2px solid #c084fc; border-radius: 20px;
            padding: 2.25rem 1.75rem; box-shadow: 0 0 40px rgba(192, 132, 252, .25);
        }
        .icono {
            width: 72px; height: 72px; margin: 0 auto 1rem; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; border: 2px solid <?= $color ?>; color: <?= $color ?>;
        }
        h1 { margin: 0 0 .5rem; font-size: 1.6rem; color: #ffffff; }
        p.msg { margin: 0 0 1.5rem; color: #b9aecb; }
        .datos { text-align: left; background: #0f0b17; border: 1px solid #2d2440; border-radius: 12px; padding: .5rem 1rem; margin-bottom: 1.5rem; }
        .fila { display: flex; justify-content: space-between; gap: 1rem; padding: .6rem 0; }
        .fila + .fila { border-top: 1px solid #2d2440; }
        .fila span:first-child { color: #9b8fb0; }
        .fila strong { color: #c084fc; word-break: break-all; text-align: right; }
        .btn {
            display: inline-block; text-decoration: none; background: #c084fc; color: #ffffff;
            font-weight: 700; padding: .8rem 1.6rem; border-radius: 12px;
            box-shadow: 0 6px 18px rgba(192, 132, 252, .35); transition: all .2s;
        }
        .btn:hover { background: #a855f7; transform: translateY(-1px); }
    </style>
</head>
<body>
    <div class="tarjeta">
        <div class="icono"><?= $icono ?></div>
        <h1><?= e($titulo) ?></h1>
        <p class="msg"><?= e($mensaje) ?></p>

        <div class="datos">
            <div class="fila"><span>Estado</span><strong><?= e($status) ?></strong></div>
            <div class="fila"><span>ID de pago</span><strong><?= e($payment_id) ?></strong></div>
        </div>

        <a class="btn" href="../../index.php">Volver a la tienda</a>
    </div>
</body>
</html>
