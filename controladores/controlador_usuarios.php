<?php

class ControladorUsuarios
{
    public function login()
    {
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_validar();
            $consulta = BD::crearInstancia()->prepare("SELECT * FROM usuarios WHERE email = ?");
            $consulta->execute([trim($_POST["email"])]);
            $usuario = $consulta->fetch();

            if ($usuario && password_verify($_POST["password"], $usuario["password"])) {
                session_regenerate_id(true);   // evita fijación de sesión
                $_SESSION["usuario"] = [
                    "id" => $usuario["id"],
                    "nombre" => $usuario["nombre"],
                    "rol" => $usuario["rol"],
                ];
                $destino = $usuario["rol"] === "admin"
                    ? "./?controlador=admin&accion=panel"
                    : "./?controlador=productos&accion=catalogo";
                header("Location: " . $destino);
                exit();
            }
            $error = "Correo o contraseña incorrectos";
        }
        require_once "vistas/usuarios/login.php";
    }

    public function registro()
    {
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_validar();
            $nombre = trim($_POST["nombre"]);
            $email  = trim($_POST["email"]);

            if ($nombre == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($_POST["password"]) < 6) {
                $error = "Complete todos los campos (contraseña de mínimo 6 caracteres)";
            } else {
                try {
                    $consulta = BD::crearInstancia()->prepare(
                        "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)"
                    );
                    $consulta->execute([$nombre, $email, password_hash($_POST["password"], PASSWORD_DEFAULT)]);
                    header("Location: ./?controlador=usuarios&accion=login");
                    exit();
                } catch (PDOException $e) {
                    if ($e->errorInfo[1] == 1062) {
                        $error = "Ya existe una cuenta con ese correo";
                    } else {
                        throw $e;
                    }
                }
            }
        }
        require_once "vistas/usuarios/registro.php";
    }

    public function listar()
{
    $conexion = new PDO('mysql:host=localhost;dbname=tienda_mvc;charset=utf8mb4', 'root', '');
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT id, nombre, email FROM usuarios ORDER BY id DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require_once 'vistas/usuarios/listar.php';
}

    public function salir()
    {
        $_SESSION = [];
        session_destroy();
        header("Location: ./");
        exit();
    }
}


