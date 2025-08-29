<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $descripcion = trim($_POST["descripcion"]);
    $lugar = trim($_POST["lugar"]);
    $precio_min = trim($_POST["precio_min"]);
    $precio_max = trim($_POST["precio_max"]);

    if (!empty($nombre)) {
        $monto = $precio_min . " - " . $precio_max;
        $stmt = $conn->prepare("INSERT INTO amigoSecreto_sorteos (nombre, descripcion, lugar, precio_min, precio_max, fecha_creacion) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $nombre, $descripcion, $lugar, $precio_min, $precio_max);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: sorteo.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="Shortcut Icon" type="image/x-icon" href="images/logo.ico">
    <title>Crear Sorteo</title>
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
            text-align: left;
        }

        input,
        textarea,
        button {
            padding: 8px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 100%;
            box-sizing: border-box;
        }

        .precio-group {
            display: flex;
            gap: 10px;
        }

        .precio-group input {
            flex: 1;
        }

        .btn {
            background: #ff8c00;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: all .3s;
            border: none;
        }

        .btn:hover {
            background: #e67600;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Crear Sorteo</h2>
        <form method="POST">
            <label>Nombre del Sorteo:</label>
            <input type="text" name="nombre" required placeholder="Ej: Navidad 2025">

            <label>Descripción:</label>
            <textarea name="descripcion" placeholder="Detalles sobre el sorteo"></textarea>

            <label>Lugar:</label>
            <input type="text" name="lugar" placeholder="Ej: Oficina, Casa de Juan, etc.">

            <label>Rango de precio:</label>
            <div class="precio-group">
                <input type="number" name="precio_min" placeholder="Monto mínimo" required>
                <input type="number" name="precio_max" placeholder="Monto máximo" required>
            </div>


            <button type="submit" class="btn">Crear Sorteo</button>
        </form>
        <br><a href="index.php">Volver</a>
    </div>
</body>

</html>