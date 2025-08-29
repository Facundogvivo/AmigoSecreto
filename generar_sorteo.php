<?php
session_start();
include("conexion.php");

// --- Obtener ID del sorteo ---
if (!isset($_GET["sorteo_id"])) {
    die("ID de sorteo no especificado.");
}
$sorteo_id = (int) $_GET["sorteo_id"];

// --- Verificar si ya existe un resultado ---
$resultados = $conn->prepare("
    SELECT r.de_id, r.a_id, p1.nombre AS de_nombre, p1.correo AS de_correo, p2.nombre AS a_nombre, p2.correo AS a_correo
    FROM amigoSecreto_resultados r
    JOIN amigoSecreto_participantes p1 ON r.de_id = p1.id
    JOIN amigoSecreto_participantes p2 ON r.a_id = p2.id
    WHERE r.sorteo_id = ?
");
$resultados->bind_param("i", $sorteo_id);
$resultados->execute();
$res = $resultados->get_result();
$asignaciones_guardadas = $res->fetch_all(MYSQLI_ASSOC);
$resultados->close();

// --- Generar sorteo si no existe ---
if (count($asignaciones_guardadas) === 0) {
    // Obtener participantes
    $res = $conn->prepare("SELECT id, nombre, correo FROM amigoSecreto_participantes WHERE sorteo_id = ?");
    $res->bind_param("i", $sorteo_id);
    $res->execute();
    $result = $res->get_result();
    $participantes = $result->fetch_all(MYSQLI_ASSOC);
    $res->close();

    if (count($participantes) < 2) {
        die("Debe haber al menos 2 participantes para generar el sorteo.");
    }

    // Obtener restricciones
    $restricciones = [];
    $res = $conn->prepare("SELECT de_id, a_id FROM amigoSecreto_restricciones WHERE sorteo_id = ?");
    $res->bind_param("i", $sorteo_id);
    $res->execute();
    $r = $res->get_result();
    while ($row = $r->fetch_assoc()) {
        $restricciones[$row["de_id"]][] = $row["a_id"];
    }
    $res->close();

    // Generar asignaciones
    $ids = array_column($participantes, "id");
    $asignacion = [];
    $intentos = 0;

    do {
        $asignacion = [];
        $destinos = $ids;
        shuffle($destinos);
        $valido = true;

        foreach ($ids as $i => $de_id) {
            $a_id = $destinos[$i];
            if ($de_id == $a_id || (isset($restricciones[$de_id]) && in_array($a_id, $restricciones[$de_id]))) {
                $valido = false;
                break;
            }
            $asignacion[$de_id] = $a_id;
        }

        $intentos++;
        if ($intentos > 5000) {
            die("No se pudo generar una asignación válida. Revisa las restricciones.");
        }
    } while (!$valido);

    // Guardar en BD
    $stmt = $conn->prepare("INSERT INTO amigoSecreto_resultados (sorteo_id, de_id, a_id) VALUES (?, ?, ?)");
    foreach ($asignacion as $de_id => $a_id) {
        $stmt->bind_param("iii", $sorteo_id, $de_id, $a_id);
        $stmt->execute();
    }
    $stmt->close();

    // Consultar resultados finales
    $resultados = $conn->prepare("
        SELECT r.de_id, r.a_id, p1.nombre AS de_nombre, p1.correo AS de_correo, p2.nombre AS a_nombre, p2.correo AS a_correo
        FROM amigoSecreto_resultados r
        JOIN amigoSecreto_participantes p1 ON r.de_id = p1.id
        JOIN amigoSecreto_participantes p2 ON r.a_id = p2.id
        WHERE r.sorteo_id = ?
    ");
    $resultados->bind_param("i", $sorteo_id);
    $resultados->execute();
    $res = $resultados->get_result();
    $asignaciones_guardadas = $res->fetch_all(MYSQLI_ASSOC);
    $resultados->close();
}

// --- Envío de correos (HTML + texto plano) ---
foreach ($asignaciones_guardadas as $asig) {
    $para = $asig["de_correo"];
    $asunto = "Tu Amigo Secreto 🎁";

    // Mensaje en texto plano
    $mensaje_texto = "Hola {$asig['de_nombre']},\nTu amigo secreto es: {$asig['a_nombre']}\n¡No lo reveles antes de tiempo! 🎉";

    // Mensaje en HTML
    $mensaje_html = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Tu amigo Secreto</title>
</head>
<body style="margin:15px; padding:0; font-family:Arial, sans-serif;">
  <table align="center" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px; margin:40px auto; background-color:#ffffff; border-radius:12px; box-shadow:0 4px 16px rgba(0,0,0,0.08); overflow:hidden; border: 1px solid black;">
    <tr>
      <td style="background-color:#1a73e8; padding:20px 30px;">
        <h2 style="color:#ffffff; margin:0;">🎉 Tu amigo Secreto 🎉</h2>
      </td>
    </tr>
    <tr>
      <td style="padding:30px;">
        <p style="font-size:16px; color:#333333;">Hola <strong>' . $asig["de_nombre"] . '</strong>,</p>
        <p style="font-size:16px; color:#333333;">Tu amigo secreto es: ' . $asig["a_nombre"] . '</p>
        <p style="font-size:16px; color:#333333; margin-top:30px;">¡No lo reveles antes de tiempo! 🎉</p>
      </td>
    </tr>
  </table>
</body>
</html>
';

    // Cabeceras para multipart
    $cabeceras = "MIME-Version: 1.0\r\n";
    $cabeceras .= "Content-type: multipart/alternative; boundary=\"PHP_AMIGO_SECRETO_BOUNDARY\"\r\n";
    $cabeceras .= "From: Tu Amigo Secreto <contacto@facundogonzalezvivo.cl>\r\n";

    $cuerpo = "--PHP_AMIGO_SECRETO_BOUNDARY\r\n";
    $cuerpo .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $cuerpo .= $mensaje_texto . "\r\n";
    $cuerpo .= "--PHP_AMIGO_SECRETO_BOUNDARY\r\n";
    $cuerpo .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $cuerpo .= $mensaje_html . "\r\n";
    $cuerpo .= "--PHP_AMIGO_SECRETO_BOUNDARY--";

    mail($para, $asunto, $cuerpo, $cabeceras);
}

// --- Redirigir con mensaje de éxito ---
$_SESSION['mensaje_sorteo'] = "Sorteo generado correctamente";
header("Location: sorteo.php");
exit;
?>