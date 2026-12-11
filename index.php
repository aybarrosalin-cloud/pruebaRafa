<?php
// ---------- Configuración de la conexión ----------
PGHOST='ep-holy-union-b4jm3ttt-pooler.c-6.us-east-2.aws.neon.tech'
PGDATABASE='neondb'
PGUSER='neondb_owner'
PGPASSWORD='npg_Wj39PKngJupl'
PGSSLMODE='require'
PGCHANNELBINDING='require'

$mensaje = '';
$error   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('No se pudo conectar a la base de datos.');
}

// ---------- Guardar el formulario ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Escribe un nombre y un correo válido.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO contactos (nombre, email, telefono) VALUES (?, ?, ?)'
        );
        $stmt->execute([$nombre, $email, $telefono !== '' ? $telefono : null]);
        $mensaje = 'Contacto guardado correctamente.';
    }
}

// ---------- Leer los registros ----------
$contactos = $pdo->query(
    'SELECT id, nombre, email, telefono FROM contactos ORDER BY id DESC LIMIT 50'
)->fetchAll();

function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contactos</title>
  <style>
    body { font-family: system-ui, sans-serif; background: #f4f6f8; margin: 0; padding: 24px; color: #222; }
    .wrap { max-width: 640px; margin: 0 auto; }
    .card { background: #fff; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
    h1, h2 { margin-top: 0; }
    label { display: block; margin: 12px 0 4px; font-weight: 600; }
    input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 1rem; }
    button { margin-top: 16px; padding: 10px 20px; border: 0; border-radius: 6px; background: #2563eb; color: #fff; font-size: 1rem; cursor: pointer; }
    button:hover { background: #1d4ed8; }
    .ok  { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
    .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb; }
    th { background: #f9fafb; }
    .scroll { overflow-x: auto; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>Nuevo contacto</h1>

      <?php if ($mensaje): ?><div class="ok"><?= e($mensaje) ?></div><?php endif; ?>
      <?php if ($error):   ?><div class="err"><?= e($error) ?></div><?php endif; ?>

      <form method="post" action="">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required maxlength="100">

        <label for="email">Correo</label>
        <input type="email" id="email" name="email" required maxlength="150">

        <label for="telefono">Teléfono (opcional)</label>
        <input type="tel" id="telefono" name="telefono" maxlength="30">

        <button type="submit">Guardar</button>
      </form>
    </div>

    <div class="card">
      <h2>Últimos contactos</h2>
      <div class="scroll">
        <table>
          <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Teléfono</th></tr></thead>
          <tbody>
            <?php if (!$contactos): ?>
              <tr><td colspan="4">Aún no hay registros.</td></tr>
            <?php endif; ?>
            <?php foreach ($contactos as $c): ?>
              <tr>
                <td><?= e($c['id']) ?></td>
                <td><?= e($c['nombre']) ?></td>
                <td><?= e($c['email']) ?></td>
                <td><?= e($c['telefono']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
