<?php

// Lista blanca: solo estos controladores pueden cargarse desde la URL
$permitidos = ["productos", "carrito", "usuarios"];

if (!in_array($controlador, $permitidos)) {
    $controlador = "productos";
    $accion = "catalogo";
}

include_once "controladores/controlador_" . $controlador . ".php";

$clase = "Controlador" . ucfirst($controlador);
$objeto = new $clase();

if (!is_callable([$objeto, $accion])) {
    http_response_code(404);
    exit("Acción no encontrada");
}

$objeto->$accion();
