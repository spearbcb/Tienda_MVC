<?php include "vistas/admin/_menu.php"; ?>
<h3 class="mb-3"><?= $producto["id"] ? "Editar producto" : "Nuevo producto" ?></h3>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="card card-body shadow-sm" style="max-width:640px" onsubmit="return validar()">
    <?= csrf_campo() ?>
    <input type="hidden" name="id" value="<?= e($producto["id"]) ?>">
    <div class="mb-3"><label class="form-label">Nombre</label>
        <input type="text" name="nombre" id="nombre" class="form-control" value="<?= e($producto["nombre"]) ?>" required></div>
    <div class="mb-3"><label class="form-label">Categoría</label>
        <select name="categoria_id" class="form-select" required>
            <option value="">Seleccione...</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c["id"] ?>" <?= $producto["categoria_id"] == $c["id"] ? "selected" : "" ?>><?= e($c["nombre"]) ?></option>
            <?php endforeach; ?>
        </select></div>
    <div class="mb-3"><label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="2"><?= e($producto["descripcion"]) ?></textarea></div>
    <div class="row">
        <div class="col mb-3"><label class="form-label">Precio (S/)</label>
            <input type="number" step="0.01" min="0" name="precio" id="precio" class="form-control" value="<?= e($producto["precio"]) ?>" required></div>
        <div class="col mb-3"><label class="form-label">Stock</label>
            <input type="number" min="0" name="stock" id="stock" class="form-control" value="<?= e($producto["stock"]) ?>" required></div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-success">Guardar</button>
        <a class="btn btn-outline-dark" href="./?controlador=admin&accion=productos">Cancelar</a>
    </div>
</form>
<script>
function validar() {
    if (document.getElementById("nombre").value.trim() === "") { alert("El nombre es obligatorio"); return false; }
    if (Number(document.getElementById("precio").value) < 0) { alert("El precio no puede ser negativo"); return false; }
    return true;
}
</script>
