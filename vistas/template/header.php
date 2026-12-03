<?php $u = usuario_actual(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="./">Tienda MVC</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="./?controlador=productos&accion=catalogo">Catálogo</a></li>
            <?php if ($u): ?>
                <li class="nav-item"><a class="nav-link" href="./?controlador=pedidos&accion=mis_pedidos">Mis pedidos</a></li>
            <?php endif; ?>
            <?php if ($u && $u["rol"] === "admin"): ?>
                <li class="nav-item"><a class="nav-link text-warning" href="./?controlador=admin&accion=panel">Administración</a></li>
            <?php endif; ?>
        </ul>
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="./?controlador=carrito&accion=ver">
                    Carrito <span class="badge bg-primary"><?= carrito_cantidad() ?></span>
                </a>
            </li>
            <?php if ($u): ?>
                <li class="nav-item"><span class="nav-link disabled"><?= e($u["nombre"]) ?></span></li>
                <li class="nav-item"><a class="nav-link" href="./?controlador=usuarios&accion=salir">Salir</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="./?controlador=usuarios&accion=login">Ingresar</a></li>
                <li class="nav-item"><a class="nav-link" href="./?controlador=usuarios&accion=registro">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
