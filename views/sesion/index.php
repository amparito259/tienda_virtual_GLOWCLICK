<h2>Laboratorio de sesiones</h2>
<p>Nombre guardado: <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></p>
<form action="/sesion/guardar" method="POST">
    <button type="submit">Guardar Carlos</button>
</form>

<form action="/sesion/modificar" method="POST">
    <button type="submit">Cambiar a Ana</button>
</form>
<form action="/sesion/eliminar" method="POST">
    <button type="submit">Eliminar nombre</button>
</form>    