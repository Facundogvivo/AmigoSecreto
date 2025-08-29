<?php
// index.php
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="Shortcut Icon" type="image/x-icon" href="images/logo.ico" />
  <title>Amigo Secreto - Panel Principal</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
      color: #333;
    }

    .container {
      max-width: 600px;
      margin: 80px auto;
      padding: 2rem;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      text-align: center;
    }

    .logo {
      width: 120px;
      margin-bottom: 1rem;
    }

    h1 {
      font-size: 2.2rem;
      margin-bottom: 1rem;
      color: #ff8c00;
    }

    .menu {
      display: flex;
      flex-direction: column;
      gap: 1.2rem;
      margin-top: 2rem;
    }

    .btn {
      display: block;
      padding: 1rem;
      background-color: #ff8c00;
      color: white;
      text-decoration: none;
      border-radius: 12px;
      font-weight: bold;
      font-size: 1.2rem;
      transition: all 0.3s;
    }

    .btn:hover {
      background-color: #e67600;
      transform: translateY(-3px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 500px) {
      h1 {
        font-size: 1.8rem;
      }

      .btn {
        font-size: 1rem;
        padding: 0.8rem;
      }

      .logo {
        width: 90px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <img src="images/logo.png" alt="Logo Amigo Secreto" class="logo">
    <h1>Amigo Secreto</h1>
    <p>Selecciona una opción para comenzar:</p>

    <div class="menu">
      <a href="crear_sorteo.php" class="btn">➕ Crear Sorteo</a>
      <a href="sorteo.php" class="btn">📋 Ver Sorteos</a>
    </div>
  </div>
</body>

</html>