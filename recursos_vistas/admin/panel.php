<?php include "vistas/admin/_menu.php"; ?>
<h3 class="mb-3">Panel de administración</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card text-bg-primary"><div class="card-body">
        <div class="small">Pedidos totales</div><div class="fs-2 fw-bold"><?= $totalPedidos ?></div></div></div></div>
    <div class="col-md-3"><div class="card text-bg-warning"><div class="card-body">
        <div class="small">Pendientes</div><div class="fs-2 fw-bold"><?= $pendientes ?></div></div></div></div>
    <div class="col-md-3"><div class="card text-bg-success"><div class="card-body">
        <div class="small">Ventas (sin cancelados)</div><div class="fs-2 fw-bold"><?= dinero($ventas) ?></div></div></div></div>
    <div class="col-md-3"><div class="card text-bg-danger"><div class="card-body">
        <div class="small">Productos con stock bajo (&lt; 5)</div><div class="fs-2 fw-bold"><?= $stockBajo ?></div></div></div></div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <h5>Últimos pedidos</h5>
        <table class="table bg-white align-middle">
            <thead class="table-dark"><tr><th>N°</th><th>Cliente</th><th class="text-end">Total</th><th>Estado</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($ultimos as $p): ?>
                    <tr>
                        <td>#<?= $p["id"] ?></td><td><?= e($p["cliente"]) ?></td>
                        <td class="text-end"><?= dinero($p["total"]) ?></td>
                        <td><span class="badge text-bg-secondary"><?= e($p["estado"]) ?></span></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="./?controlador=admin&accion=pedido&id=<?= $p["id"] ?>">Ver</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$ultimos): ?><tr><td colspan="5" class="text-muted">Aún no hay pedidos.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="col-md-4">
        <h5>Más vendidos</h5>
        <ul class="list-group">
            <?php foreach ($masVendidos as $m): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <?= e($m["nombre"]) ?><span class="badge text-bg-dark"><?= $m["unidades"] ?> u.</span>
                </li>
            <?php endforeach; ?>
            <?php if (!$masVendidos): ?><li class="list-group-item text-muted">Sin ventas todavía.</li><?php endif; ?>
        </ul>
    </div>
</div>
