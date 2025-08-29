<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $sorteo_id = (int) $_POST["sorteo_id"];
  $nombre = trim($_POST["nombre"]);
  $correo = trim($_POST["correo"]);
  if (!empty($nombre) && !empty($correo) && $sorteo_id > 0) {
    $stmt = $conn->prepare("INSERT INTO amigoSecreto_participantes (sorteo_id, nombre, correo) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $sorteo_id, $nombre, $correo);
    $stmt->execute();
    $stmt->close();
  }
  header("Location: register.php?sorteo_id=" . $sorteo_id);
  exit;
}

$sorteos = $conn->query("SELECT id, nombre FROM amigoSecreto_sorteos ORDER BY fecha_creacion DESC");
$participantes = [];
if (isset($_GET["sorteo_id"])) {
  $sorteo_id = (int) $_GET["sorteo_id"];
  $stmt = $conn->prepare("SELECT id, nombre, correo FROM amigoSecreto_participantes WHERE sorteo_id = ? ORDER BY nombre ASC");
  $stmt->bind_param("i", $sorteo_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $participantes = $result->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="Shortcut Icon" type="image/x-icon" href="images/logo.ico">
  <title>Registrar Participante</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
      color: #333;
    }

    .container {
      max-width: 600px;
      margin: 50px auto;
      padding: 2rem;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      text-align: center;
    }

    h2 {
      color: #ff8c00;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      margin-top: 1rem;
    }

    select,
    input,
    button {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #aaa;
    }

    .btn {
      background: #ff8c00;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: all .3s;
    }

    .btn:hover {
      background: #e67600;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    li {
      padding: 5px 0;
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Registrar Participante</h2>
    <form method="POST">
      <label>Sorteo:</label>
      <select name="sorteo_id" required>
        <option value="">-- Selecciona un sorteo --</option>
        <?php while ($row = $sorteos->fetch_assoc()): ?>
          <option value="<?= $row['id'] ?>" <?= (isset($sorteo_id) && $sorteo_id == $row['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($row['nombre']) ?>
          </option>
        <?php endwhile; ?>
      </select>
      <input type="text" name="nombre" placeholder="Nombre" required>
      <input type="email" name="correo" placeholder="Correo" required>
      <button class="btn" type="submit">Agregar</button>
    </form>
    <?php if (!empty($participantes)): ?>
      <h3>Participantes</h3>
      <ul>
        <?php foreach ($participantes as $p): ?>
          <li><?= htmlspecialchars($p["nombre"]) ?> (<?= htmlspecialchars($p["correo"]) ?>)</li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <br><a href="sorteo.php">Volver</a>
  </div>
</body>

</html>