<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $sorteo_id = (int) $_POST["sorteo_id"];
  $de = (int) $_POST["de"];
  $a = (int) $_POST["a"];
  if ($de !== $a && $sorteo_id > 0) {
    $stmt = $conn->prepare("INSERT INTO amigoSecreto_restricciones (sorteo_id, de_id, a_id) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $sorteo_id, $de, $a);
    $stmt->execute();
    $stmt->close();
  }
  header("Location: restricciones.php?sorteo_id=" . $sorteo_id);
  exit;
}

$sorteos = $conn->query("SELECT id, nombre FROM amigoSecreto_sorteos ORDER BY fecha_creacion DESC");
$participantes = [];
$restricciones = [];
if (isset($_GET["sorteo_id"])) {
  $sorteo_id = (int) $_GET["sorteo_id"];
  $participantes = $conn->query("SELECT id, nombre FROM amigoSecreto_participantes WHERE sorteo_id=$sorteo_id ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
  $restricciones = $conn->query("SELECT r.id, p1.nombre AS de_nombre, p2.nombre AS a_nombre
                                  FROM amigoSecreto_restricciones r
                                  JOIN amigoSecreto_participantes p1 ON r.de_id=p1.id
                                  JOIN amigoSecreto_participantes p2 ON r.a_id=p2.id
                                  WHERE r.sorteo_id=$sorteo_id
                                  ORDER BY p1.nombre")->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="Shortcut Icon" type="image/x-icon" href="images/logo.ico">
  <title>Definir Restricciones</title>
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
    <h2>Definir Restricciones</h2>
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
      <?php if (!empty($participantes)): ?>
        <label>Quien:</label>
        <select name="de" required>
          <option>Selecciona un participante</option>
          <?php foreach ($participantes as $p): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
        <label>No puede ser amigo de:</label>
        <select name="a" required>
          <option>Selecciona un participante</option>
          <?php foreach ($participantes as $p): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Agregar Restricción</button>
      <?php endif; ?>
    </form>
    <h3>Restricciones actuales</h3>
    <ul>
      <?php if (!empty($restricciones)): ?>
        <?php foreach ($restricciones as $r): ?>
          <li><?= htmlspecialchars($r["de_nombre"]) ?> ❌ <?= htmlspecialchars($r["a_nombre"]) ?></li>
        <?php endforeach; ?>
      <?php else: ?>
        <li>No hay restricciones registradas.</li>
      <?php endif; ?>
    </ul>
    <br><a href="sorteo.php">Volver</a>
  </div>
</body>

</html>