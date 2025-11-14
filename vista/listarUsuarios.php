<?php /* Recibe $usuarios desde UsuarioControlador::listarUsuarios() */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Gestionar Usuarios</title>

<style>

body{font-family:sans-serif;margin:20px;background:#fafafa}
table{border-collapse:collapse;width:100%;background:white}
th,td{border:1px solid #ccc;padding:8px}
th{background:#f5f5f5;text-align:left}
.btn{padding:6px 10px;border:1px solid #444;border-radius:5px;text-decoration:none;margin-right:5px;color:black}
.btn:hover{background:#eee}
.actions{white-space:nowrap}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px}

</style>
</head>
<body>

<!-- Barra superior con el título y enlace al panel principal -->
<div class="topbar">
  <h2>Gestionar Usuarios</h2>
  <a class="btn" href="../index.php">⬅ Volver al Panel</a>
</div>

<!-- Tabla donde se listan los usuarios -->
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Usuario</th>
      <th>Nombre completo</th>
      <th>Perfil</th>
      <th>Fecha alta</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <!-- Si hay usuarios en la lista -->
    <?php if (!empty($usuarios)): ?>
      <!-- Recorremos cada usuario -->
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <!-- Mostramos los datos del usuario, escapados por seguridad -->
          <td><?= htmlspecialchars($u['id_usuario']) ?></td>
          <td><?= htmlspecialchars($u['nombre_usuario']) ?></td>
          <td><?= htmlspecialchars($u['nombre_completo']) ?></td>
          <td><?= htmlspecialchars($u['perfil']) ?></td>
          <td><?= htmlspecialchars($u['fecha_alta']) ?></td>
          <td class="actions">
            
            <!-- Botón para editar el usuario -->
            <a class="btn" href="../vista/editarUsuario.php?id=<?= urlencode($u['id_usuario']) ?>">Editar</a>
            
            <!-- Botón para eliminar el usuario, con confirmación -->
            <a class="btn" href="../vista/eliminarUsuario.php?id=<?= urlencode($u['id_usuario']) ?>"
            onclick="return confirm('¿Seguro que quieres eliminar este usuario?');">Eliminar</a>

          </td>
        </tr>
      <?php endforeach; ?>
    <!-- Si no hay usuarios registrados -->
    <?php else: ?>
      <tr><td colspan="6">No hay usuarios registrados.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>
