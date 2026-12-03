<h1 style="color: #ff0f0f;">Crear Usuario</h1>

<form action="/usuario/guardar" method="POST">
    <label for="id_persona">ID Persona:</label>
    <input type="number" id="id_persona" name="id_persona" min="1" required><br><br>

    <label for="nombre_usuario">Nombre de usuario:</label>
    <input type="text" id="nombre_usuario" name="nombre_usuario" placeholder="Ej: maria_glow" required><br><br>

    <label for="clave">Clave:</label>
    <input type="password" id="clave" name="clave" placeholder="Ingrese una clave" required><br><br>

    <label for="activo">Estado:</label>
    <select id="activo" name="activo" required>
        <option value="1">Activo</option>
        <option value="0">Inactivo</option>
    </select><br><br>

    <button type="submit" style="color: #e638fd;">Guardar</button>
</form>