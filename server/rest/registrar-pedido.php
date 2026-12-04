<?php

session_start();

require ("../conexion/conexion.php");

//asi recibimos lo enviado por post desde angular
$jsonInfo = json_decode(file_get_contents("php://input"));


// 1. Nombre completo: letras (incluyendo tildes, ñ, diéresis) y espacios
$nombre = trim((string)($jsonInfo->nombre_completo ?? ''));
if (!preg_match('/^[\p{L}\s\'-]{2,120}$/u', $nombre)) {
    die();
}

// 2. Dirección: letras, números, espacios y signos comunes en direcciones
$direccion = trim((string)($jsonInfo->direccion ?? ''));
if (!preg_match('/^[\p{L}\p{N}\s.,\-\/#ºª]{5,200}$/u', $direccion)) {
    die();
}

// 3. Teléfono: 7 a 15 dígitos (permite '+' opcional al inicio, espacios o guiones)
$telefono = trim((string)($jsonInfo->telefono ?? ''));
if (!preg_match('/^\+?[0-9\s\-]{7,15}$/', $telefono)) {
    die();
}

// 4. Frágil: booleano o "true"/"false"/"1"/"0"
$fragilRaw = $jsonInfo->fragil ?? null;
$fragilEsValido = is_bool($fragilRaw)
    || (is_scalar($fragilRaw) && preg_match('/^(true|false|1|0)$/i', (string)$fragilRaw));
if (!$fragilEsValido) {
    die();
}

// 5. Tipo de tarjeta: letras, espacios o guiones (ej. Visa, Mastercard, American Express)
$tipoTarjeta = trim((string)($jsonInfo->tipo_tarjeta ?? ''));
if (!preg_match('/^[\p{L}\s\-]{2,30}$/u', $tipoTarjeta)) {
    die();
}

// 6. Número de tarjeta: 13 a 19 dígitos (limpiando espacios o guiones previos)
$numeroTarjetaLimpio = preg_replace('/[\s\-]/', '', (string)($jsonInfo->numero_tarjeta ?? ''));
if (!preg_match('/^[0-9]{13,19}$/', $numeroTarjetaLimpio)) {
    die();
}

// 7. Pass (CVV / PIN o contraseña): ajustado a CVV/PIN de 3 a 4 dígitos (ajústalo si es otra clave)
$pass = trim((string)($jsonInfo->pass ?? ''));
if (!preg_match('/^[0-9]{3,4}$/', $pass)) {
    die();
}

// 8. Titular de la tarjeta: letras y espacios
$titularTarjeta = trim((string)($jsonInfo->titular_tarjeta ?? ''));
if (!preg_match('/^[\p{L}\s\'-]{2,120}$/u', $titularTarjeta)) {
    die();
}


// Asignación segura tras pasar las validaciones
$pedido = R::dispense("pedidos");
$pedido->nombre_completo = $nombre;
$pedido->direccion = $direccion;
$pedido->telefono = $telefono;
$pedido->fragil = filter_var($fragilRaw, FILTER_VALIDATE_BOOLEAN);
$pedido->tipo_tarjeta = $tipoTarjeta;
$pedido->numero_tarjeta = $numeroTarjetaLimpio;
$pedido->pass = $pass;
$pedido->titular_tarjeta = $titularTarjeta; // Mantengo el nombre de columna de tu código

$id_pedido = R::store($pedido);

//una vez registrado el pedido, registrar sus productos en producto_pedido
foreach($_SESSION["carrito"] as $pc ){
    //hace referencia a la tabla productopedido
    $producto_pedido = R::dispense("productopedido");

    $producto_pedido->id_pedido = $id_pedido;
    $producto_pedido->id_producto = $pc[0];
    $producto_pedido->cantidad = $pc[1];

    R::store($producto_pedido);
}

//vaciar carrito
$_SESSION["carrito"] = array();

echo json_encode("pedido registrado correctamente");