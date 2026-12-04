<?php
// Incluye tu archivo de conexión donde haces R::setup(...)
require "../conexion/conexion.php";

// Comprobar que la petición viene por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php"); // Cambia por tu página de listado
    exit;
}

// 1. Recoger y validar el ID del Pokémon
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Cargar el bean existente desde la tabla 'productos'
// (Asegúrate de que el nombre de la tabla coincida con la tuya en la BD)
$pokemon = R::load('productos', $id);

// En RedBeanPHP, si el registro no existe en la BD, devuelve un bean vacío con id = 0
if (!$pokemon->id) {
    die("Error: El Pokémon que intentas actualizar no existe.");
}

// 2. Recoger y limpiar los datos del formulario
$nombre          = trim($_POST['nombre'] ?? '');
$numero_pokedex  = (int) ($_POST['numero_pokedex'] ?? 0);
$tipo_principal  = trim($_POST['tipo_principal'] ?? '');
$tipo_secundario = trim($_POST['tipo_secundario'] ?? '');
$nivel           = ($_POST['nivel'] !== '') ? (int) $_POST['nivel'] : 1;
$stock           = ($_POST['stock'] !== '') ? (int) $_POST['stock'] : 0;
$precio          = ($_POST['precio'] !== '') ? (float) $_POST['precio'] : 0.00;
$es_shiny        = isset($_POST['es_shiny']) ? 1 : 0; // Los checkbox no marcados no se envían por POST
$descripcion     = trim($_POST['descripcion'] ?? '');

// Validación básica de campos obligatorios
if ($nombre === '' || $numero_pokedex <= 0 || $tipo_principal === '') {
    die("Error: El nombre, el número de Pokédex y el tipo principal son obligatorios.");
}

$pokemon_nuevo = R::exec("UPDATE productos SET nombre = ?, numero_pokedex = ?, tipo_principal = ?, tipo_secundario = ?, nivel = ?, stock = ?, precio = ?, es_shiny = ?, descripcion = ? WHERE id = ?", [
    $nombre,
    $numero_pokedex,
    $tipo_principal,
    $tipo_secundario,
    $nivel,
    $stock,
    $precio,
    $es_shiny,
    $descripcion,
    $id
]); // Guardar los cambios en la BD




//IMAGEN

$rutaImagen = "../imagenes/$id.jpg";

if (file_exists($rutaImagen) && isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE) {
    // La imagen existe
    unlink($rutaImagen);
} 


// Validar imagen (si el usuario ha subido alguna)
$tiene_imagen = isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE;
if ($tiene_imagen) {
    if ($_FILES["imagen"]["error"] !== UPLOAD_ERR_OK) {
        $errores[] = "Hubo un error al subir la imagen.";
    } else {
        // Comprobar que realmente sea una imagen (JPG, PNG o WEBP) y pese menos de 2MB
        $tipos_imagen_permitidos = ["image/jpeg", "image/png", "image/webp"];
        $mime_real = mime_content_type($_FILES["imagen"]["tmp_name"]);

        if (!in_array($mime_real, $tipos_imagen_permitidos)) {
            $errores[] = "La imagen debe estar en formato JPG, PNG o WEBP.";
        }
        if ($_FILES["imagen"]["size"] > 2 * 1024 * 1024) {
            $errores[] = "La imagen no puede pesar más de 2 MB.";
        }
    }
}



// 5. Guardar la imagen solo si se subió una válida
if ($tiene_imagen) {
    $ruta_destino = "../imagenes/$id.jpg";
    $tmp_name = $_FILES["imagen"]["tmp_name"];

    // Si la extensión GD está activa en PHP, convertimos a JPG real
    if (function_exists('imagecreatetruecolor')) {
        $info = getimagesize($tmp_name);

        if ($info !== false) {
            $mime = $info['mime'];
            $ancho = $info[0];
            $alto = $info[1];

            switch ($mime) {
                case 'image/jpeg':
                    $imagen_origen = imagecreatefromjpeg($tmp_name);
                    break;
                case 'image/png':
                    $imagen_origen = imagecreatefrompng($tmp_name);
                    break;
                case 'image/webp':
                    $imagen_origen = imagecreatefromwebp($tmp_name);
                    break;
                case 'image/gif':
                    $imagen_origen = imagecreatefromgif($tmp_name);
                    break;
                default:
                    $imagen_origen = false;
            }

            if ($imagen_origen !== false) {
                $lienzo_jpg = imagecreatetruecolor($ancho, $alto);
                $blanco = imagecolorallocate($lienzo_jpg, 255, 255, 255);
                imagefill($lienzo_jpg, 0, 0, $blanco);

                imagecopy($lienzo_jpg, $imagen_origen, 0, 0, 0, 0, $ancho, $alto);
                imagejpeg($lienzo_jpg, $ruta_destino, 90);

                imagedestroy($imagen_origen);
                imagedestroy($lienzo_jpg);
            }
        }
    } else {
        // Fallback: si GD no está activado, guarda el archivo directamente
        move_uploaded_file($tmp_name, $ruta_destino);
    }
}

require "actualizacion_ok.php";


