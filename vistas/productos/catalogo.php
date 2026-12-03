<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Catálogo de productos</h3>
    <form class="d-flex gap-2" method="get">
        <input type="hidden" name="controlador" value="productos">
        <input type="hidden" name="accion" value="catalogo">
        <select name="categoria" class="form-select">
            <option value="">Todas las categorías</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c["id"] ?>" <?= $categoria == $c["id"] ? "selected" : "" ?>><?= e($c["nombre"]) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="buscar" class="form-control" placeholder="Buscar..." value="<?= e($buscar) ?>">
        <button class="btn btn-outline-dark">Filtrar</button>
    </form>
</div>

<div class="row row-cols-1 row-cols-md-3 g-3">
    <?php foreach ($productos as $p): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2"><?= e($p["categoria"]) ?></span>
                    <h5 class="card-title"><?= e($p["nombre"]) ?></h5>
                    <p class="card-text text-muted small"><?= e($p["descripcion"]) ?></p>
                    <p class="fs-5 fw-bold mb-0"><?= dinero($p["precio"]) ?></p>
                    <small class="<?= $p["stock"] > 0 ? "text-success" : "text-danger" ?>">
                        <?= $p["stock"] > 0 ? "Stock: " . $p["stock"] : "Agotado" ?>
                    </small>
                </div>
                <div class="card-footer bg-white border-0">
                    <form method="post" action="./?controlador=carrito&accion=agregar">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="id" value="<?= $p["id"] ?>">
                        <button class="btn btn-primary w-100" <?= $p["stock"] > 0 ? "" : "disabled" ?>>Agregar al carrito</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$productos): ?>
        <p class="text-muted">No se encontraron productos.</p>
    <?php endif; ?>
</div>
