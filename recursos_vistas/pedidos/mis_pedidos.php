<h3 class="mb-3">Mis pedidos</h3>
<?php if (!$pedidos): ?>
    <div class="alert alert-info">Aún no tienes pedidos.</div>
<?php else: ?>
    <table class="table bg-white align-middle">
        <thead class="table-dark"><tr><th>N°</th><th>Fecha</th><th class="text-end">Total</th><th>Estado</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td>#<?= $p["id"] ?></td>
                    <td><?= e($p["fecha"]) ?></td>
                    <td class="text-end"><?= dinero($p["total"]) ?></td>
                    <td><span class="badge text-bg-secondary"><?= e($p["estado"]) ?></span></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="./?controlador=pedidos&accion=detalle&id=<?= $p["id"] ?>">Ver detalle</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
