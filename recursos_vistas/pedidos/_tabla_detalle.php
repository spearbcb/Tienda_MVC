<table class="table bg-white">
    <thead class="table-dark"><tr><th>Producto</th><th class="text-end">Precio</th><th class="text-end">Cant.</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
        <?php foreach ($detalle as $d): ?>
            <tr>
                <td><?= e($d["nombre"]) ?></td>
                <td class="text-end"><?= dinero($d["precio_unitario"]) ?></td>
                <td class="text-end"><?= $d["cantidad"] ?></td>
                <td class="text-end"><?= dinero($d["subtotal"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end"><?= dinero($pedido["total"]) ?></th></tr></tfoot>
</table>
<p class="text-muted small">Envío a: <?= e($pedido["direccion"]) ?> &middot; Tel. <?= e($pedido["telefono"]) ?> &middot; Pago: <?= e($pedido["metodo_pago"]) ?></p>
