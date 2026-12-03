<?php
ob_start();            // permite usar header() después de imprimir el template
session_start();

require_once "conexion.php";
require_once "helpers.php";

$controlador = $_GET["controlador"] ?? "productos";
$accion      = $_GET["accion"] ?? "catalogo";

require_once "vistas/template.php";
