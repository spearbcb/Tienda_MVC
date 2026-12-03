<style>
    /* ===== Tema oscuro con acento morado claro (#c084fc) ===== */
    body.bg-light { background: #0f0b17 !important; color: #e9e4f2; }
    footer { color: #8b819c !important; }

    .tv-titulo { color: #ffffff; font-weight: 700; }
    .tv-titulo span { color: #c084fc; }

    .tv-card {
        background: #17121f;
        border: 1px solid #2d2440;
        border-radius: 16px;
        padding: 1.25rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .35);
    }

    .tv-table {
        --bs-table-bg: transparent;
        --bs-table-color: #e9e4f2;
        --bs-table-border-color: #2d2440;
        margin-bottom: 0;
    }
    .tv-table thead th {
        background: transparent;
        color: #c084fc;
        text-transform: uppercase;
        font-size: .75rem;
        letter-spacing: .06em;
        border-bottom: 2px solid #c084fc;
    }
    .tv-table tfoot th { border-bottom: 0; }
    .tv-total { color: #c084fc; font-size: 1.5rem; font-weight: 700; }

    .tv-input { background: #0f0b17; color: #ffffff; border: 1px solid #3a2f4f; }
    .tv-input:focus {
        background: #0f0b17;
        color: #ffffff;
        border-color: #c084fc;
        box-shadow: 0 0 0 .2rem rgba(192, 132, 252, .25);
    }

    .tv-btn-pagar {
        background: #c084fc;
        color: #ffffff;
        font-weight: 700;
        border: 0;
        border-radius: 12px;
        padding: .75rem 1.5rem;
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(192, 132, 252, .35);
        transition: all .2s;
    }
    .tv-btn-pagar:hover { background: #a855f7; color: #ffffff; transform: translateY(-1px); }

    .tv-btn-sec { background: transparent; color: #c084fc; border: 1px solid #c084fc; border-radius: 12px; }
    .tv-btn-sec:hover { background: rgba(192, 132, 252, .12); color: #e9d5ff; }

    .tv-btn-peligro { background: transparent; color: #f87171; border: 1px solid #f87171; border-radius: 10px; }
    .tv-btn-peligro:hover { background: rgba(248, 113, 113, .12); color: #fecaca; }

    .tv-vacio { background: #17121f; border: 1px dashed #c084fc; color: #e9e4f2; border-radius: 16px; }
    .tv-vacio a { color: #c084fc; }
</style>

<h3 class="tv-titulo mb-3">Mi <span>carrito</span></h3>

<?php if (!$items): ?>
    <div class="tv-vacio p-4">
        Tu carrito está vacío. <a href="./?controlador=productos&accion=catalogo">Ver catálogo</a>
    </div>
<?php else: ?>
    <form method="post" action="./?controlador=carrito&accion=actualizar" class="tv-card">
        <?= csrf_campo() ?>
        <div class="table-responsive">
            <table class="table tv-table align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-end">Precio</th>
                        <th style="width:120px">Cantidad</th>
                        <th class="text-end">Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $i): ?>
                        <tr>
                            <td><?= e($i["nombre"]) ?></td>
                            <td class="text-end"><?= dinero($i["precio"]) ?></td>
                            <td>
                                <input type="number" name="cantidad[<?= $i["id"] ?>]" value="<?= $i["cantidad"] ?>"
                                       min="0" max="<?= $i["stock"] ?>" class="form-control tv-input">
                            </td>
                            <td class="text-end"><?= dinero($i["subtotal"]) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm tv-btn-peligro" formaction="./?controlador=carrito&accion=quitar"
                                        name="id" value="<?= $i["id"] ?>">Quitar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end tv-total"><?= dinero($total) ?></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3 align-items-center">
            <button class="btn tv-btn-sec">Actualizar cantidades</button>
            <button class="btn tv-btn-peligro" formaction="./?controlador=carrito&accion=vaciar">Vaciar carrito</button>
            <a class="tv-btn-pagar ms-auto" href="recursos_vistas/pedidos/checkout.php">Proceder al pago &rarr;</a>
        </div>
    </form>
<?php endif; ?>
