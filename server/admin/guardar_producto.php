<?php

require "../conexion/conexion.php";

// Comprobar que el acceso viene por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

// 1. Recoger y limpiar los datos recibidos
$nombre          = trim($_POST["nombre"] ?? "");
$numero_pokedex  = $_POST["numero_pokedex"] ?? "";
$tipo_principal  = trim($_POST["tipo_principal"] ?? "");
$tipo_secundario = trim($_POST["tipo_secundario"] ?? "");
$precio          = $_POST["precio"] ?? "";
$stock           = $_POST["stock"] ?? "";
$nivel           = $_POST["nivel"] ?? "";
$es_shiny        = isset($_POST["es_shiny"]) ? 1 : 0;
$descripcion     = trim($_POST["descripcion"] ?? "");

// 2. Array para acumular los errores de validación
$errores = [];

// Lista blanca de tipos válidos
$tipos_validos = [
    "Acero", "Agua", "Bicho", "Dragón", "Eléctrico", "Fantasma",
    "Fuego", "Hada", "Hielo", "Lucha", "Normal", "Planta",
    "Psíquico", "Roca", "Siniestro", "Tierra", "Veneno", "Volador"
];

// Validar nombre: varchar(100) NOT NULL
if ($nombre === "") {
    $errores[] = "El nombre del Pokémon es obligatorio.";
} elseif (mb_strlen($nombre) > 100) {
    $errores[] = "El nombre no puede superar los 100 caracteres.";
}

// Validar numero_pokedex: smallint(5) UNSIGNED NOT NULL (1 a 65535)
if ($numero_pokedex === "" || filter_var($numero_pokedex, FILTER_VALIDATE_INT) === false || $numero_pokedex < 1 || $numero_pokedex > 65535) {
    $errores[] = "El número de Pokédex debe ser un entero válido entre 1 y 65535.";
}

// Validar tipo_principal: varchar(30) NOT NULL
if ($tipo_principal === "" || !in_array($tipo_principal, $tipos_validos)) {
    $errores[] = "Debes seleccionar un tipo principal válido.";
}

// Validar tipo_secundario: varchar(30) DEFAULT NULL
if ($tipo_secundario !== "") {
    if (!in_array($tipo_secundario, $tipos_validos)) {
        $errores[] = "El tipo secundario seleccionado no es válido.";
    } elseif ($tipo_secundario === $tipo_principal) {
        $errores[] = "El tipo secundario no puede ser igual al tipo principal.";
    }
}

// Validar precio: decimal(10,2) NOT NULL
if ($precio === "" || !is_numeric($precio) || $precio < 0 || $precio > 99999999.99) {
    $errores[] = "El precio debe ser un número válido mayor o igual a 0.";
}

// Validar stock: int(10) UNSIGNED NOT NULL
if ($stock === "" || filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
    $errores[] = "El stock debe ser un número entero mayor o igual a 0.";
}

// Validar nivel: tinyint(3) UNSIGNED NOT NULL (1 a 100)
if ($nivel === "" || filter_var($nivel, FILTER_VALIDATE_INT) === false || $nivel < 1 || $nivel > 100) {
    $errores[] = "El nivel debe ser un número entero entre 1 y 100.";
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

// 3. Si hay algún error, detener el guardado y mostrar los fallos
if (!empty($errores)) {
    echo "<h3>No se pudo registrar el producto:</h3><ul>";
    foreach ($errores as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul><a href='nuevo_producto.php'>Volver al formulario</a>";
    exit;
}

// 4. Si todo está correcto, preparar el bean y guardar en BD
$nuevoProducto = R::dispense("productos");

$nuevoProducto->nombre          = $nombre;
$nuevoProducto->numero_pokedex  = (int) $numero_pokedex;
$nuevoProducto->tipo_principal  = $tipo_principal;
$nuevoProducto->tipo_secundario = ($tipo_secundario !== "") ? $tipo_secundario : null;
$nuevoProducto->precio          = (float) $precio;
$nuevoProducto->stock           = (int) $stock;
$nuevoProducto->nivel           = (int) $nivel;
$nuevoProducto->es_shiny        = $es_shiny;
$nuevoProducto->descripcion     = ($descripcion !== "") ? $descripcion : null;

$id_generada = R::store($nuevoProducto);



// 5. Guardar la imagen solo si se subió una válida
if ($tiene_imagen) {
    $ruta_destino = "../imagenes/$id_generada.jpg";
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

require "registro_ok.php";