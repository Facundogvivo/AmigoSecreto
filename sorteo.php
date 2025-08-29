<?php include("conexion.php");
$sorteos = $conn->query("SELECT id, nombre, fecha_creacion FROM amigoSecreto_sorteos ORDER BY fecha_creacion DESC"); ?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="Shortcut Icon" type="image/x-icon" href="images/logo.ico">
  <title>Lista de Sorteos</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
      color: #333;
    }

    .container {
      max-width: 700px;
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

    ul {
      list-style: none;
      padding: 0;
      margin-top: 1rem;
    }

    li {
      padding: 10px;
      border-bottom: 1px solid #ddd;
    }

    .btn {
      display: inline-block;
      padding: 0.5rem 1rem;
      margin-top: 1rem;
      background: #ff8c00;
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      transition: .3s;
    }

    .btn:hover {
      background: #e67600;
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Sorteos Disponibles</h2>
    <ul> <?php while ($row = $sorteos->fetch_assoc()): ?>
        <li> <strong><?= htmlspecialchars($row["nombre"]) ?></strong> (<?= $row["fecha_creacion"] ?>) <br> <a
            href="register.php?sorteo_id=<?= $row['id'] ?>">➕ Participantes</a> | <a
            href="restricciones.php?sorteo_id=<?= $row['id'] ?>">⚠ Restricciones</a> |
          <?php // Verificamos si ya hay resultados para este sorteo 
            $check = $conn->prepare("SELECT COUNT(*) as c FROM amigoSecreto_resultados WHERE sorteo_id = ?");
            $check->bind_param("i", $row["id"]);
            $check->execute();
            $r = $check->get_result()->fetch_assoc();
            $check->close();
            if ($r["c"] > 0) {
              echo "<a href='generar_sorteo.php?sorteo_id=" . $row["id"] . "&reenviar=1'>📧 Reenviar correos</a>";
            } else {
              echo "<a href='generar_sorteo.php?sorteo_id=" . $row["id"] . "'>🎲 Generar sorteo</a>";
            } ?>
          <?php
          session_start();
          if (isset($_SESSION['mensaje_sorteo'])) {
            echo '<p style="color:green; text-align:center; margin-bottom:20px;">' . $_SESSION['mensaje_sorteo'] . '</p>';
            unset($_SESSION['mensaje_sorteo']);
          }
          ?>
        </li> <?php endwhile; ?>
    </ul> <br> <a class="btn" href="crear_sorteo.php">Crear nuevo sorteo</a>
    <br><br>
    <a href="index.php">Volver</a>
  </div>

</body>

</html>