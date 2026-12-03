<?php

class ControladorCarrito
{
    public function ver()
    {
        $items = carrito_items();
        $total = array_sum(array_column($items, "subtotal"));
        $mensaje = $_GET["mensaje"] ?? "";
        require_once "vistas/carrito/ver.php";
    }

    public function agregar()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_validar();
            $id = (int)$_POST["id"];
            $consulta = BD::crearInstancia()->prepare("SELECT stock FROM productos WHERE id = ? AND activo = 1");
            $consulta->execute([$id]);
            $producto = $consulta->fetch();

            if ($producto) {
                $actual = $_SESSION["carrito"][$id] ?? 0;
                // nunca más que el stock disponible
                $_SESSION["carrito"][$id] = min($actual + 1, $producto["stock"]);
            }
        }
        header("Location: ./?controlador=productos&accion=catalogo");
        exit();
    }

    public function actualizar()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_validar();
            foreach ($_POST["cantidad"] ?? [] as $id => $cantidad) {
                $cantidad = (int)$cantidad;
                if ($cantidad <= 0) {
                    unset($_SESSION["carrito"][(int)$id]);
                } else {
                    $_SESSION["carrito"][(int)$id] = $cantidad;
                }
            }
        }
        header("Location: ./?controlador=carrito&accion=ver");
        exit();
    }

    public function quitar()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_validar();
            unset($_SESSION["carrito"][(int)$_POST["id"]]);
        }
        header("Location: ./?controlador=carrito&accion=ver");
        exit();
    }

    public function vaciar()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_validar();
            unset($_SESSION["carrito"]);
        }
        header("Location: ./?controlador=carrito&accion=ver");
        exit();
    }
}
