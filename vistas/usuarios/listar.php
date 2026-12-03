<h2>Listado de Usuarios Registrados</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr style="background-color: #4CAF50; color: white;">
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo Electrónico</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= htmlspecialchars($usuario['id']) ?></td>
                <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                <td><?= htmlspecialchars($usuario['email']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>