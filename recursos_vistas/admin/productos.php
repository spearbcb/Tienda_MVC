<?php include "vistas/admin/_menu.php"; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Productos</h3>
    <a class="btn btn-success" href="./?controlador=admin&accion=producto_crear">Nuevo producto</a>
</div>
<table class="table bg-white align-middle">
    <thead class="table-dark"><tr><th>Producto</th><th>Categoría</th><th class="text-end">Precio</th><th class="text-end">Stock</th><th>Estado</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($productos as $p): ?>
            <tr class="<?= $p["activo"] ? "" : "table-secondary" ?>">
                <td><?= e($p["nombre"]) ?></td><td><?= e($p["categoria"]) ?></td>
                <td class="text-end"><?= dinero($p["precio"]) ?></td>
                <td class="text-end"><span class="<?= $p["stock"] < 5 ? "text-danger fw-bold" : "" ?>"><?= $p["stock"] ?></span></td>
                <td><?= $p["activo"] ? "Activo" : "Inactivo" ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-dark" href="./?controlador=admin&accion=producto_editar&id=<?= $p["id"] ?>">Editar</a>
                    <form method="post" action="./?controlador=admin&accion=producto_estado" class="d-inline">
                        <?= csrf_campo() ?><input type="hidden" name="id" value="<?= $p["id"] ?>">
                        <button class="btn btn-sm btn-outline-secondary"><?= $p["activo"] ? "Desactivar" : "Activar" ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
