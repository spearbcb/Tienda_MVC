<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Ingresar</h4>
                <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <form method="post">
                    <?= csrf_campo() ?>
                    <div class="mb-3"><label class="form-label">Correo</label>
                        <input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required></div>
                    <button class="btn btn-dark w-100">Ingresar</button>
                </form>
            </div>
        </div>
    </div>
</div>
