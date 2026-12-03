<?php include "vistas/admin/_menu.php"; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Pedidos</h3>
    <form class="d-flex gap-2" method="get">
        <input type="hidden" name="controlador" value="admin"><input type="hidden" name="accion" value="pedidos">
        <select name="estado" class="form-select">
            <option value="">Todos los estados</option>
            <?php foreach ($estados as $es): ?>
                <option value="<?= $es ?>" <?= $estado == $es ? "selected" : "" ?>><?= ucfirst($es) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-outline-dark">Filtrar</button>
    </form>
</div>
<table class="table bg-white align-middle">
    <thead class="table-dark"><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th class="text-end">Total</th><th>Estado</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($pedidos as $p): ?>
            <tr>
                <td>#<?= $p["id"] ?></td><td><?= e($p["fecha"]) ?></td><td><?= e($p["cliente"]) ?></td>
                <td class="text-end"><?= dinero($p["total"]) ?></td>
                <td><span class="badge text-bg-secondary"><?= e($p["estado"]) ?></span></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="./?controlador=admin&accion=pedido&id=<?= $p["id"] ?>">Gestionar</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$pedidos): ?><tr><td colspan="6" class="text-muted">No hay pedidos.</td></tr><?php endif; ?>
    </tbody>
</table>
