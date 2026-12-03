<?php
// Funciones de apoyo usadas por controladores y vistas

// Escapa texto para mostrarlo en HTML (evita XSS)
function e($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, "UTF-8");
}

// Formato de dinero: S/ 1,299.00
function dinero($monto)
{
    return "S/ " . number_format((float)$monto, 2);
}

// ---------- Sesión y roles ----------
function usuario_actual()
{
    return $_SESSION["usuario"] ?? null;
}

function requerir_login()
{
    if (!usuario_actual()) {
        header("Location: ./?controlador=usuarios&accion=login");
        exit();
    }
}

function requerir_admin()
{
    requerir_login();
    if (usuario_actual()["rol"] !== "admin") {
        http_response_code(403);
        exit("403 - Acceso denegado: esta sección es solo para administradores.");
    }
}

// ---------- Protección CSRF ----------
function csrf_token()
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_campo()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_validar()
{
    $enviado = $_POST["csrf"] ?? "";
    if (!hash_equals($_SESSION["csrf"] ?? "", $enviado)) {
        http_response_code(400);
        exit("Solicitud no válida (token CSRF incorrecto).");
    }
}

// ---------- Carrito (guardado en la sesión: id_producto => cantidad) ----------
function carrito_items()
{
    $carrito = $_SESSION["carrito"] ?? [];
    if (!$carrito) {
        return [];
    }
    $ids = array_keys($carrito);
    $marcas = implode(",", array_fill(0, count($ids), "?"));
    $consulta = BD::crearInstancia()->prepare(
        "SELECT id, nombre, precio, stock FROM productos WHERE id IN ($marcas) AND activo = 1"
    );
    $consulta->execute($ids);

    $items = [];
    foreach ($consulta->fetchAll() as $p) {
        $p["cantidad"] = $carrito[$p["id"]];
        $p["subtotal"] = $p["precio"] * $p["cantidad"];
        $items[] = $p;
    }
    return $items;
}

function carrito_cantidad()
{
    return array_sum($_SESSION["carrito"] ?? []);
}
