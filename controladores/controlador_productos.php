<?php

class ControladorProductos
{
    public function catalogo()
    {
        $conexion = BD::crearInstancia();

        $categoria = $_GET["categoria"] ?? "";
        $buscar    = trim($_GET["buscar"] ?? "");

        $sql = "SELECT p.*, c.nombre AS categoria
                  FROM productos p
                  JOIN categorias c ON c.id = p.categoria_id
                 WHERE p.activo = 1";
        $parametros = [];

        if ($categoria !== "") {
            $sql .= " AND p.categoria_id = ?";
            $parametros[] = $categoria;
        }
        if ($buscar !== "") {
            $sql .= " AND p.nombre LIKE ?";
            $parametros[] = "%" . $buscar . "%";
        }
        $sql .= " ORDER BY p.nombre";

        $consulta = $conexion->prepare($sql);
        $consulta->execute($parametros);
        $productos = $consulta->fetchAll();

        $categorias = $conexion->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();

        require_once "vistas/productos/catalogo.php";
    }
}
