<?php include "vistas/admin/_menu.php"; ?>
<h3 class="mb-3">Pedido #<?= $pedido["id"] ?>
    <span class="badge text-bg-secondary fs-6"><?= e($pedido["estado"]) ?></span></h3>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<p class="mb-1"><strong>Cliente:</strong> <?= e($pedido["cliente"]) ?> (<?= e($pedido["email"]) ?>)</p>
<?php include "vistas/pedidos/_tabla_detalle.php"; ?>

<?php if ($siguientes): ?>
    <form method="post" action="./?controlador=admin&accion=cambiar_estado" class="d-flex gap-2"
          onsubmit="return confirm('¿Confirmar el cambio de estado?')">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= $pedido["id"] ?>">
        <select name="estado" class="form-select w-auto">
            <?php foreach ($siguientes as $s): ?><option value="<?= $s ?>"><?= ucfirst($s) ?></option><?php endforeach; ?>
        </select>
        <button class="btn btn-primary">Cambiar estado</button>
    </form>
<?php else: ?>
    <div class="alert alert-secondary">Este pedido está en un estado final.</div>
<?php endif; ?>
<a class="btn btn-link" href="./?controlador=admin&accion=pedidos">&larr; Volver a pedidos</a>
