<h3 class="mb-3">Pedido #<?= $pedido["id"] ?>
    <span class="badge text-bg-secondary fs-6"><?= e($pedido["estado"]) ?></span></h3>
<?php include "vistas/pedidos/_tabla_detalle.php"; ?>
<a class="btn btn-outline-dark" href="./?controlador=pedidos&accion=mis_pedidos">Volver</a>
