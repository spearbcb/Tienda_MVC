<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include "vistas/template/header.php"; ?>
    <main class="container py-4">
        <?php include "ruteador.php"; ?>
    </main>
    <?php include "vistas/template/footer.php"; ?>
</body>
</html>
