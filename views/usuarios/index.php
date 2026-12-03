<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1 style="color: #ff0f0f;">Usuarios</h1>

    <table border="1">
        <tr>
            <th>id_usuario</th>
            <th>ID Persona</th>
            <th>Nombre de usuario</th>
            <th>Contraseña</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        <?php if (!empty($usuarios)): ?>
            <?php foreach ($usuarios as $usu): ?>
            <tr>
                <td><?= htmlspecialchars($usu['id_usuario'] ?? '') ?></td>
                <td><?= htmlspecialchars($usu['id_persona'] ?? '') ?></td>
                <td><?= htmlspecialchars($usu['nombre_usuario'] ?? '') ?></td>
                <td>••••••••</td>
                <td><?= !empty($usu['activo']) ? 'Activo' : 'Inactivo' ?></td>
                <td>
                    <a href="/usuario/editar?id=<?= htmlspecialchars($usu['id_usuario'] ?? '') ?>">Editar</a>

                    <form action="/usuario/eliminar" method="POST" onsubmit="return confirm('¿Deseas eliminar el usuario?')">
                        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usu['id_usuario'] ?? '') ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No hay usuarios registrados.</td></tr>
        <?php endif; ?>
    </table>
    <script src="js/script.js"></script>
</body>
</html>