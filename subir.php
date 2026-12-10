<?php
session_start();
// Subida de fotografias del vehiculo
include_once __DIR__ . '/config.php';

if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Peticion no autorizada');
    }

    $foto = $_FILES['foto'] ?? null;

    if (!$foto || $foto['error'] !== UPLOAD_ERR_OK) {
        $mensaje = 'Error al recibir la fotografia';

    } elseif ($foto['size'] <= 0 ||
              $foto['size'] > 5 * 1024 * 1024) {
        $mensaje = 'El archivo supera el tamaño permitido o esta vacio';

    } elseif (!is_uploaded_file($foto['tmp_name'])) {
        $mensaje = 'Archivo no valido';

    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($foto['tmp_name']);

        $formatos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($formatos[$mime]) ||
            getimagesize($foto['tmp_name']) === false) {
            $mensaje = 'Formato de imagen no permitido';

        } else {
            $nombre = bin2hex(random_bytes(16))
                      . '.' . $formatos[$mime];

            $destino = RUTA_UPLOADS . '/' . $nombre;

            if (move_uploaded_file($foto['tmp_name'], $destino)) {
                chmod($destino, 0640);
                $mensaje = 'Foto guardada correctamente';
            } else {
                $mensaje = 'No se pudo guardar la foto';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Subir foto — Taller Moreno</title>
</head>
<body>
    <h2>Foto del vehiculo</h2>

    <?php if ($mensaje) { ?>
        <p><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <form method="post" action="subir.php"
          enctype="multipart/form-data">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

        <input type="file" name="foto"
               accept="image/jpeg,image/png,image/webp" required>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
