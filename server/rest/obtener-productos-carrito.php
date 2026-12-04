<?php

session_start();

//no esta mal para hacer pruebas pero hay que devolver mas informacion
//echo json_encode($_SESSION["carrito"]);

if ( ! isset($_SESSION["carrito"]) ){
    die("no hay productos en el carrito de momento");
} 

require "../conexion/conexion.php";

$ids = array();
$cantidades = array();

foreach( $_SESSION["carrito"] as $elemento ){
    array_push( $ids , $elemento[0] );
    array_push( $cantidades, $elemento[1] );
}

// si con una sola sql quiero sacar informacion de varias ids: por ejemplo: 45  7  8
// select * from libros where id in (45,7,8)

$ids_sql = implode(",", $ids);
//implode forma un string con todos los elementos del array indicado, poniendo
//entre cada elemento en este caso ","

$sql = "select * from productos where id in ($ids_sql) ";
$productos = R::getAll($sql);
$respuesta = array();

for ( $i = 0 ; $i < count($productos) ; $i++){
    array_push( $respuesta, array("producto" => $productos[$i], "cantidad" => $cantidades[$i] ) );
}

echo json_encode($respuesta);
