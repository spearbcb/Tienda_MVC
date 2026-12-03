<?php

class BD
{
    private static $instancia = null;

    public static function crearInstancia()
    {
        if (self::$instancia === null) {
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            self::$instancia = new PDO(
                "mysql:host=localhost;dbname=tienda_mvc;charset=utf8mb4",
                "root",
                "",
                $opciones
            );
        }
        return self::$instancia;
    }
}
